document.addEventListener('DOMContentLoaded', function () {
    const burger = document.getElementById('burger-toggle');
    const sidebar = document.querySelector('.sidebar');

    // Applique l’état mémorisé au chargement
    const folded = localStorage.getItem('sidebar-folded');
    // Par défaut, visible (active) si jamais rien stocké
    if (sidebar) {
        if (folded === 'true') {
            sidebar.classList.remove('active');
        } else {
            sidebar.classList.add('active');
        }
    }

    if (burger && sidebar) {
        burger.addEventListener('click', function (e) {
            e.preventDefault();
            const isActive = sidebar.classList.toggle('active');
            localStorage.setItem('sidebar-folded', !isActive); // Stocke le contraire de "active"
        });
    }
});