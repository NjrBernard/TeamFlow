    const input = document.getElementById('globalSearchInput');
    const rows = document.querySelectorAll('#projectsList tr');
    const searchInfo = document.getElementById('searchInfo');

    function filterProjects() {
        const query = input.value.toLowerCase().trim();
        let visibleCount = 0;

        rows.forEach(row => {
            const nom = row.dataset.nom.toLowerCase();
            const date_debut = row.dataset.date_debut.toLowerCase();
            const date_fin = row.dataset.date_fin.toLowerCase();
            const effort_estime = row.dataset.effort_estime.toLowerCase();
            const effort_reel = row.dataset.effort_reel.toLowerCase();
            const statut = row.dataset.statut.toLowerCase();
            const id_personnel = row.dataset.id_personnel.toLowerCase();
            const id_client = row.dataset.id_client.toLowerCase();
            const match = nom.includes(query) || date_debut.includes(query) || date_fin.includes(query) || effort_estime.includes(query) || effort_reel.includes(query) || statut.includes(query) || id_personnel.includes(query) || id_client.includes(query);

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

    input.addEventListener('input', filterProjects);
