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

class PersonnelController extends AppController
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

    // -----------------------------------------------------------------------------------------
    // ------------------------ Functions for persons ------------------------------------------
    // -----------------------------------------------------------------------------------------

    public function listAllPersons(): void
{
    $this->requireLogin();

    // 🔹 Récupération de l'utilisateur connecté
    $userEmail = $this->session->get('user');
    $currentUser = $this->personnelRepository->findPersonByEmail($userEmail);

    if (!$currentUser) {
        $this->session->flash('error', 'Utilisateur non trouvé.');
        $this->response->redirect('/');
        return;
    }

    // 🔹 RÈGLE 1 : Les collaborateurs n'ont pas accès à cette page
    if ($currentUser['Role'] === 'Collaborateur') {
        $this->session->flash('error', 'Accès refusé : vous n\'avez pas les permissions nécessaires.');
        $this->response->redirect('/');
        return;
    }

    // 🔹 RÈGLE 2 : Récupérer les personnes selon le rôle
    if ($currentUser['Role'] === 'Dirigeant') {
        // Dirigeant : accès à TOUT le personnel
        $persons = $this->personnelRepository->findAllPersons();
    } elseif ($currentUser['Role'] === 'Recruteur-Placeur') {
        // Recruteur-Placeur : uniquement les collaborateurs de SON équipe
        $persons = $this->personnelRepository->findPersonsByTeamOfUser($currentUser['id']);
    } else {
        // Sécurité : rôle inconnu
        $this->session->flash('error', 'Rôle non reconnu.');
        $this->response->redirect('/');
        return;
    }

    // Récupération des tâches "En cours" et "non débuté"
    $tasksEnCours = $this->tasksRepository->findTasksByStatus('En cours');
    $tasksNonDebute = $this->tasksRepository->findTasksByStatus('non débuté');
    $tasks = array_merge($tasksEnCours, $tasksNonDebute);
    
    $projects = $this->projectRepository->findAllProjects();
    $teams = $this->equipeRepository->findAllEquipes();

    // Récupère les affectations tâche <-> personnel filtrées
    $tasksIds = array_column($tasks, 'id');
    $links = $this->tasksRepository->findTaskPersonnelByTaskIds($tasksIds);

    // Prépare un mapping id_personnel => array des tâches
    $tasksByPersonId = [];
    foreach ($links as $link) {
        $pid = (int) $link['id_personnel'];
        $tid = (int) $link['id_taches'];
        if (!isset($tasksByPersonId[$pid])) {
            $tasksByPersonId[$pid] = [];
        }
        $tasksByPersonId[$pid][] = $tid;
    }

    // Mapping id_tache => task
    $tasksMap = [];
    foreach ($tasks as $task) {
        $tasksMap[$task['id']] = $task;
    }

    // Mapping id_projet => project
    $projectsMap = [];
    foreach ($projects as $project) {
        $projectsMap[$project['id']] = $project;
    }

    // Récupération des équipes
    $teamMembers = $this->equipeRepository->findAllEquipesMembers();

    $teamByPersonId = [];
    foreach ($teamMembers as $member) {
        $pid = (int) $member['id_personnel'];
        $teamId = (int) $member['id_equipe'];
        $teamByPersonId[$pid] = $teamId;
    }

    $teamsMap = [];
    foreach ($teams as $team) {
        $teamsMap[$team['id']] = $team;
    }

    $this->response->render('persons/list-persons', [
        'persons' => $persons,
        'total' => count($persons),
        'tasksByPersonId' => $tasksByPersonId,
        'tasksMap' => $tasksMap,
        'projectsMap' => $projectsMap,  
        'teamMembers' => $teamMembers,
        'teamByPersonId' => $teamByPersonId,
        'teamsMap' => $teamsMap,
        'currentUser' => $currentUser, 
    ], 200);
}

    public function createNewPerson(): void
    {
        $this->requireLogin();
        
        if ($this->request->isPost()) {
            $this->handleAddPerson();
            return;
        }
        
        $this->response->render('persons/add-new-person', [], 200);
    }

    public function handleAddPerson(): void
    {
        $this->requireLogin();
        
        $lastName = trim($this->request->post('Nom'));
        $firstName = trim($this->request->post('Prenom'));
        $role = trim($this->request->post('Role'));
        $tjm = (int) trim($this->request->post('TJM') ?? '');
        $email = trim($this->request->post('Email'));
        $password = trim($this->request->post('Password'));

        $errors = [];
        $old = [
            'Nom' => $lastName,
            'Prenom' => $firstName,
            'Email' => $email,
            'Password' => '',
            'Role' => $role,
            'TJM' => $tjm,
        
        ];

        if ($lastName === '') {
            $errors['Nom'] = 'Le nom est requis.';
        }
        if ($firstName === '') {
            $errors['Prenom'] = 'Le prénom est requis.';
        }
        if ($role === '') {
            $errors['Role'] = 'Le rôle est requis.';
        }
        if ($tjm <= 0) {
            $errors['TJM'] = 'Le TJM est requis et doit être supérieur à 0.';
        }
        if ($email === '') {
            $errors['Email'] = "L'email est requis.";
        }
        if ($password === '' || strlen($password) < 6) {
            $errors['Password'] = 'Le mot de passe est requis et doit contenir au moins 6 caractères.';
        }

        if (!empty($errors)) {
            // ✅ TOUJOURS REDIRIGE vers list-persons (même erreur)
            $this->session->flash('errors', $errors);
            $this->session->flash('old', $old);
            $this->response->redirect('/list-persons');
            return;
        }

        $this->personnelRepository->createNewPerson([
            'Nom' => $lastName,
            'Prenom' => $firstName,
            'Role' => $role,
            'TJM' => $tjm,
            'Email' => $email,
            'Password' => password_hash($password, PASSWORD_BCRYPT),
        ]);

        $this->session->flash('success', 'La personne a été ajoutée avec succès.');
        $this->response->redirect('/list-persons');
    }

    public function deletePerson(): void
    {
        $this->requireLogin();

        // La confirmation se fait dans la liste : un accès direct y renvoie
        if (!$this->request->isPost()) {
            $this->response->redirect('/list-persons');
        }
        
        $ids = $this->request->post('ids') ?? [];

        if ($this->request->isPost() && !empty($ids)) {
            foreach ($ids as $id) {
                $this->personnelRepository->deletePerson((int) $id);
            }

            $this->session->flash('success', 'La personne a été supprimée avec succès.');
            $this->response->redirect('/list-persons');
            return;
        }

        if ($ids > 0) {
            $person = $this->personnelRepository->findPersonById($ids);
            if (!$person) {
                $this->response->render('persons/list-persons', [
                    'person' => null,
                    'errors' => ['id' => 'Personne introuvable.']
                ], 404);
                return;
            }

            $this->response->render('persons/list-persons', [
                'person' => $person,
            ], 200);
            return;
        }

        $this->response->render('persons/list-persons', [
            'person' => null,
        ], 200);
    }

    public function updatePerson(): void
    {
        $this->requireLogin();
        
        $id = (int) $this->request->get('id');

        if ($this->request->isPost() && $id > 0) {
            $this->handleUpdatePerson($id);
            return;
        }

        if ($id <= 0) {
            $this->response->render('persons/update-person', [
                'person' => null,
            ], 200);
            return;
        }

        $person = $this->personnelRepository->findPersonById($id);
        if (!$person) {
            $this->response->render('persons/update-person', [
                'person' => null,
                'errors' => [],
            ], 200);
            return;
        }

        $this->response->render('persons/update-person', [
            'person' => $person,
        ], 200);
    }

    private function handleUpdatePerson(int $id): void
    {
        $this->requireLogin();
        
        $lastName = trim($this->request->post('Nom') ?? '');
        $firstName = trim($this->request->post('Prenom') ?? '');
        $role = trim($this->request->post('Role') ?? '');
        $tjm = (int) trim($this->request->post('TJM') ?? '');
        $email = trim($this->request->post('Email') ?? '');
        $password = trim($this->request->post('Password') ?? '');

        $errors = [];

        if ($lastName === '') {
            $errors['Nom'] = 'Le nom est requis.';
        }
        if ($firstName === '') {
            $errors['Prenom'] = 'Le prénom est requis.';
        }
        if ($role === '') {
            $errors['Role'] = 'Le rôle est requis.';
        }
        if ($tjm <= 0) {
            $errors['TJM'] = 'Le TJM est requis et doit être supérieur à 0.';
        }
        if ($email === '') {
            $errors['Email'] = "L'email est requis.";
        }
        if ($password !== '' && strlen($password) < 6) {
            $errors['Password'] = 'Le mot de passe doit contenir au moins 6 caractères.';
        }

        if (!empty($errors)) {
            $person = $this->personnelRepository->findPersonById($id);
            $this->response->render('persons/update-person', [
                'errors' => $errors,
                'person' => $person,
            ], 422);
            return;
        }

        $data = [
            'Nom' => $lastName,
            'Prenom' => $firstName,
            'Role' => $role,
            'TJM' => $tjm,
            'Email' => $email,
        ];

        if ($password !== '') {
            $data['Password'] = password_hash($password, PASSWORD_BCRYPT);
        }

        $this->personnelRepository->updatePerson($id, $data);

        $this->session->flash('success', 'La personne a été mise à jour avec succès.');
        $this->response->redirect('/list-persons');
    }

    // -----------------------------------------------------------------------------------------
    // ------------------------ Functions for Available Personnel-------------------------------
    // -----------------------------------------------------------------------------------------

    public function listAvailablePersonnel(): void
    {
        $this->requireLogin();

        $persons = $this->personnelRepository->findNonAffectes();

        $this->response->render('persons/list-available-personnel', [
            'persons' => $persons,
        ], 200);
    }

    public function dashboard(): void
    {
        $this->requireLogin();

        $persons = $this->personnelRepository->findAllPersons();
        $clients = $this->clientRepository->findAllClients();
        $tasks = $this->tasksRepository->findAllTasks();
        $projects = $this->projectRepository->findAllProjects();

        $this->response->render('dashboard', [
            'persons' => $persons,
            'clients' => $clients,
            'tasks' => $tasks,
            'projects' => $projects,
        ], 200);
    }

    
}