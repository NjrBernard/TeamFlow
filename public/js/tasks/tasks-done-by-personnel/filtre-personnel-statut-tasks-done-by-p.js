// <!-- Permet de filtrer les tâches en fonction du collaborateur et du statut sélectionnés -->

const collaborateurFilter = document.getElementById('collaborateurFilter');
const statusFilter = document.getElementById('statusFilter');
const tableRows = document.querySelectorAll('#tasksTable tbody tr');

function filterRows() {
    const selectedPersonnel = parseInt(collaborateurFilter.value);
    const selectedStatus = statusFilter.value;

    tableRows.forEach(row => {
        const matchPersonnel = (selectedPersonnel === 0) || (parseInt(row.dataset.personnelId) === selectedPersonnel);
        const matchStatus = (selectedStatus === 'all') || (row.dataset.status === selectedStatus);
        row.style.display = (matchPersonnel && matchStatus) ? '' : 'none';
    });
}

// Événements sur les filtres
collaborateurFilter.addEventListener('change', filterRows);
statusFilter.addEventListener('change', filterRows);

// Filtrage initial
filterRows();
