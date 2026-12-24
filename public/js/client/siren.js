// Récupération des éléments du formulaire
const sirenInput = document.getElementById('sirenInput');
const nomEntreprise = document.getElementById('nomEntreprise');
const adresseEntreprise = document.getElementById('adresseEntreprise');
const formClient = document.getElementById('formClient');
const modal = document.getElementById('modalClient');
const openBtn = document.getElementById('openModal');
const closeBtn = document.getElementById('closeModal');

// Groupes à afficher/masquer
const groupNom = document.getElementById('groupNom');
const groupAdresse = document.getElementById('groupAdresse');

// ----------------------
// OUVERTURE / FERMETURE MODAL
// ----------------------

openBtn.addEventListener('click', () => {
    modal.style.display = 'flex';
});

closeBtn.addEventListener('click', () => {
    modal.style.display = 'none';
});

// Fermer en cliquant en dehors
modal.addEventListener('click', (e) => {
    if (e.target === modal) {
        modal.style.display = 'none';
    }
});

// ----------------------
// VALIDATION DU FORMULAIRE
// ----------------------

if (sirenInput && formClient) {

    formClient.addEventListener('submit', function (e) {
        const siren = sirenInput.value.trim();

        if (siren.length !== 9 || nomEntreprise.value === '') {
            e.preventDefault();
            alert("Veuillez d'abord vérifier le SIREN avant de soumettre.");
        }
    });

    // ----------------------
    // RÉCUPÉRATION DES DONNÉES SIREN
    // ----------------------

    sirenInput.addEventListener('blur', function () {

        const siren = this.value.trim();

        // Vérification simple du format SIREN
        if (!/^\d{9}$/.test(siren)) {
            return;
        }

        // Appel à ton API interne
        fetch('/api/siren/' + siren)
            .then(response => response.json())
            .then(data => {
console.log(data);

                if (data.error) {
                    alert(data.error);

                    nomEntreprise.value = '';
                    adresseEntreprise.value = '';

                    groupNom.classList.add('hidden');
                    groupAdresse.classList.add('hidden');
                    return;
                }

                // Remplissage automatique
                nomEntreprise.value = data.nom || '';
                adresseEntreprise.value = data.adresse || '';

                // Affichage des champs
                groupNom.classList.remove('hidden');
                groupAdresse.classList.remove('hidden');
            })
            .catch((e) => {
                alert("Erreur lors de la récupération des données SIREN.");
                console.log(e);
            });
    });
}