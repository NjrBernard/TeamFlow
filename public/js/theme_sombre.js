    const toggle = document.getElementById('theme-toggle');

    // Charger le thème sauvegardé
    if (localStorage.getItem('theme') === 'dark') {
        document.body.classList.add('dark')
    };

    toggle.addEventListener('click', () => {
        document.body.classList.toggle('dark');

        // Sauvegarde du thème
        if (document.body.classList.contains('dark')) {
            localStorage.setItem('theme', 'dark');
        } else {
            localStorage.setItem('theme', 'light');
        }
    });
