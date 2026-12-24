/**
 * Gestion de l'affichage des formulaires dans update-project
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // Récupération des éléments
    const btnModifierProjet = document.getElementById('btnModifierProjet');
    const btnAjouterTache = document.getElementById('btnAjouterTache');
    const btnAnnulerProjet = document.getElementById('btnAnnulerProjet');
    const btnAnnulerTache = document.getElementById('btnAnnulerTache');
    
    const formModifierProjet = document.getElementById('formModifierProjet');
    const formAjouterTache = document.getElementById('formAjouterTache');

    // Bouton "Modifier le projet"
    if (btnModifierProjet) {
        btnModifierProjet.addEventListener('click', function() {
            formModifierProjet.style.display = 'block';
            formAjouterTache.style.display = 'none';
        });
    }

    // Bouton "Ajouter une tâche"
    if (btnAjouterTache) {
        btnAjouterTache.addEventListener('click', function() {
            formAjouterTache.style.display = 'block';
            formModifierProjet.style.display = 'none';
        });
    }

    // Bouton "Annuler" du formulaire de modification de projet
    if (btnAnnulerProjet) {
        btnAnnulerProjet.addEventListener('click', function() {
            formModifierProjet.style.display = 'none';
        });
    }

    // Bouton "Annuler" du formulaire d'ajout de tâche
    if (btnAnnulerTache) {
        btnAnnulerTache.addEventListener('click', function() {
            formAjouterTache.style.display = 'none';
        });
    }

});