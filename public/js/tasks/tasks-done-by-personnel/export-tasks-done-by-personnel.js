
// <!-- Export des tâches filtrées -->

// <!-- Permet une MàJ de l'URL pour conserver les filtres lors de l'export -->

function updateUrl() {
    const params = new URLSearchParams(window.location.search);

    params.set('personnel', collaborateurFilter.value);
    params.set('status', statusFilter.value);

    window.location.search = params.toString();
}

collaborateurFilter.addEventListener('change', updateUrl);
statusFilter.addEventListener('change', updateUrl);


// <!-- Permer une MàJ dynamique des liens d'export pour conserver les filtres sans recharger la page (optionnel) : -->

function updateExportLinks() {
    const personnelId = document.getElementById('collaborateurFilter').value;
    const status = document.getElementById('statusFilter').value;

    document.getElementById('exportPdf').href =
        `/tasks/export/pdf?personnel=${personnelId}&status=${status}`;

    document.getElementById('exportExcel').href =
        `/tasks/export/excel?personnel_id=${personnelId}&status=${status}`;
}

collaborateurFilter.addEventListener('change', updateExportLinks);
statusFilter.addEventListener('change', updateExportLinks);

// init au chargement
updateExportLinks();
