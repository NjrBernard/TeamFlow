<?php

namespace Controller;

use Core\Controller;
use Core\Request;
use Core\Response;
use Core\Session;
use Repository\ClientRepository;
use Repository\EquipeRepository;
use Repository\PersonnelRepository;
use Repository\ProjetRepository;
use Repository\TacheRepository;

class AppController extends Controller
{
    public function __construct(
        protected readonly Response $response,
        protected readonly Session $session,
        protected readonly Request $request,
        protected readonly PersonnelRepository $personnelRepository,
        protected readonly ProjetRepository $projectRepository,
        protected readonly TacheRepository $tasksRepository,
        protected readonly ClientRepository $clientRepository,
        protected readonly EquipeRepository $equipeRepository
        
        
    ) {
    }

    // Créer une fonction qui redirige obligatoire vers la page d'accueil si on n'est pas connecté
    public function requireLogin(): void
    {
        if (empty($_SESSION['user_id'])) {
            $this->response->redirect('/connexion');
        }
    }


    // -----------------------------------------------------------------------------------------
// ------------------------ Functions for calendar -----------------------------------------
// -----------------------------------------------------------------------------------------

    public function showCalendar(): void
{
    $this->requireLogin();

    if ($this->request->isPost()) {
        $mois = (int) ($this->request->post('mois'));
        $annee = (int) ($this->request->post('annee'));
    } else {
        $mois = (int) date('n');
        $annee = (int) date('Y');
    }

    if ($mois < 1) $mois = 1;
    if ($mois > 12) $mois = 12;

    $taches = $this->tasksRepository->findAllTasks();
    $projects = $this->projectRepository->findAllProjects();

    // 🔹 Filtrer les projets actifs du mois
    $projetsActifsLeMois = $this->getActiveProjectsForMonth($projects, $mois, $annee);
    
    // 🔹 Générer les couleurs (avec bouclage automatique)
    $projectColors = $this->getProjectColors($projetsActifsLeMois);
    
    // 🔹 Générer la légende
    $legendeHTML = $this->genererLegende($projetsActifsLeMois, $projectColors);
    
    // 🔹 Générer le calendrier avec les couleurs
    $calendrierHTML = $this->genererCalendrier($mois, $annee, $taches, $projects, $projectColors);

    // Navigation
    $moisPrecedent = $mois - 1;
    $anneePrecedente = $annee;
    if ($moisPrecedent < 1) {
        $moisPrecedent = 12;
        $anneePrecedente--;
    }

    $moisSuivant = $mois + 1;
    $anneeSuivante = $annee;
    if ($moisSuivant > 12) {
        $moisSuivant = 1;
        $anneeSuivante++;
    }

    $this->response->render('calendrier', [
        'legende' => $legendeHTML,
        'calendrier' => $calendrierHTML,
        'moisActuel' => $mois,
        'anneeActuelle' => $annee,
        'moisPrecedent' => $moisPrecedent,
        'anneePrecedente' => $anneePrecedente,
        'moisSuivant' => $moisSuivant,
        'anneeSuivante' => $anneeSuivante,
    ], 200);
}

