<?php

namespace Controller;

use Core\Request;
use Core\Session;
use Core\Response;
use Dompdf\Dompdf;
use Controller\AppController;
use Repository\TacheRepository;
use Repository\ClientRepository;
use Repository\EquipeRepository;
use Repository\ProjetRepository;
use Repository\PersonnelRepository;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

final class TacheController extends AppController
{
    protected TacheRepository $tacheRepository;

    public function __construct(
        Response $response,
        Session $session,
        Request $request,
        PersonnelRepository $personnelRepository,
        ProjetRepository $projetRepository,
        TacheRepository $tacheRepository,
        ClientRepository $clientRepository,
        EquipeRepository $equipeRepository,

    ) {
        parent::__construct($response, $session, $request, $personnelRepository, $projetRepository, $tacheRepository, $clientRepository, $equipeRepository);
        $this->tacheRepository = $tacheRepository;
    }

    // -----------------------------------------------------------------------------------------
    // ------------------------ Functions for tasks --------------------------------------------
    // -----------------------------------------------------------------------------------------


    public function incrementEffort(): void
    {
        if (!isset($_POST['task_id'], $_POST['increment'])) {
            echo "paramètre manquant";
            $this->response->redirect('/list-tasks');
            exit;
        }

        $taskId = (int) $_POST['task_id'];
        $increment = (float) $_POST['increment'];

        // Sécurité minimale
        if (!in_array($increment, [0.5, 1.0], true)) {
            echo "valeur d'incrémentation invalide";
            $this->response->redirect('/list-tasks');
            exit;
        }

        $this->tasksRepository->incrementEffort($taskId, $increment);
        $this->response->redirect('/list-tasks');
        exit;
    }
    public function listAllTasks(): void
    {
        $this->requireLogin();
        $tasks = $this->tasksRepository->findAllTasks();
        $projects = $this->projectRepository->findAllProjects();
        $persons = $this->personnelRepository->findAllPersons();

        // 1. Mapping id -> personne
        $personnelMap = [];
        foreach ($persons as $person) {
            $personnelMap[$person['id']] = $person;
        }

        // 2. Récupère toutes les affectations tâche-collaborateur
        $links = $this->tasksRepository->findAllTaskPersonnel();   // <-- à ajouter comme vu plus haut
        // $links = [ ['id_tache'=>..., 'id_personnel'=>...], ...]
        $collaboratorsByTaskId = [];
        foreach ($links as $link) {
            $tid = (int) $link['id_taches'];
            $pid = (int) $link['id_personnel'];
            if (!isset($collaboratorsByTaskId[$tid]))
                $collaboratorsByTaskId[$tid] = [];
            $collaboratorsByTaskId[$tid][] = $pid;
        }

        // ... (le reste inchangé)

        $this->response->render('tasks/list-tasks', [
            'tasks' => $tasks,
            'projects' => $projects,
            'total' => count($tasks),
            'collaboratorsByTaskId' => $collaboratorsByTaskId,  // <-- on passe ce mapping à la vue !
            'personnelMap' => $personnelMap,
        ], status: 200);
    }

    public function createNewTask(): void
    {
        $this->requireLogin();
        if ($this->request->isPost()) {
            $this->handleAddTask();
            return;
        }

        $idProjet = (int) ($this->request->get('project_id') ?? 0);
        $projects = $this->projectRepository->findAllProjects();
        $collaborators = $this->personnelRepository->findPersonsByRole('Collaborateur');

        $this->response->render('tasks/add-new-task', [
            'projects' => $projects,
            'idProjet' => $idProjet,
            'collaborators' => $collaborators,
        ], 200);
    }

    private function handleAddTask(): void
    {
        $this->requireLogin();
        $name = trim($this->request->post('Nom'));
        $id_projet = (int) (trim($this->request->post('id_projet')));
        $id_personnel = (int) (trim($this->request->post('id_personnel')));

        $errors = [];

        if ($name === '') {
            $errors['Nom'] = 'Name is required.';
        }

        if ($id_projet <= 0) {
            $errors['id_projet'] = "Vous devez sélectionner un projet.";
        } else {
            $project = $this->projectRepository->findProjectById($id_projet);
            if (!$project) {
                $errors['id_projet'] = "Le projet sélectionné n'existe pas.";
            }
        }

           $old = [
            'Nom' => $name,
            'id_projet' => $id_projet,
            'id_personnel' => $id_personnel,
        ];

        if (!empty($errors)) {
            $projects = $this->projectRepository->findAllProjects();
            $this->response->render('tasks/add-new-task', [
                'errors' => $errors,
                'old' => $old,
                'projects' => $projects
            ], 422);
            return;
        }

        $newTaskId = $this->tasksRepository->createNewTask([
            'Nom' => $name,
            'Date_debut' => null,
            'Date_fin' => null,
            'Effort' => 0,
            'Statut' => 'non débuté',
            'id_projet' => $id_projet,
        ]);

        $this->tasksRepository->addTachePersonnel($newTaskId, $id_personnel);

        $this->session->flash('success', 'Task has been added successfully.');

        // Vérifie quel bouton a été cliqué
        if ($this->request->post('add_activity') === '1') {
            // Redirige vers update-task avec la nouvelle tâche
            $this->response->redirect("/update-task?project_id={$id_projet}&id={$newTaskId}");
        } else {
            // Retourne à la liste
            $this->response->redirect('/list-tasks');
        }
    }

