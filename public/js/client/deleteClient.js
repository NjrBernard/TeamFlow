document.addEventListener('DOMContentLoaded', function() {

    /* ---------------------------------------------------------
       MODAL SUPPRESSION MULTIPLE
    --------------------------------------------------------- */
    const deleteForm = document.getElementById('deleteForm');
    const deleteBtn = document.getElementById('openDeleteModal');
    const modalDelete = document.getElementById('modalDelete');
    const deleteMessage = document.getElementById('deleteMessage');
    const cancelBtn = document.getElementById('cancelDelete');
    const closeDeleteModalBtn = document.getElementById('closeDeleteModal');
    const confirmDeleteBtn = document.querySelector('#confirmDeleteForm .btn-submit');
    const checkboxes = document.querySelectorAll('input[name="ids[]"]');
    const selectAll = document.getElementById('selectAll');

    // Vérification des éléments essentiels
    if (!deleteForm || !deleteBtn || !modalDelete || !deleteMessage || !confirmDeleteBtn) {
        console.warn("Suppression multiple : éléments manquants dans le DOM.");
        return;
    }

    // Mise à jour du bouton supprimer
    function updateDeleteBtn() {
        const checkedCount = document.querySelectorAll('input[name="ids[]"]:checked').length;
        deleteBtn.disabled = checkedCount === 0;
        deleteBtn.textContent = `Supprimer sélection (${checkedCount})`;
    }

    // Checkbox individuelles
    checkboxes.forEach(cb => cb.addEventListener('change', updateDeleteBtn));

    // Select All (si présent)
    if (selectAll) {
        selectAll.addEventListener('change', function() {
            checkboxes.forEach(cb => cb.checked = this.checked);
            updateDeleteBtn();
        });
    }

    // Ouvrir modal suppression
    deleteBtn.addEventListener('click', function(e) {
        e.preventDefault();

        const checkedBoxes = document.querySelectorAll('input[name="ids[]"]:checked');

        if (checkedBoxes.length === 0) {
            alert('Sélectionnez au moins un client');
            return;
        }

        let message = '';
        checkedBoxes.forEach(cb => {
            const row = cb.closest('tr');
            const nom = row.querySelector('.name').textContent.trim();
            const siren = row.querySelector('.large-number').textContent.trim();

            message += `Êtes-vous sûr de vouloir supprimer le client <strong>${nom}</strong> (SIREN: ${siren}) ?<br>`;
        });

        deleteMessage.innerHTML = message;
        modalDelete.style.display = 'flex'; // ou block selon ton CSS
    });

    // Fermer modal suppression
    if (cancelBtn) {
        cancelBtn.addEventListener('click', function() {
            modalDelete.style.display = 'none';
        });
    }

    if (closeDeleteModalBtn) {
        closeDeleteModalBtn.addEventListener('click', function() {
            modalDelete.style.display = 'none';
        });
    }

    // Confirmer suppression
    confirmDeleteBtn.addEventListener('click', function(e) {
        e.preventDefault();
        modalDelete.style.display = 'none';
        deleteForm.submit();
    });

    /* ---------------------------------------------------------
       FERMETURE GLOBALE AVEC ESC
    --------------------------------------------------------- */
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            modalDelete.style.display = 'none';
        }
    });

    // Init bouton au chargement
    updateDeleteBtn();
});