    private function genererCalendrier(int $mois, int $annee, array $taches, array $projects, array $projectColors): string
{
    $nomsMois = [
        'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin',
        'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'
    ];

    $premierJour = (int) date('w', mktime(0, 0, 0, $mois, 1, $annee));
    $nombreJours = (int) date('t', mktime(0, 0, 0, $mois, 1, $annee));
    $premierJourAjuste = $premierJour === 0 ? 6 : $premierJour - 1;

    // Préparer un mapping id_projet => tâches
    $tachesByProjetId = [];
    foreach ($taches as $tache) {
        $projetId = $tache['id_projet'] ?? null;
        if ($projetId) {
            if (!isset($tachesByProjetId[$projetId])) {
                $tachesByProjetId[$projetId] = [];
            }
            $tachesByProjetId[$projetId][] = $tache;
        }
    }

    // Créer le HTML
    $html = '<h2>' . $nomsMois[$mois - 1] . ' ' . $annee . '</h2>';
    $html .= '<table class="calendar-table" cellpadding="10" cellspacing="0">';
    $html .= '<tr>';
    $html .= '<th>Lundi</th><th>Mardi</th><th>Mercredi</th><th>Jeudi</th>';
    $html .= '<th>Vendredi</th><th>Samedi</th><th>Dimanche</th>';
    $html .= '</tr><tr>';

    // Cases vides avant le premier jour
    for ($i = 0; $i < $premierJourAjuste; $i++) {
        $html .= '<td class="calendar-day"></td>';
    }

    // Jours du mois
    $jourSemaine = $premierJourAjuste;
    for ($jour = 1; $jour <= $nombreJours; $jour++) {
        $timestampJour = mktime(0, 0, 0, $mois, $jour, $annee);
        
        $html .= '<td class="calendar-day" valign="top">';
        $html .= '<div class="calendar-day-header"><b>' . $jour . '</b></div>';
        $html .= '<div class="calendar-day-content">';

        // 🔹 Afficher les projets actifs ce jour-là avec des barres
        foreach ($projects as $project) {
            $dateDebut = $project['Date_debut'] ?? null;
            $dateFin = $project['Date_fin'] ?? null;

            if ($dateDebut && $dateFin) {
                $timestampDebut = strtotime($dateDebut);
                $timestampFin = strtotime($dateFin);

                // Si le projet est actif ce jour
                if ($timestampJour >= $timestampDebut && $timestampJour <= $timestampFin) {
                    $projetId = $project['id'];
                    $color = $projectColors[$projetId] ?? '#ccc';
                    $projectName = htmlspecialchars($project['Nom']);
                    
                    // 🔹 Barre de couleur avec tooltip au survol
                    $html .= '<div class="calendar-project-bar" ';
                    $html .= 'style="background-color: ' . $color . ';" ';
                    $html .= 'title="' . $projectName . '">';
                    $html .= '</div>';

                    // 🔹 Afficher les tâches associées à ce projet qui débutent ce jour
                    if (isset($tachesByProjetId[$projetId])) {
                        foreach ($tachesByProjetId[$projetId] as $tache) {
                            $dateDebutTache = $tache['Date_debut'] ?? null;

                            if ($dateDebutTache) {
                                $jourTache = (int) date('j', strtotime($dateDebutTache));
                                $moisTache = (int) date('n', strtotime($dateDebutTache));
                                $anneeTache = (int) date('Y', strtotime($dateDebutTache));

                                // Si la tâche commence ce jour-là
                                if ($jourTache == $jour && $moisTache == $mois && $anneeTache == $annee) {
                                    $html .= '<div class="calendar-task">';
                                    $html .= '  • ' . htmlspecialchars($tache['Nom']);
                                    $html .= '</div>';
                                }
                            }
                        }
                    }
                }
            }
        }

        $html .= '</div>'; // Fin calendar-day-content
        $html .= '</td>';
        $jourSemaine++;

        // Nouvelle ligne chaque dimanche
        if ($jourSemaine === 7 && $jour < $nombreJours) {
            $html .= '</tr><tr>';
            $jourSemaine = 0;
        }
    }

    // Cases vides après le dernier jour
    while ($jourSemaine < 7 && $jourSemaine > 0) {
        $html .= '<td class="calendar-day"></td>';
        $jourSemaine++;
    }

    $html .= '</tr></table>';

    return $html;
}

/**
 * Génère une palette de couleurs et l'assigne aux projets
 * Avec bouclage si plus de 15 projets
 */
private function getProjectColors(array $projects): array
{
    $colors = [
        '#3498db', // Bleu
        '#e74c3c', // Rouge
        '#2ecc71', // Vert
        '#f39c12', // Orange
        '#9b59b6', // Violet
        '#1abc9c', // Turquoise
        '#e67e22', // Orange foncé
        '#34495e', // Gris foncé
        '#16a085', // Vert turquoise
        '#c0392b', // Rouge foncé
        '#27ae60', // Vert émeraude
        '#d35400', // Orange brûlé
        '#8e44ad', // Violet foncé
        '#2c3e50', // Bleu nuit
        '#f1c40f', // Jaune
    ];
    
    $projectColors = [];
    $i = 0;
    
    foreach ($projects as $project) {
        // 🔹 Utilise le modulo pour boucler sur les couleurs
        $projectColors[$project['id']] = $colors[$i % count($colors)];
        $i++;
    }
    
    return $projectColors;
}

/**
 * Récupère uniquement les projets actifs pendant un mois donné
 */
private function getActiveProjectsForMonth(array $projects, int $mois, int $annee): array
{
    $firstDay = mktime(0, 0, 0, $mois, 1, $annee);
    $lastDay = mktime(23, 59, 59, $mois, date('t', $firstDay), $annee);
    
    $activeProjects = [];
    
    foreach ($projects as $project) {
        $dateDebut = strtotime($project['Date_debut'] ?? '');
        $dateFin = strtotime($project['Date_fin'] ?? '');
        
        // Si le projet chevauche le mois
        if ($dateDebut && $dateFin && $dateDebut <= $lastDay && $dateFin >= $firstDay) {
            $activeProjects[] = $project;
        }
    }
    
    return $activeProjects;
}

/**
 * Génère le HTML de la légende des projets
 */
private function genererLegende(array $projects, array $projectColors): string
{
    if (empty($projects)) {
        return '<div class="calendar-legend"><p><em>Aucun projet actif ce mois-ci</em></p></div>';
    }
    
    $html = '<div class="calendar-legend">';
    $html .= '<h3>Projets actifs ce mois :</h3>';
    $html .= '<div class="legend-items">';
    
    foreach ($projects as $project) {
        $color = $projectColors[$project['id']];
        $html .= '<div class="legend-item">';
        $html .= '<span class="legend-color" style="background-color: ' . $color . ';"></span>';
        $html .= '<span class="legend-label">' . htmlspecialchars($project['Nom']) . '</span>';
        $html .= '</div>';
    }
    
    $html .= '</div></div>';
    
    return $html;
}
}