    // Delete a task
    public function deleteTask(): void
    {
        $this->requireLogin();
        $ids = $this->request->post('ids');

        // POST with valid ID = confirm deletion
        if ($this->request->isPost() && !empty($ids)) {

            foreach ($ids as $id) {

                $this->tasksRepository->deleteTask((int) $id);
            }

            $this->session->flash('success', 'Task has been deleted successfully.');
            $this->response->redirect('/list-tasks');
            return;
        }

        // GET with ID = show confirmation
        if ($ids > 0) {
            $task = $this->tasksRepository->findTaskById($ids);
            if (!$task) {
                $this->response->render('tasks/list-tasks', [
                    'task' => null,
                    'errors' => ['id' => 'Task not found.']
                ], 404);
                return;
            }

            $this->response->render('tasks/list-tasks', [
                'task' => $task,
            ], 200);
            return;
        }

        // No ID = show search form
        $this->response->render('tasks/list-tasks', [
            'task' => null,
        ], 200);
    }

    // Update task information
public function updateTask(): void
    {
        $this->requireLogin();
        $id = (int) $this->request->get('id');

        if ($this->request->isPost() && $id > 0) {
            $this->handleUpdateTask($id);
            return;
        }

        if ($id <= 0) {
            $this->session->flash('error', 'ID de tâche invalide.');
            $this->response->redirect('/list-tasks');
            return;
        }

        $task = $this->tasksRepository->findTaskById($id);

        if (!$task) {
            $this->response->render('tasks/update-task', [
                'task' => null,
                'errors' => ['id' => 'Tâche introuvable.'],
            ], 404);
            return;
        }

        $project = $this->projectRepository->findProjectById($task['id_projet']);
        $task['projet_nom'] = $project ? $project['Nom'] : 'Inconnu';

        // 🔹 Récupération de l'utilisateur connecté (UNE SEULE FOIS)
        $userEmail = $this->session->get('user');
        $currentUser = $this->personnelRepository->findPersonByEmail($userEmail);

        // 🔹 Récupérer les collaborateurs si recruteur/dirigeant
        $collaborateurs = [];
        if (in_array($currentUser['Role'], ['Recruteur-Placeur', 'Dirigeant'])) {
            $collaborateurs = $this->tasksRepository->findCollaborateursByTaskId($id);
        }

        $this->response->render('tasks/update-task', [
            'task' => $task,
            'currentUser' => $currentUser,
            'collaborateurs' => $collaborateurs,
        ], 200);
    }

    private function handleUpdateTask(int $id): void
{
    $this->requireLogin();
    $task = $this->tasksRepository->findTaskById($id);

    if (!$task) {
        $this->session->flash('error', 'Tâche introuvable.');
        $this->response->redirect('/list-tasks');
        return;
    }

    $userEmail = $this->session->get('user');
    $currentUser = $this->personnelRepository->findPersonByEmail($userEmail);

    $name = trim($this->request->post('Nom') ?? '');
    $startDate = trim($this->request->post('Date_debut') ?? '');
    $endDate = trim($this->request->post('Date_fin') ?? '');
    
    // 🔹 Si Date_fin vide, on prend Date_debut
    if ($endDate === '' && $startDate !== '') {
        $endDate = $startDate;
    }
    
    $id_projet = $task['id_projet'];

    $ajoutEffort = (float) ($this->request->post('effort') ?? 0);
    $effort = $task['Effort'] + $ajoutEffort;

    $statut = $task['Statut'];

    // 🔹 Gestion du statut selon le rôle
    if (in_array($currentUser['Role'], ['Recruteur-Placeur', 'Dirigeant'])) {
        // Recruteur/Dirigeant utilise le select
        $nouveauStatut = trim($this->request->post('Statut') ?? '');
        if ($nouveauStatut !== '') {
            $statut = $nouveauStatut;
        }
    } elseif ($currentUser['Role'] === 'Collaborateur') {
        // 🔹 Collaborateur utilise la checkbox "Marquer comme terminé"
        $markCompleted = $this->request->post('mark_completed') === '1';
        if ($markCompleted) {
            $statut = 'terminé';
        }
    }

    // 🔹 Si un effort est ajouté et que la tâche est "non débuté", passer à "en cours"
    if ($ajoutEffort > 0 && $task['Statut'] === 'non débuté') {
        $statut = 'en cours';
    }

    $id_personnel_effort = null;
    if (in_array($currentUser['Role'], ['Recruteur-Placeur', 'Dirigeant'])) {
        $id_personnel_effort = (int) ($this->request->post('id_personnel_effort') ?? 0);
    } else {
        $id_personnel_effort = $currentUser['id'];
    }

    $errors = [];

    if ($startDate === '') {
        $errors['Date_debut'] = "La date de début est requise.";
    }

    if ($ajoutEffort < 0) {
        $errors['effort'] = "L'effort ne peut pas être négatif.";
    }

    if (in_array($currentUser['Role'], ['Recruteur-Placeur', 'Dirigeant'])) {
        if ($ajoutEffort > 0 && $id_personnel_effort <= 0) {
            $errors['effort'] = "Vous devez sélectionner un collaborateur pour affecter l'effort.";
        }
    }

    if (!empty($errors)) {
        $collaborateurs = [];
        if (in_array($currentUser['Role'], ['Recruteur-Placeur', 'Dirigeant'])) {
            $collaborateurs = $this->tasksRepository->findCollaborateursByTaskId($id);
        }

        $project = $this->projectRepository->findProjectById($task['id_projet']);
        $task['projet_nom'] = $project ? $project['Nom'] : 'Inconnu';

        $this->response->render('tasks/update-task', [
            'errors' => $errors,
            'task' => $task,
            'currentUser' => $currentUser,
            'collaborateurs' => $collaborateurs,
        ], 422);
        return;
    }

    $this->tasksRepository->updateTask($id, [
        'Nom' => $name,
        'Date_debut' => $startDate ?: null,
        'Date_fin' => $endDate ?: null,
        'Effort' => $effort,
        'Statut' => $statut,
        'id_projet' => $id_projet,
    ]);

    $this->session->flash('success', 'Tâche mise à jour avec succès.');

    if ($this->request->post('add_another') === '1') {
        $this->response->redirect("/update-task?project_id={$id_projet}&id={$id}");
    } else {
        $this->response->redirect('/list-tasks');
    }
}

