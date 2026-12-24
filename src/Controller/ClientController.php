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

final class ClientController extends AppController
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
    // ------------------------ Functions for clients ------------------------------------------
    // -----------------------------------------------------------------------------------------

    public function listAllClients(): void
    {
        $this->requireLogin();
        $clients = $this->clientRepository->findAllClients();
        $this->response->render('clients/list-clients', [
            'clients' => $clients,
            'total' => count($clients),
        ], status: 200);
    }

    // Create a new client
    public function createNewClient(): void
    {
        $this->requireLogin();
        if ($this->request->isPost()) {
            $this->handleAddClient();
            return;
        }
        $this->response->render('clients/add-new-client', [], 200);
    }

    private function handleAddClient(): void
    {
        $this->requireLogin();
        $name = trim($this->request->post('Nom'));
        $siren = trim($this->request->post('SIREN'));
        $email_ref = trim($this->request->post('Email_ref'));

        $errors = [];

        if ($name === '')
            $errors['Nom'] = 'Name is required.';
        if ($siren === '')
            $errors['SIREN'] = 'SIREN is required.';

        $old = [
            'Nom' => $name,
            'SIREN' => $siren,
            'Email_ref' => $email_ref,
        ];

        if (!empty($errors)) {
            $this->response->render('clients/add-new-client', [
                'errors' => $errors,
                'old' => $old,
            ], 422);
            return;
        }

        $this->clientRepository->createNewClient([
            'Nom' => $name,
            'SIREN' => $siren,
            'Email_ref' => $email_ref,
        ]);

        $this->session->flash('success', 'Client has been added successfully.');
        $this->response->redirect('/list-clients');
    }

    // Delete a client
    public function deleteClient(): void
    {
        $this->requireLogin();

        // La confirmation se fait dans la liste : un accès direct y renvoie
        if (!$this->request->isPost()) {
            $this->response->redirect('/list-clients');
        }
        $ids =  $this->request->post('ids') ?? [];

        // POST with valid ID = confirm deletion
        if ($this->request->isPost() && !empty($ids)) {

            foreach ($ids as $id) {
                $this->clientRepository->deleteClient((int) $id);

            }
            $this->session->flash('success', 'Client has been deleted successfully.');
            $this->response->redirect('/list-clients');
            return;
        }
        // Si aucun ID envoyé → erreur
        if ($this->request->isPost()) {
        $this->session->flash('error', 'Aucun client sélectionné.');
        $this->response->redirect('/list-clients');
        return;
        }


        // GET with ID = show confirmation
        if ($ids > 0) {
            $client = $this->clientRepository->findClientById($ids);
            if (!$client) {
                $this->response->render('clients/list-clients', [
                    'client' => null,
                    'errors' => ['id' => 'Client not found.']
                ], 404);
                return;
            }

            $this->response->render('clients/list-clients', [
                'client' => $client,
            ], 200);
            return;
        }

        // No ID = show search form
        $this->response->render('clients/list-clients', [
            'client' => null,
        ], 200);
    }

    // Update client information
    public function updateClient(): void
    {
        $this->requireLogin();
        $id = (int) $this->request->get('id');

        if ($this->request->isPost() && $id > 0) {
            $this->handleUpdateClient($id);
            return;
        }

        if ($id <= 0) {
            $this->response->render('clients/update-client', [
                'client' => null,
            ], 200);
            return;
        }

        // En cas d'id non existant 
        $client = $this->clientRepository->findClientById($id);
        if (!$client) {

            $this->response->render('clients/update-client', [
                'client' => null,
                'errors' => [],
            ], 200);
            return;
        }

        // Si le client existe, montre le formulaire de modification
        $this->response->render('clients/update-client', [
            'client' => $client,
        ], 200);
    }

    private function handleUpdateClient(int $id): void
    {
        $this->requireLogin();
        $name = trim($this->request->post('Nom'));
        $siren = trim($this->request->post('SIREN'));

        $errors = [];

        if ($name === '')
            $errors['Nom'] = 'Name is required.';
        if ($siren === '')
            $errors['SIREN'] = 'SIREN is required.';

        if (!empty($errors)) {
            $client = $this->clientRepository->findClientById($id);
            $this->response->render('clients/update-client', [
                'errors' => $errors,
                'client' => $client,
            ], 422);
            return;
        }

        $this->clientRepository->updateClient($id, [
            'Nom' => $name,
            'SIREN' => $siren,
        ]);

        $this->session->flash('success', 'Client has been updated successfully.');
        $this->response->redirect('/list-clients');
    }

    // -----------------------------------------------------------------------------------------
    // ------------------------ Functions for API INSEE-----------------------------------------
    // -----------------------------------------------------------------------------------------
    public function apiSiren(string $siren): void
    {
        header('Content-Type: application/json');

        // Vérification du format SIREN
        if (!preg_match('#^[0-9]{9}$#', $siren)) {
            $this->response->json(["error" => "SIREN invalide"]);
            return;
        }

        // Ta API Key INSEE
        $apiKey = getenv('INSEE_API_KEY') ?: '';

        // URL API INSEE
        $url = "https://api.insee.fr/api-sirene/3.11/siren?q=siren:$siren";

        // Contexte HTTP avec le bon header
        $options = [
            "http" => [
                "method" => "GET",
                "header" =>
                    "Accept: application/json;charset=utf-8;qs=1\r\n" .
                    "X-INSEE-Api-Key-Integration: $apiKey\r\n"
            ]
        ];

        $context = stream_context_create($options);

        // Appel API
        $response = @file_get_contents($url, false, $context);

        if ($response === false) {
            $this->response->json(["error" => "Impossible de contacter l'API INSEE"]);
            return;
        }

        $data = json_decode($response, true);
        $entreprise = $data['unitesLegales'][0];
        $periode = $entreprise['periodesUniteLegale'][0];

        // Nom
        $nom = $periode['denominationUniteLegale']
            ?? $periode['nomUniteLegale']
            ?? '';

        // Adresse
        $adresseData = $periode['adresseSiege'] ?? [];

        $adresse = trim(
            ($adresseData['numeroVoieEtablissement'] ?? '') . ' ' .
            ($adresseData['typeVoieEtablissement'] ?? '') . ' ' .
            ($adresseData['libelleVoieEtablissement'] ?? '') . ' ' .
            ($adresseData['codePostalEtablissement'] ?? '') . ' ' .
            ($adresseData['libelleCommuneEtablissement'] ?? '')
        );

        $this->response->json([
            "siren" => $siren,
            "nom" => $nom,
            "adresse" => $adresse
        ]);

        if (!isset($data['unitesLegales'][0])) {
            $this->response->json(["error" => "Aucune entreprise trouvée"]);
            return;
        }

        $entreprise = $data['unitesLegales'][0];
        $periode = $entreprise['periodesUniteLegale'][0];

        // Nom
        $nom = $periode['denominationUniteLegale']
            ?? $periode['nomUniteLegale']
            ?? '';

        // Adresse
        $adresseData = $periode['adresseSiege'] ?? [];

        $adresse = trim(
            ($adresseData['numeroVoieEtablissement'] ?? '') . ' ' .
            ($adresseData['typeVoieEtablissement'] ?? '') . ' ' .
            ($adresseData['libelleVoieEtablissement'] ?? '') . ' ' .
            ($adresseData['codePostalEtablissement'] ?? '') . ' ' .
            ($adresseData['libelleCommuneEtablissement'] ?? '')
        );

        $this->response->json([
            "siren" => $siren,
            "nom" => $nom,
            "adresse" => $adresse
        ]);
    }

    public function detailClient(): void
{
    $this->requireLogin();

    $id = (int) $this->request->get('id');

    if (!$id) {
        $this->session->flash('error', 'Aucun client spécifié.');
        $this->response->redirect('/list-clients');
        return;
    }

    // Récupération du client
    $client = $this->clientRepository->findClientById($id);

    if (!$client) {
        $this->response->render('clients/detail-client', [
            'client' => null,
            'projects' => [],
        ], 404);
        return;
    }

    // Récupération des projets du client
    $projects = $this->clientRepository->findProjectsByClientId($id);

    $this->response->render('clients/detail-client', [
        'client' => $client,
        'projects' => $projects,
    ], 200);
}
}
