<?php

namespace Controller;

use Repository\PersonnelRepository;
use Repository\ClientRepository;
use Repository\TachesRepository;
use Repository\ProjetRepository;

final class AppController
{
    public function __construct(private readonly Response $response, 
    private PersonnelRepository $personnelRepository,
    private TachesRepository $tachesRepository,
    private ProjetRepository $projetRepository,
    private ClientRepository $clientRepository,
    private Session $session,
    private Request $request,)
    {
    }

    public function listPersonnes(): void
    {
        //Appeler la méthode du repository pour récupérer les personnes

        $featuredPersonnes = $this->personnelRepository->findAllPersonnes();
        $this->response->render('personnel/liste.php', [
            'personnel' => $featuredPersonnes,
            'total' => count($featuredPersonnes),
        ], status: 200);
    
    }

    public function listTaches(): void
    {
        //Appeler la méthode du repository pour récupérer les taches

        $featuredTaches = $this->tachesRepository->findAllTaches();
        $this->response->render('taches/liste.php', [
            'taches' => $featuredTaches,
            'total' => count($featuredTaches),
        ], status: 200);
    
    }

    public function listAllProjets(): void
    {
        //Appeler la méthode du repository pour récupérer les projets

        $featuredProjets = $this->projetRepository->findAllProjets();
        $this->response->render('projets/liste.php', [
            'projets' => $featuredProjets,
            'total' => count($featuredProjets),
        ], status: 200);
    
    }

    public function listAllClients(): void
    {
        //Appeler la méthode du repository pour récupérer les clients

        $featuredClients = $this->clientRepository->findAllClients();
        $this->response->render('clients/liste.php', [
            'clients' => $featuredClients,
            'total' => count($featuredClients),
        ], status: 200);
    
    }
}

