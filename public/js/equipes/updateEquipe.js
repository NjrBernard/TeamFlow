const btnChanger = document.getElementById('btnChangerRecruteur');
const selectRecruteur = document.getElementById('selectRecruteur');
const buttonsRecruteur = document.getElementById('buttonsRecruteur');
const btnAnnuler = document.getElementById('btnAnnulerChangement');

if (btnChanger) {
    btnChanger.addEventListener('click', function () {
        // Afficher le select et les boutons
        selectRecruteur.classList.remove('hidden');
        buttonsRecruteur.classList.remove('hidden');
    });
}

if (btnAnnuler) {
    btnAnnuler.addEventListener('click', function () {
        // Masquer le select et les boutons
        selectRecruteur.classList.add('hidden');
        buttonsRecruteur.classList.add('hidden');
    });
}