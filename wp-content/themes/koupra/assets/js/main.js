(function () {
    var hamburger = document.querySelector('.hamburger');
    var overlay = document.getElementById('mobile-nav-overlay');
    var panel = document.getElementById('mobile-nav-panel');
    var closeBtn = panel ? panel.querySelector('.mobile-nav-close') : null;

    if (!hamburger || !overlay || !panel) {
        return;
    }

    function openNav() {
        overlay.classList.add('is-open');
        panel.classList.add('is-open');
        document.body.classList.add('nav-open');
        hamburger.setAttribute('aria-expanded', 'true');
    }

    function closeNav() {
        overlay.classList.remove('is-open');
        panel.classList.remove('is-open');
        document.body.classList.remove('nav-open');
        hamburger.setAttribute('aria-expanded', 'false');
    }

    hamburger.addEventListener('click', function () {
        if (panel.classList.contains('is-open')) {
            closeNav();
        } else {
            openNav();
        }
    });

    overlay.addEventListener('click', closeNav);

    if (closeBtn) {
        closeBtn.addEventListener('click', closeNav);
    }

    panel.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', closeNav);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeNav();
        }
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 768) {
            closeNav();
        }
    });
})();
