<?php

namespace Controller;

use Core\Response;
use Core\Session;
use Core\Request;
use Repository\ProjetRepository;
use Repository\PersonnelRepository;
use Repository\ClientRepository;
use Repository\TacheRepository;
use Repository\EquipeRepository;

final class ProjetController extends AppController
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
    // ------------------------ Functions for projects -----------------------------------------
    // -----------------------------------------------------------------------------------------

public function listAllProjects(): void
{
    $this->requireLogin();

    $currentUserEmail = $this->session->get('user');
    $currentUser = $this->personnelRepository->findPersonByEmail($currentUserEmail);
    $currentRole = $currentUser['Role'] ?? null;

    $projects = $this->projectRepository->findAllProjects();
    $persons = $this->personnelRepository->findAllPersons();
    $teams = $this->equipeRepository->findAllEquipes();
    $clients = $this->clientRepository->findAllClients();

    $personnelMap = [];
    foreach ($persons as $person) {
        $personnelMap[$person['id']] = $person;
    }

    $teamMap = [];
    foreach ($teams as $team) {
        $teamMap[$team['id']] = $team;
    }

    $clientMap = [];
    foreach ($clients as $client) {
        $clientMap[$client['id']] = $client;
    }

    // Pour chaque projet, calcule l'effort réel depuis les tâches
    foreach ($projects as &$project) {
        $project['Effort_reel'] = $this->tasksRepository->calculateRealEffortByProjectId($project['id']);
    }

    $recruiters = [];
    if ($currentRole === 'Dirigeant') {
        $recruiters = $this->personnelRepository->findPersonsByRole('Recruteur-Placeur');
    }

    // Vérifier si l'utilisateur peut voir les actions
    $canSeeActions = in_array($currentRole, ['Recruteur-Placeur', 'Dirigeant']);

    $this->response->render('projects/list-projects', [
        'projects' => $projects,
        'total' => count($projects),
        'personnelMap' => $personnelMap,
        'teamMap' => $teamMap,
        'clientMap' => $clientMap,
        'persons' => $recruiters,
        'clients' => $clients,
        'currentRole' => $currentRole,
        'currentUserId' => $currentUser['id'],
        'canSeeActions' => $canSeeActions, 
    ], status: 200);
}

    // Create a new project
    public function createNewProject(): void
    {
        $this->requireLogin();

        $currentUserEmail = $this->session->get('user');
        $currentUser = $this->personnelRepository->findPersonByEmail($currentUserEmail);

        if (!$currentUser) {
            $this->session->flash('error', 'Utilisateur introuvable.');
            $this->response->redirect('/login');
            return;
        }

        $currentRole = $currentUser['Role'] ?? null;

        if ($currentRole === 'Collaborateur') {
            $this->session->flash('error', 'Vous n\'avez pas accès à cette page.');
            $this->response->redirect('/');
            return;
        }

        if ($this->request->isPost()) {
            $this->handleAddProject();
            return;
        }

        $persons = [];
        if ($currentRole === 'Dirigeant') {
            $persons = $this->personnelRepository->findPersonsByRole('Recruteur-Placeur');
        }
        $collaborators = $this->personnelRepository->findPersonsByRole('Collaborateur');
        $clients = $this->clientRepository->findAllClients();

        $this->response->render('projects/list-projects', [
            'persons' => $persons,
            'clients' => $clients,
            'collaborators' => $collaborators,
            'currentRole' => $currentRole,
            'currentUserId' => $currentUser['id'],
        ], 200);
    }

    private function handleAddProject(): void
    {
        $this->requireLogin();

        $currentUserEmail = $this->session->get('user');
        $currentUser = $this->personnelRepository->findPersonByEmail($currentUserEmail);

        if (!$currentUser) {
            $this->session->flash('error', 'Utilisateur introuvable.');
            $this->response->redirect('/login');
            return;
        }

        $currentRole = $currentUser['Role'] ?? null;

        if ($currentRole === 'Collaborateur') {
            $this->session->flash('error', 'Vous n\'avez pas accès à cette page.');
            $this->response->redirect('/');
            return;
        }

        $name = trim($this->request->post('Nom'));
        $startDate = trim($this->request->post('Date_debut'));
        $endDate = trim($this->request->post('Date_fin'));
        $effortEstime = (int) trim($this->request->post('Effort_estime'));
        $status = trim($this->request->post('Statut'));
        $idClient = (int) trim($this->request->post('id_client'));

        if ($currentRole === 'Recruteur-Placeur') {
            $idPersonnel = $currentUser['id'];
        } else {
            $idPersonnel = (int) trim($this->request->post('id_personnel'));
        }

        $errors = [];
        $old = [
            'Nom' => $name,
            'Date_debut' => $startDate,
            'Date_fin' => $endDate,
            'Effort_estime' => $effortEstime,
            'Statut' => $status,
            'id_personnel' => $idPersonnel,
            'id_client' => $idClient,
        ];

        if ($name === '') {
            $errors['Nom'] = 'Le nom du projet est requis.';
        }
        if ($startDate === '') {
            $errors['Date_debut'] = 'La date de début est requise.';
        }
        if ($endDate === '') {
            $errors['Date_fin'] = 'La date de fin est requise.';
        }
        if ($effortEstime <= 0) {
            $errors['Effort_estime'] = "L'effort estimé doit être supérieur à 0.";
        }
        if ($status === '') {
            $errors['Statut'] = 'Le statut est requis.';
        }
        if ($idPersonnel <= 0) {
            $errors['id_personnel'] = 'Le recruteur-placeur est requis.';
        }
        if ($idClient <= 0) {
            $errors['id_client'] = 'Le client est requis.';
        }

        if (!empty($errors)) {
            $persons = [];
            if ($currentRole === 'Dirigeant') {
                $persons = $this->personnelRepository->findPersonsByRole('Recruteur-Placeur');
            }

            $clients = $this->clientRepository->findAllClients();

            if ($currentRole === 'Dirigeant') {
                $persons = $this->personnelRepository->findPersonsByRole('Recruteur-Placeur');
                $teams = $this->equipeRepository->findAllEquipes();
            } elseif ($currentRole === 'Recruteur-Placeur') {
                $teams = $this->equipeRepository->findTeamsByRecruiterId($currentUser['id']);
            }

            $clients = $this->clientRepository->findAllClients();

            $this->response->render('projects/detail-project', [
                'errors' => $errors,
                'old' => $old,
                'persons' => $persons,
                'clients' => $clients,
                'currentRole' => $currentRole,
                'currentUserId' => $currentUser['id'],
            ], 422);
            return;
        }

        $teams = $this->equipeRepository->findTeamsByRecruiterId($idPersonnel);
        $idEquipe = !empty($teams) ? $teams[0]['id'] : null;

        $projectId = $this->projectRepository->createNewProject([
            'Nom' => $name,
            'Date_debut' => $startDate,
            'Date_fin' => $endDate,
            'Effort_estime' => $effortEstime,
            'Statut' => $status,
            'id_personnel' => $idPersonnel,
            'id_client' => $idClient,
            'id_equipe' => $idEquipe,
        ]);

        $this->session->flash('success', 'Projet créé avec succès ! Vous pouvez maintenant ajouter des tâches et modifier l\'équipe si nécessaire.');
        $this->response->redirect("/update-project?id={$projectId}");
    }



    // Update project information
     public function updateProject(): void
    {
        $this->requireLogin();
            $currentUserEmail = $this->session->get('user');
    $currentUser = $this->personnelRepository->findPersonByEmail($currentUserEmail);
    $currentRole = $currentUser['Role'] ?? null;
    
    if (!in_array($currentRole, ['Recruteur-Placeur', 'Dirigeant'])) {
        $this->session->flash('error', 'Vous n\'avez pas accès à cette page.');
        $this->response->redirect('/list-projects');
        return;
    }
        $id = (int) $this->request->get('id');

        // Si POST, c'est soit la modification du projet, soit l'ajout d'une tâche
        if ($this->request->isPost()) {
            $step = $this->request->post('step');

            if ($step === 'project') {
                $this->handleUpdateProject($id);
            } elseif ($step === 'task') {
                $this->handleAddTaskToExistingProject($id);
            }
            return;
        }

        // Vérifier que l'ID est valide
        if ($id <= 0) {
            $this->session->flash('error', 'ID de projet invalide.');
            $this->response->redirect('/list-projects');
            return;
        }

        // Récupérer le projet
        $project = $this->projectRepository->findProjectById($id);
        if (!$project) {
            $this->session->flash('error', 'Projet introuvable.');
            $this->response->redirect('/list-projects');
            return;
        }

        // Récupérer les tâches existantes avec leurs collaborateurs
        $tasks = $this->tasksRepository->findTasksByProjectId($id);
        foreach ($tasks as &$task) {
            $task['collaborators'] = $this->tasksRepository->findPersonnelByTaskId($task['id']);
        }
        $recruiter = $this->personnelRepository->findPersonById($project['id_personnel']);
        $client = $this->clientRepository->findClientById($project['id_client']);

        // Récupérer les collaborateurs et les équipes du recruteur
        $collaborators = $this->personnelRepository->findCollaboratorsByRecruiterId($project['id_personnel']);
        $teams = $this->equipeRepository->findTeamsByRecruiterId($project['id_personnel']); // 👈 AJOUT

        $this->response->render('projects/update-project', [
            'project' => $project,
            'tasks' => $tasks,
            'collaborators' => $collaborators,
            'teams' => $teams,
            'recruiter' => $recruiter,
            'client' => $client,
        ], 200);
    }

    private function handleUpdateProject(int $id): void
    {
        $this->requireLogin();

        $name = trim($this->request->post('Nom'));
        $startDate = trim($this->request->post('Date_debut'));
        $endDate = trim($this->request->post('Date_fin'));
        $statut = trim($this->request->post('Statut'));
        $idEquipe = (int) trim($this->request->post('id_equipe') ?? '');

        $errors = [];

        if ($name === '') {
            $errors['Nom'] = 'Le nom est requis.';
        }
        if ($startDate === '') {
            $errors['Date_debut'] = 'La date de début est requise.';
        }
        if ($endDate === '') {
            $errors['Date_fin'] = 'La date de fin est requise.';
        }
        if ($statut === '') {
            $errors['Statut'] = 'Le statut est requis.';
        }
        if ($idEquipe <= 0) {
            $errors['id_equipe'] = 'L\'équipe est requise.';
        }

        if (!empty($errors)) {
            $project = $this->projectRepository->findProjectById($id);
            $tasks = $this->tasksRepository->findTasksByProjectId($id);
            foreach ($tasks as &$task) {
                $task['collaborators'] = $this->tasksRepository->findPersonnelByTaskId($task['id']);
            }
            $collaborators = $this->personnelRepository->findCollaboratorsByRecruiterId($project['id_personnel']);
            $teams = $this->equipeRepository->findTeamsByRecruiterId($project['id_personnel']);
            $recruiter = $this->personnelRepository->findPersonById($project['id_personnel']);
            $client = $this->clientRepository->findClientById($project['id_client']);

            $this->response->render('projects/update-project', [
                'errors' => $errors,
                'project' => $project,
                'tasks' => $tasks,
                'collaborators' => $collaborators,
                'teams' => $teams,
                'recruiter' => $recruiter,
                'client' => $client,
            ], 422);
            return;
        }

        // Récupérer les valeurs non modifiables
        $project = $this->projectRepository->findProjectById($id);

        $this->projectRepository->updateProject($id, [
            'Nom' => $name,
            'Date_debut' => $startDate,
            'Date_fin' => $endDate,
            'Statut' => $statut,
            'Effort_estime' => $project['Effort_estime'],
            'id_personnel' => $project['id_personnel'],
            'id_client' => $project['id_client'],
            'id_equipe' => $idEquipe,
        ]);

        $this->session->flash('success', 'Projet mis à jour avec succès !');
        $this->response->redirect('/update-project?id=' . $id);
    }

    private function handleAddTaskToExistingProject(int $projectId): void
    {
        $this->requireLogin();

        $taskName = trim($this->request->post('task_name'));
        $selectedCollaborators = $this->request->post('collaborators') ?? [];
        $action = $this->request->post('action'); // 'add_another' ou 'finish'

        $errors = [];

        if ($taskName === '') {
            $errors['task_name'] = 'Le nom de la tâche est requis.';
        }

        if (empty($selectedCollaborators)) {
            $errors['collaborators'] = 'Vous devez sélectionner au moins un collaborateur.';
        }

        if (!empty($errors)) {
            $project = $this->projectRepository->findProjectById($projectId);
            $tasks = $this->tasksRepository->findTasksByProjectId($projectId);
            foreach ($tasks as &$task) {
                $task['collaborators'] = $this->tasksRepository->findPersonnelByTaskId($task['id']);
            }
            $collaborators = $this->personnelRepository->findCollaboratorsByRecruiterId($project['id_personnel']);

            $this->response->render('projects/update-project', [
                'errors' => $errors,
                'project' => $project,
                'tasks' => $tasks,
                'collaborators' => $collaborators,
                'current_task_name' => $taskName,
                'current_collaborators' => $selectedCollaborators,
            ], 422);
            return;
        }

        // Créer la tâche
        $taskId = $this->tasksRepository->createNewTask([
            'Nom' => $taskName,
            'Date_debut' => null,
            'Date_fin' => null,
            'Effort' => 0,
            'Statut' => 'non débuté',
            'id_projet' => $projectId,
            'id_personnel' => null,
            'id_equipe' => null,
        ]);

        // Affecter les collaborateurs
        foreach ($selectedCollaborators as $collabId) {
            $this->tasksRepository->addTachePersonnel($taskId, (int) $collabId);
        }

        // Si "Ajouter une autre tâche"
        if ($action === 'add_another') {
            $this->session->flash('success', 'Tâche ajoutée avec succès ! Vous pouvez en ajouter une autre.');
            $this->response->redirect('/update-project?id=' . $projectId);
            return;
        }

        // Si "Terminer"
        $this->session->flash('success', 'Modifications terminées !');
        $this->response->redirect('/detail-project?id=' . $projectId);
    }

    public function deleteProject(): void
    {
        $this->requireLogin();

        // La confirmation se fait dans la liste : un accès direct y renvoie
        if (!$this->request->isPost()) {
            $this->response->redirect('/list-projects');
        }

        $ids = $this->request->post('ids') ?? [];

        // POST avec IDs valides = confirmer la suppression
        if ($this->request->isPost() && !empty($ids)) {
            foreach ($ids as $id) {
                $this->projectRepository->deleteProject((int) $id);
            }

            $this->session->flash('success', 'Projet(s) supprimé(s) avec succès.');
            $this->response->redirect('/list-projects');
            return;
        }

        // GET avec ID = afficher confirmation
        if ($ids > 0) {
            $project = $this->projectRepository->findProjectById($ids);
            if (!$project) {
                $this->response->render('projects/list-projects', [
                    'project' => null,
                    'errors' => ['id' => 'Projet introuvable.']
                ], 404);
                return;
            }

            $this->response->render('projects/list-projects', [
                'project' => $project,
            ], 200);
            return;
        }

        // Pas d'ID = afficher le formulaire de recherche
        $this->response->render('projects/list-projects', [
            'project' => null,
        ], 200);
    }
     public function showProjectDetails(): void
    {
        $this->requireLogin();
        $id = (int) $this->request->get('id');

        if ($id <= 0) {
            $this->response->render('projects/detail-project', [
                'project' => null,
                'tasks' => [],
                'errors' => [
                    'id' => 'Identifiant de projet invalide.'
                ],
            ], 200);
            return;
        }

        // En cas d'id non existant 
        $project = $this->projectRepository->findProjectById($id);
        if (!$project) {

            $this->response->render('projects/detail-project', [
                'project' => null,
                'tasks' => [],
                'errors' => [],
            ], 200);
            return;
        }

        $tasks = $this->tasksRepository->findTasksByProjectId($id);
        foreach ($tasks as &$task) {
            $task['collaborators'] = $this->tasksRepository->findPersonnelByTaskId($task['id']);
        }
        $project['Effort_reel'] = $this->tasksRepository->calculateRealEffortByProjectId($id);

        // Si le projet existe, montre les détails
        $this->response->render('projects/detail-project', [
            'project' => $project,
            'tasks' => $tasks,
        ], 200);
    }

}