    public function changeTaskStatus(): void
    {
        $this->requireLogin();

        $taskId = (int) $this->request->post('task_id');
        $newStatus = trim($this->request->post('statut'));

        // Vérification minimale
        if ($taskId <= 0 || !in_array($newStatus, ['non débuté', 'en cours', 'terminé', 'annulé'], true)) {
            $this->session->flash('error', 'Paramètres invalides.');
            $this->response->redirect('/list-tasks');
            return;
        }

        $this->tasksRepository->updateStatus($taskId, $newStatus);

        $this->session->flash('success', 'Statut mis à jour avec succès.');
        $this->response->redirect('/list-tasks');
    }

    public function tasksDoneByPersonnel(): void
    {
        $this->requireLogin();

        // 1️⃣ Récupération des filtres depuis l’URL (GET)
        $selectedPersonnelId = (int) ($this->request->get('personnel') ?? 0);
        $selectedStatus = $this->request->get('status') ?? 'all';

        // 2️⃣ Données pour le select
        $personnels = $this->personnelRepository->findAll();

        // 3️⃣ Récupération des tâches filtrées
        $tasks = $this->tasksRepository->getFilteredTasks(
            $selectedPersonnelId,
            $selectedStatus
        );

        // 4️⃣ Rendu de la vue
        $this->response->render('tasks/tasks-done-by-personnel', [
            'personnels' => $personnels,
            'tasks' => $tasks,
            'selectedPersonnelId' => $selectedPersonnelId,
            'selectedStatus' => $selectedStatus,
        ], 200);
    }

    public function exportTasksPdf(): void
    {
        $personnelId = (int) ($this->request->get('personnel') ?? 0);
        $status = $this->request->get('status') ?? 'all';

        $tasks = $this->tasksRepository->getFilteredTasks($personnelId, $status);
        $personnels = $this->personnelRepository->findAll();
        $selectedPersonnelId = $personnelId;
        $selectedStatus = $status;

        ob_start();
        extract([
            'tasks' => $tasks,
            'personnels' => $personnels,
            'selectedPersonnelId' => $selectedPersonnelId,
            'selectedStatus' => $selectedStatus,
        ]);
        require __DIR__ . '/../../views/pages/tasks/tasks-done-by-personnel.php';
        $html = ob_get_clean();

        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream('taches_filtrees.pdf');

        exit;
    }

    public function exportTasksExcel(): void
    {
        $personnelId = (int) ($this->request->get('personnel') ?? 0);
        $status = $this->request->get('status') ?? 'all';

        $tasks = $this->tasksRepository->getFilteredTasks($personnelId, $status);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->fromArray(
            ['Tâche', 'Projet', 'Collaborateur', 'Début', 'Fin', 'Effort', 'Statut'],
            null,
            'A1'
        );

        $row = 2;
        foreach ($tasks as $task) {
            $sheet->fromArray([
                $task['Nom'],
                $task['Nom_Projet'],
                $task['Prenom'] . ' ' . $task['Nom_Personnel'],
                $task['Date_debut'],
                $task['Date_fin'],
                $task['Effort'],
                $task['Statut']
            ], null, 'A' . $row++);
        }

        $writer = new Xlsx($spreadsheet);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="taches_filtrees.xlsx"');

        $writer->save('php://output');
        exit;
    }

}
