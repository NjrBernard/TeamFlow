<?php

namespace Controller;

use Core\Response;
use Core\Session;
use Core\Request;
use Repository\PersonnelRepository;
use Repository\ProjetRepository;
use Repository\TacheRepository;
use Repository\ClientRepository;
use Repository\EquipeRepository;

final class EquipeController extends AppController
{
    public function __construct(
        Response $response,
        Session $session,
        Request $request,
        PersonnelRepository $personnelRepository,
        ProjetRepository $projetRepository,
        TacheRepository $tacheRepository,
        ClientRepository $clientRepository,
        EquipeRepository $equipeRepository

    ) {
        parent::__construct($response, $session, $request, $personnelRepository, $projetRepository, $tacheRepository, $clientRepository, $equipeRepository);
    }

    // ------------------------ Functions for equipes ------------------------------------------
    // -----------------------------------------------------------------------------------------

    public function listAllEquipes(): void
    {
        $this->requireLogin();
        $equipes = $this->equipeRepository->findAllEquipes();

        foreach ($equipes as &$equipe) {
            $membres = $this->equipeRepository->getMembres($equipe['id']);

            // Trouver le recruteur-placeur
            $recruteur = null;
            foreach ($membres as $membre) {
                if ($membre['Role'] === 'Recruteur-Placeur') {
                    $recruteur = $membre;
                    break;
                }
            }

            $equipe['recruteur'] = $recruteur;
        }

        $allPersonnel = $this->personnelRepository->findCollaboratorsWithoutEquipe();
        $recruiters = $this->personnelRepository->findPersonsByRole('Recruteur-Placeur');
        $this->response->render('equipes/list-equipes', [
            'equipes' => $equipes,
            'allPersonnel' => $allPersonnel,
            'recruiters' => $recruiters,
            'total' => count($equipes),
        ], status: 200);
    }

    // Create a new equipe
    public function createNewEquipe(): void
    {
        $this->requireLogin();
        if ($this->request->isPost()) {
            $this->handleAddEquipe();
            return;
        }

        // Récupérer tout le personnel pour la sélection
        $allPersonnel = $this->personnelRepository->findCollaboratorsWithoutEquipe();
        $recruiters = $this->personnelRepository->findPersonsByRole('Recruteur-Placeur');

        $this->response->render('equipes/list-equipes', [
            'allPersonnel' => $allPersonnel,
            'recruiters' => $recruiters,
        ], 200);
    }

    private function handleAddEquipe(): void
    {
        $this->requireLogin();
        $name = trim($this->request->post('Nom') ?? '');
        $description = trim($this->request->post('Description') ?? '');
        $idRecruteur = (int) trim($this->request->post('id_recruteur') ?? '');
        $membres = $this->request->post('Membres') ?? [];

        $errors = [];

        if ($name === '')
            $errors['Nom'] = 'Name is required.';

        if ($idRecruteur <= 0) {
            $errors['id_recruteur'] = 'Le recruteur-placeur est requis.';
        }

        $old = [
            'Nom' => $name,
            'Description' => $description,
            'id_recruteur' => $idRecruteur,
            'Membres' => $membres,
        ];

        if (!empty($errors)) {
            $allPersonnel = $this->personnelRepository->findCollaboratorsWithoutEquipe();
            $recruiters = $this->personnelRepository->findPersonsByRole('Recruteur-Placeur');

            $this->response->render('equipes/list-equipes', [
                'errors' => $errors,
                'old' => $old,
                'allPersonnel' => $allPersonnel,
                'recruiters' => $recruiters,
            ], 422);
            return;
        }

        $this->equipeRepository->createNewEquipe([
            'Nom' => $name,
            'Description' => $description,
            'id_recruteur' => $idRecruteur,
        ]);

        $lastInsertId = $this->equipeRepository->getLastInsertId();

        if ($lastInsertId) {
            $this->equipeRepository->addMembre($lastInsertId, $idRecruteur);
        }

        if (!empty($membres)) {
            foreach ($membres as $id_personnel) {
                // Éviter de réajouter le recruteur s'il était aussi coché
                if ((int) $id_personnel !== $idRecruteur) {
                    $this->equipeRepository->addMembre($lastInsertId, (int) $id_personnel);
                }
            }
        }


        $this->session->flash('success', 'Team has been added successfully.');
        $this->response->redirect('/list-equipes');
    }

    public function deleteEquipe(): void
    {
        $this->requireLogin();

        // La confirmation se fait dans la liste : un accès direct y renvoie
        if (!$this->request->isPost()) {
            $this->response->redirect('/list-equipes');
        }
        $ids = $this->request->post('ids') ?? [];

        if ($this->request->isPost() && !empty($ids)) {

            foreach ($ids as $id) {

                $this->equipeRepository->deleteEquipe((int) $id);
            }

            $this->session->flash('success', 'Team has been deleted successfully.');
            $this->response->redirect('/list-equipes');
            return;
        }

        // GET with ID = show confirmation
        if ($ids > 0) {
            $equipe = $this->equipeRepository->findEquipeById($ids);
            if (!$equipe) {
                $this->response->render('equipes/list-equipes', [
                    'equipe' => null,
                    'errors' => ['id' => 'Team not found.']
                ], 404);
                return;
            }

            $this->response->render('equipes/list-equipes', [
                'equipe' => $equipe,
            ], 200);
            return;
        }

        $this->response->render('equipes/list-equipes', [
            'equipe' => null,
        ], 200);
    }


