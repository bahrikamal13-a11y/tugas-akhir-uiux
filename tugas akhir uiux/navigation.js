(function () {
    'use strict';

    const root = new URL('.', document.currentScript.src);
    const routes = {
        landing: new URL('landing page/index.html', root).href,
        layanan: new URL('promosi%20produk/index.html#layanan', root).href,
        form: new URL('form%20input/form.html', root).href,
        carousel: new URL('carousel/index.html', root).href,
        login: new URL('login/login.html', root).href,
        promosi: new URL('promosi%20produk/index.html', root).href
    };

    function normalize(text) {
        return (text || '')
            .toLowerCase()
            .replace(/&amp;/g, '&')
            .replace(/[^a-z0-9]+/g, ' ')
            .trim();
    }

    function routeForLink(link) {
        const key = normalize(link.textContent);
        const href = (link.getAttribute('href') || '').toLowerCase();

        if (key === 'beranda' || key === 'landing page') return routes.landing;
        if (key === 'layanan' || key === 'fitur utama') return routes.layanan;
        if (key === 'form surat' || key === 'demo input' || key === 'form input surat') return routes.form;
        if (key === 'galeri' || key === 'carousel' || key === 'pratinjau modul') return routes.carousel;
        if (key === 'login' || key === 'login user') return routes.login;

        if (href === '#form-surat' || href === '#formsurat') return routes.form;
        if (href === '#galeri' || href === '#carousel') return routes.carousel;
        if (href === '#login') return routes.login;
        if (href === '#layanan') return routes.layanan;
        if (href === '#portal') return routes.carousel;
        if (href === '#beranda') return routes.landing;

        if (key.includes('ajukan demo') ||
            key.includes('konsultasi implementasi') ||
            key.includes('jadwalkan presentasi') ||
            key.includes('ajukan penawaran')) return routes.form;

        return null;
    }

    document.querySelectorAll('a[href]').forEach(function (link) {
        const route = routeForLink(link);
        if (route) link.setAttribute('href', route);
    });

    window.toggleMenu = function () {
        const menu = document.getElementById('navMenu');
        if (menu) menu.classList.toggle('active');
    };

    const loginForm = document.querySelector('.login-form');
    if (loginForm) {
        loginForm.addEventListener('submit', function (event) {
            const action = (loginForm.getAttribute('action') || '').trim();
            if (action !== '' && action !== '#') return;
            event.preventDefault();

            const username = document.getElementById('username');
            if (username && !username.value.trim()) {
                username.focus();
                return;
            }

            window.location.href = routes.carousel;
        });

        const ssoButton = loginForm.querySelector('.btn-sso');
        if (ssoButton) {
            ssoButton.addEventListener('click', function () {
                window.location.href = routes.carousel;
            });
        }
    }
})();
