document.querySelectorAll('[data-confirm]').forEach((element) => {
    element.addEventListener('click', (event) => {
        if (!window.confirm(element.dataset.confirm || 'Lanjutkan tindakan ini?')) event.preventDefault();
    });
});
