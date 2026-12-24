<?php
use Controller\AppController;
use Controller\ClientController;
use Controller\PersonnelController;
use Controller\ProjetController;
use Controller\TacheController;
use Controller\AuthController;
use Controller\EquipeController;
use Core\Response;
use Core\Database;
use Core\Session;
use Core\Request;
use Core\Router;
use Repository\ClientRepository;
use Repository\PersonnelRepository;
use Repository\ProjetRepository;
use Repository\TacheRepository;
use Repository\EquipeRepository;


session_start();

require_once __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../autoload.php';
$registerRoutes = require __DIR__ . '/../config/routes.php';
$config = require_once __DIR__ . '/../config/db.php';

$response = new Response();
$session = new Session();
$request = new Request();
$router = new Router();
$personnelRepository = new PersonnelRepository(Database::makePdo($config['db']));
$tacheRepository = new TacheRepository(Database::makePdo($config['db']));
$projectRepository = new ProjetRepository(Database::makePdo($config['db']));
$clientRepository = new ClientRepository(Database::makePdo($config['db']));
$equipeRepository = new EquipeRepository(Database::makePdo($config['db']));


$appController = new AppController(
    $response,
    $session,
    $request,
    $personnelRepository,
    $projectRepository,
    $tacheRepository,
    $clientRepository,
    $equipeRepository,
);
$personnelController = new PersonnelController(
    $response,
    $session,
    $request,
    $personnelRepository,
    $projectRepository,
    $tacheRepository,
    $clientRepository,
    $equipeRepository,
);

$clientController = new ClientController(
    $response,
    $session,
    $request,
    $personnelRepository,
    $projectRepository,
    $tacheRepository,
    $clientRepository,
    $equipeRepository
);

$projetController = new ProjetController(
    $response,
    $session,
    $request,   
    $personnelRepository,
    $projectRepository,
    $tacheRepository,
    $clientRepository,
    $equipeRepository
);
$tacheController = new TacheController(
    $response,
    $session,
    $request,
    $personnelRepository,
    $projectRepository,
    $tacheRepository,
    $clientRepository,
    $equipeRepository

);

$authController = new AuthController(
    $response,
    $session,
    $request,
    $personnelRepository,
    $projectRepository,
    $tacheRepository,
    $clientRepository,
    $equipeRepository
);

$equipeController = new EquipeController(
    $response,
    $session,
    $request,
    $personnelRepository,
    $projectRepository,
    $tacheRepository,
    $clientRepository,
    $equipeRepository
);


$registerRoutes($router, $appController, $personnelController, $clientController, $projetController, $tacheController, $authController, $equipeController);
$router->dispatch($request, $response);