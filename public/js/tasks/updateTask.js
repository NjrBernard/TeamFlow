/**
 * Gestion de l'affichage des formulaires dans update-task
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // Récupération des éléments
    const btnAjouterEffort = document.getElementById('btnAjouterEffort');
    const btnModifierStatut = document.getElementById('btnModifierStatut');
    const btnAnnulerEffort = document.getElementById('btnAnnulerEffort');
    const btnAnnulerStatut = document.getElementById('btnAnnulerStatut');
    
    const formAjouterEffort = document.getElementById('formAjouterEffort');
    const formModifierStatut = document.getElementById('formModifierStatut');

    // Bouton "Ajouter de l'effort"
    if (btnAjouterEffort) {
        btnAjouterEffort.addEventListener('click', function() {
            formAjouterEffort.style.display = 'block';
            if (formModifierStatut) {
                formModifierStatut.style.display = 'none';
            }
        });
    }

    // Bouton "Annuler" du formulaire d'effort
    if (btnAnnulerEffort) {
        btnAnnulerEffort.addEventListener('click', function() {
            formAjouterEffort.style.display = 'none';
        });
    }

    // Bouton "Modifier le statut" (uniquement pour Recruteur/Dirigeant)
    if (btnModifierStatut) {
        btnModifierStatut.addEventListener('click', function() {
            formModifierStatut.style.display = 'block';
            formAjouterEffort.style.display = 'none';
        });
    }

    // Bouton "Annuler" du formulaire de statut
    if (btnAnnulerStatut) {
        btnAnnulerStatut.addEventListener('click', function() {
            formModifierStatut.style.display = 'none';
        });
    }

});