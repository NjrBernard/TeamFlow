// MODAL SUPPRESSION MULTIPLE ÉQUIPES
document.addEventListener('DOMContentLoaded', function() {

    /* ---------------------------------------------------------
       RÉFÉRENCES DOM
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

    if (!deleteForm || !deleteBtn || !modalDelete || !deleteMessage || !confirmDeleteBtn) {
        console.warn("Suppression multiple : éléments manquants dans le DOM.");
        return;
    }

    /* ---------------------------------------------------------
       MISE À JOUR DU BOUTON SUPPRIMER
    --------------------------------------------------------- */
    function updateDeleteBtn() {
        const checkedCount = document.querySelectorAll('input[name="ids[]"]:checked').length;
        deleteBtn.disabled = checkedCount === 0;
        deleteBtn.textContent = `Supprimer sélection (${checkedCount})`;
    }

    checkboxes.forEach(cb => cb.addEventListener('change', updateDeleteBtn));

    if (selectAll) {
        selectAll.addEventListener('change', function() {
            checkboxes.forEach(cb => cb.checked = this.checked);
            updateDeleteBtn();
        });
    }

    /* ---------------------------------------------------------
       OUVERTURE MODAL SUPPRESSION
    --------------------------------------------------------- */
    deleteBtn.addEventListener('click', function(e) {
        e.preventDefault();

        const checkedBoxes = document.querySelectorAll('input[name="ids[]"]:checked');

        if (checkedBoxes.length === 0) {
            alert('Sélectionnez au moins une équipe');
            return;
        }

        let message = "";

        checkedBoxes.forEach(cb => {
            const row = cb.closest('tr');

            const nameCell = row.querySelector('.small-name');
            const descCell = row.querySelector('.large-number');

            const nom = nameCell ? nameCell.textContent.trim() : "(Nom inconnu)";
            const description = descCell ? descCell.textContent.trim() : "(Description inconnue)";

            message += `• <strong>${nom}</strong> — ${description}<br>`;
        });

        deleteMessage.innerHTML = `
            Vous êtes sur le point de supprimer les équipes suivantes :<br><br>
            ${message}
            <br>Cette action est irréversible.
        `;

        modalDelete.style.display = 'flex';
    });

    /* ---------------------------------------------------------
       FERMETURE MODAL
    --------------------------------------------------------- */
    if (cancelBtn) {
        cancelBtn.addEventListener('click', () => modalDelete.style.display = 'none');
    }

    if (closeDeleteModalBtn) {
        closeDeleteModalBtn.addEventListener('click', () => modalDelete.style.display = 'none');
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            modalDelete.style.display = 'none';
        }
    });

    /* ---------------------------------------------------------
       CONFIRMATION SUPPRESSION
    --------------------------------------------------------- */
    confirmDeleteBtn.addEventListener('click', function(e) {
        e.preventDefault();
        modalDelete.style.display = 'none';
        deleteForm.submit();
    });

    updateDeleteBtn();
});