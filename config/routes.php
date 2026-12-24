<?php

use Core\Request;
use Core\Response;
use Core\Router;
use Controller\AppController;
use Controller\PersonnelController;
use Controller\ClientController;
use Controller\ProjetController;
use Controller\TacheController;
use Controller\AuthController;
use Controller\EquipeController;

return function (Router $router, AppController $controller, PersonnelController $personnel, ClientController $client, ProjetController $projet, TacheController $tache, AuthController $auth, EquipeController $equipe): void {

    // ===== EXPORT TÂCHES EXCEL ET PDF =====
    $router->get('/tasks/export/pdf', [$tache, 'exportTasksPdf']);
    $router->get('/tasks/export/excel', [$tache, 'exportTasksExcel']);


    // Afficher toutes les tâches terminées par collaborateur
    $router->get('/tasks-done-by-personnel', [$tache, 'tasksDoneByPersonnel']);
    $router->post('/tasks-done-by-personnel', [$tache, 'tasksDoneByPersonnel']);

    // ===== CHANGER STATUT TÂCHE =====
    $router->post('/change-task-status', [$tache, 'changeTaskStatus']);
    $router->post('/change-task-status', [$tache, 'changeTaskStatus']);

    // ===== EFFORT INCREMENT FOR TASKS =====
    $router->post('/tache/increment-effort', [$tache, 'incrementEffort']);
    $router->post('/tache/increment-effort', [$tache, 'incrementEffort']);

    // ===== Personnel disponible =====
    $router->get('/personnel-disponible', [$personnel, 'listAvailablePersonnel']);
    $router->post('/personnel-disponible', [$personnel, 'listAvailablePersonnel']);

    // ===== Deconnexion =====
    $router->get('/deconnexion', [$auth, 'redirectToLogout']);
    $router->post('/deconnexion', [$auth, 'redirectToLogout']);

    // ===== Connexion =====
    $router->get('/connexion', [$auth, 'redirectToLogin']);
    $router->post('/connexion', [$auth, 'redirectToLogin']);

    // ===== Nouveau compte =====
    $router->get('/creer_compte', [$personnel, 'createNewPerson']);

    // ===== HOME PAGE =====
    $router->get('/', [$personnel, 'dashboard']);

    // ===== PERSONS =====

    // Create a person
    $router->get('/new-person', [$personnel, 'createNewPerson']);
    $router->post('/new-person', [$personnel, 'createNewPerson']);
    // List persons
    $router->get('/list-persons', [$personnel, 'listAllPersons']);

    // Delete a person (with query parameter ?id=X)
    $router->get('/delete-person', [$personnel, 'deletePerson']);
    $router->post('/delete-person', [$personnel, 'deletePerson']);
    // Update a person (with query parameter ?id=X)
    $router->get('/update-person', [$personnel, 'updatePerson']);
    $router->post('/update-person', [$personnel, 'updatePerson']);

    // ===== CLIENTS =====

    // Create a client
    $router->get('/new-client', [$client, 'createNewClient']);
    $router->post('/new-client', [$client, 'createNewClient']);

    // Api SIREN (utilise le bon controleur et respect du routeur)
    $router->get('/api/siren/{siren}', [$client, 'apiSiren']);

    // List clients
    $router->get('/list-clients', [$client, 'listAllClients']);
    // Delete a client (with query parameter ?id=X)
    $router->get('/delete-client', [$client, 'deleteClient']);
    $router->post('/delete-client', [$client, 'deleteClient']);

    // Update a client (with query parameter ?id=X)
    $router->get('/update-client', [$client, 'updateClient']);
    $router->post('/update-client', [$client, 'updateClient']);

    // Detail client 
    $router->get('/detail-client', [$client, 'detailClient']);
    

    // ===== PROJECTS =====

    // Create a project
    $router->get('/new-project', [$projet, 'createNewProject']);
    $router->post('/new-project', [$projet, 'createNewProject']);

    // List projects
    $router->get('/list-projects', [$projet, 'listAllProjects']);
    $router->get('/detail-project', [$projet, 'showProjectDetails']);

    // Delete a project (with query parameter ?id=X)
    $router->get('/delete-project', [$projet, 'deleteProject']);
    $router->post('/delete-project', [$projet, 'deleteProject']);

    // Update a project (with query parameter ?id=X)
    $router->get('/update-project', [$projet, 'updateProject']);
    $router->post('/update-project', [$projet, 'updateProject']);

    // ===== TASKS =====

    // Create a task
    $router->get('/new-task', [$tache, 'createNewTask']);
    $router->post('/new-task', [$tache, 'createNewTask']);

    // List tasks
    $router->get('/list-tasks', [$tache, 'listAllTasks']);

    // Delete a task (with query parameter ?id=X)
    $router->get('/delete-task', [$tache, 'deleteTask']);
    $router->post('/delete-task', [$tache, 'deleteTask']);

    // Update a task (with query parameter ?id=X)
    $router->get('/update-task', [$tache, 'updateTask']);
    $router->post('/update-task', [$tache, 'updateTask']);


    // ===== EQUIPES =====

    // Create an equipe
    $router->get('/new-equipe', [$equipe, 'createNewEquipe']);
    $router->post('/new-equipe', [$equipe, 'createNewEquipe']);

    // List equipes
    $router->get('/list-equipes', [$equipe, 'listAllEquipes']);

    // Detail equipe (with query parameter ?id=X)
    $router->get('/detail-equipe', [$equipe, 'detailEquipe']);

    // Delete an equipe (with query parameter ?id=X)
    $router->get('/delete-equipe', [$equipe, 'deleteEquipe']);
    $router->post('/delete-equipe', [$equipe, 'deleteEquipe']);

    // Update an equipe (with query parameter ?id=X)
    $router->get('/update-equipe', [$equipe, 'updateEquipe']);
    $router->post('/update-equipe', [$equipe, 'updateEquipe']);

    // ===== Calendrier =====


    $router->get('/calendrier', [$controller, 'showCalendar']);
    $router->post('/calendrier', [$controller, 'showCalendar']);

    // ========= MDP OUBLIÉ =========

    $router->get('/forgot-password', [$auth, 'forgotPassword']);
    $router->post('/forgot-password', [$auth, 'forgotPassword']);

    $router->get('/reset-password', [$auth, 'resetPassword']);
    $router->post('/reset-password', [$auth, 'resetPassword']);

// ===== Confidentialité =====
$router->get('/confidentialite', function() {
    include __DIR__ . '/../views/pages/confidentialite.php';
}); 
};