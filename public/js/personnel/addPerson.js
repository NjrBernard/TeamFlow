console.log("JS chargé");
document.addEventListener('DOMContentLoaded', function() {

    const openModalBtn = document.getElementById('openModal');
    const modalOverlay = document.getElementById('modalPerson');
    const closeModalBtn = document.getElementById('closeModal');
    const formPerson = document.getElementById('formPerson');

    if (!openModalBtn || !modalOverlay) {
        console.error('❌ IDs manquants: openModal ou modalPerson');
        return;
    }


    // OUVERTURE
    openModalBtn.addEventListener('click', function(e) {
        e.preventDefault();
        modalOverlay.classList.remove('hidden');
        modalOverlay.style.display = 'flex';
        modalOverlay.style.opacity = '1';
        document.body.style.overflow = 'hidden';
    });

    // FERMETURE
    function closeModal() {
        modalOverlay.classList.add('hidden');
        modalOverlay.style.display = 'none';
        modalOverlay.style.opacity = '0';
        document.body.style.overflow = '';
        formPerson?.reset();
        clearErrors();
    }

    closeModalBtn?.addEventListener('click', closeModal);
    modalOverlay.addEventListener('click', function(e) {
        if (e.target === modalOverlay) closeModal();
    });
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeModal();
    });

  formPerson?.addEventListener('submit', function(e) {
    e.preventDefault();
    clearErrors();

    let valid = true;

    const requiredFields = formPerson.querySelectorAll('[required]');

    requiredFields.forEach(field => {
        const errorTag = field.parentElement.querySelector('.field-error');

        if (field.value.trim() === '') {
            valid = false;

            if (errorTag) {
                errorTag.textContent = `Le champ "${field.name}" doit être rempli.`;
                errorTag.style.color = 'red';
            }
        }
    });

    if (!valid) {
        return; // bloque la soumission
    }

    formPerson.submit();
});


    // Helpers erreurs
    function showErrors(errors) {
        const errorBox = document.getElementById('modal-error');
        if (!errorBox) return;

        errorBox.innerHTML = errors.join('<br>');
        errorBox.style.display = 'block';
    }

    function clearErrors() {
        const errorBox = document.getElementById('modal-error');
        if (!errorBox) return;

        errorBox.innerHTML = '';
        errorBox.style.display = 'none';
    }
});