    public function updateEquipe(): void
    {
        $this->requireLogin();
        $id = (int) $this->request->get('id');
        $currentUserEmail = $this->session->get('user');
        $currentUser = $this->personnelRepository->findPersonByEmail($currentUserEmail);
        $currentRole = $currentUser['Role'] ?? null;

        if ($this->request->isPost() && $id > 0) {
            if ($this->request->post('change_recruteur')) {
                $newRecruiterId = (int) $this->request->post('new_recruteur_id');
                if ($newRecruiterId > 0 && $currentRole === 'Dirigeant') {
                    // Retirer l'ancien recruteur
                    $membres = $this->equipeRepository->getMembres($id);
                    foreach ($membres as $membre) {
                        if ($membre['Role'] === 'Recruteur-Placeur') {
                            $this->equipeRepository->removeMembre($id, $membre['id']);
                            break;
                        }
                    }
                    // Ajouter le nouveau
                    $this->equipeRepository->addMembre($id, $newRecruiterId);
                }
                $this->response->redirect('/update-equipe?id=' . $id);
                return;
            }

            if ($this->request->post('add_membre')) {
                $id_personnel = (int) $this->request->post('id_personnel');
                if ($id_personnel > 0 && !$this->equipeRepository->isMembreInEquipe($id, $id_personnel)) {
                    $this->equipeRepository->addMembre($id, $id_personnel);
                }
                $this->response->redirect('/update-equipe?id=' . $id);
                return;
            }

            if ($this->request->post('remove_membre')) {
                $id_personnel = (int) $this->request->post('id_personnel');
                if ($id_personnel > 0) {
                    $this->equipeRepository->removeMembre($id, $id_personnel);
                }
                $this->response->redirect('/update-equipe?id=' . $id);
                return;
            }

            $this->handleUpdateEquipe($id);
            return;
        }

        if ($id <= 0) {
            $this->response->render('equipes/update-equipe', [
                'equipe' => null,
            ], 200);
            return;
        }

        $equipe = $this->equipeRepository->findEquipeById($id);
        if (!$equipe) {
            $this->response->render('equipes/update-equipe', [
                'equipe' => null,
                'errors' => [],
            ], 200);
            return;
        }

        $membres = $this->equipeRepository->getMembres($id);
        $allPersonnel = $this->personnelRepository->findCollaboratorsWithoutEquipe();
        $allRecruiters = $this->personnelRepository->findPersonsByRole('Recruteur-Placeur');

        $currentRecruteur = null;
    foreach ($membres as $membre) {
        if ($membre['Role'] === 'Recruteur-Placeur') {
            $currentRecruteur = $membre;
            break;
        }
    }
    
    $collaborateurs = array_filter($membres, function($membre) {
        return $membre['Role'] === 'Collaborateur';
    });

        $this->response->render('equipes/update-equipe', [
            'equipe' => $equipe,
            'membres' => $collaborateurs,
            'currentRecruteur' => $currentRecruteur,
            'currentRole' => $currentRole,
            'allPersonnel' => $allPersonnel,
            'allRecruiters' => $allRecruiters,
        ], 200);
    }

    private function handleUpdateEquipe(int $id): void
    {
        $this->requireLogin();
        $name = trim($this->request->post('Nom'));
        $description = trim($this->request->post('Description'));

        $errors = [];

        if ($name === '')
            $errors['Nom'] = 'Name is required.';

        if (!empty($errors)) {
            $equipe = $this->equipeRepository->findEquipeById($id);
            $membres = $this->equipeRepository->getMembres($id);
            $allPersonnel = $this->personnelRepository->findCollaboratorsWithoutEquipe();

            $this->response->render('equipes/update-equipe', [
                'errors' => $errors,
                'equipe' => $equipe,
                'membres' => $membres,
                'allPersonnel' => $allPersonnel,
            ], 422);
            return;
        }

        $this->equipeRepository->updateEquipe($id, [
            'Nom' => $name,
            'Description' => $description,
        ]);

        $this->session->flash('success', 'Team has been updated successfully.');
        $this->response->redirect('/list-equipes');
    }
    public function detailEquipe(): void
    {
        $this->requireLogin();
        $id = (int) $this->request->get('id');

        if ($id <= 0) {
            $this->response->render('equipes/detail-equipe', [
                'equipe' => null,
            ], 200);
            return;
        }

        $equipe = $this->equipeRepository->findEquipeById($id);

        if (!$equipe) {
            $this->response->render('equipes/detail-equipe', [
                'equipe' => null,
                'errors' => ['id' => 'Équipe introuvable.']
            ], 404);
            return;
        }

        // Récupérer les membres de l'équipe
        $membres = $this->equipeRepository->getMembres($id);

        // Récupérer les projets affectés à cette équipe
        $projets = $this->equipeRepository->getProjetsByEquipe($id);

        // Récupérer tous les clients pour créer un map
        $allClients = $this->clientRepository->findAllClients();
        $clientMap = [];
        foreach ($allClients as $client) {
            $clientMap[$client['id']] = $client;
        }

        // Ajouter le nom du client à chaque projet
        foreach ($projets as &$projet) {
            $projet['client_nom'] = $clientMap[$projet['id_client']]['Nom'] ?? 'Client inconnu';
        }

        // Trouver le recruteur/placeur dans les membres (Role = 'Recruteur' ou 'Placeur')
        $recruteurPlaceur = null;
        foreach ($membres as $membre) {
            if ($membre['Role'] === 'Recruteur-Placeur') {
                $recruteurPlaceur = $membre;
                break;
            }
        }

        $this->response->render('equipes/detail-equipe', [
            'equipe' => $equipe,
            'membres' => $membres,
            'projets' => $projets,
            'recruteurPlaceur' => $recruteurPlaceur,
        ], 200);
    }
}