const input = document.getElementById('globalSearchInput');
    const rows = document.querySelectorAll('#tasksList tr');
    const searchInfo = document.getElementById('searchInfo');

    function filterTasks() {
        const query = input.value.toLowerCase().trim();
        let visibleCount = 0;

        rows.forEach(row => {
            const nom = row.dataset.nom.toLowerCase();
            const date_debut = row.dataset.date_debut.toLowerCase();
            const date_fin = row.dataset.date_fin.toLowerCase();
            const id_projet = row.dataset.id_projet.toLowerCase();
            const effort = row.dataset.effort.toLowerCase();
            const statut = row.dataset.statut.toLowerCase();

            const match = nom.includes(query) || date_debut.includes(query) || date_fin.includes(query) || id_projet.includes(query) || effort.includes(query) || statut.includes(query);

            row.style.display = match ? '' : 'none';
            if (match) visibleCount++;
        });

        // Afficher les infos de recherche
        if (query) {
            searchInfo.textContent = visibleCount + ' résultat' + (visibleCount > 1 ? 's' : '') + ' pour "' + query + '"';
        } else {
            searchInfo.textContent = '';
        }
    }

    input.addEventListener('input', filterTasks);