(function () {
    var dialog = document.getElementById('modal-ofertas');
    var btnOpen = document.getElementById('btn-ver-ofertas');
    if (!dialog || !btnOpen) return;
    var btnClose = dialog.querySelector('.modal-close');

    var isClosing = false;
    function closeModal() {
        if (isClosing) return;
        isClosing = true;
        dialog.classList.add('is-closing');
        dialog.addEventListener('animationend', function handler(e) {
            if (e.target !== dialog) return;
            dialog.classList.remove('is-closing');
            dialog.close();
            isClosing = false;
            dialog.removeEventListener('animationend', handler);
        });
    }

    btnOpen.addEventListener('click', function () {
        dialog.showModal();
    });

    btnClose.addEventListener('click', closeModal);

    dialog.addEventListener('click', function (e) {
        if (e.target === dialog) closeModal();
    });

    dialog.addEventListener('cancel', function (e) {
        e.preventDefault();
        closeModal();
    });
})();