document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('globalSearchInput');
    const searchInfo = document.getElementById('searchInfo');
    const tbody = document.getElementById('personsList');
    
    if (!searchInput || !tbody) return;

    const rows = Array.from(tbody.querySelectorAll('tr'));
    const totalRows = rows.length;

    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase().trim();
        let visibleCount = 0;

        rows.forEach(row => {
            const nom = (row.dataset.nom || '').toLowerCase();
            const prenom = (row.dataset.prenom || '').toLowerCase();
            const email = (row.dataset.email || '').toLowerCase();
            const role = (row.dataset.role || '').toLowerCase();
            const tjm = (row.dataset.tjm || '').toLowerCase();
            const equipe = (row.dataset.equipe || '').toLowerCase(); // 🔹 AJOUT

            const match = 
                nom.includes(searchTerm) ||
                prenom.includes(searchTerm) ||
                email.includes(searchTerm) ||
                role.includes(searchTerm) ||
                tjm.includes(searchTerm) ||
                equipe.includes(searchTerm); // 🔹 AJOUT

            if (match) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        if (searchTerm === '') {
            searchInfo.textContent = '';
        } else {
            searchInfo.textContent = `${visibleCount} personne(s) trouvée(s) sur ${totalRows}`;
        }
    });
});