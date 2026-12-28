(function () {
    'use strict';

    const STORAGE_KEY = 'simas-theme';
    const savedTheme = localStorage.getItem(STORAGE_KEY);
    let isDark = savedTheme === 'dark';

    function applyTheme(dark) {
        document.documentElement.classList.toggle('dark', dark);
        document.documentElement.style.colorScheme = dark ? 'dark' : 'light';
        localStorage.setItem(STORAGE_KEY, dark ? 'dark' : 'light');

        const buttons = document.querySelectorAll('.theme-toggle');
        buttons.forEach(function (button) {
            button.setAttribute('aria-pressed', dark ? 'true' : 'false');
            button.setAttribute('aria-label', dark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
            button.innerHTML = dark
                ? '<span aria-hidden="true">☀</span><span class="theme-toggle-text">Terang</span>'
                : '<span aria-hidden="true">☾</span><span class="theme-toggle-text">Gelap</span>';
        });
    }

    applyTheme(isDark);

    document.addEventListener('DOMContentLoaded', function () {
        const nav = document.querySelector('.nav-links, .nav-menu, .nav');
        if (!nav || nav.querySelector('.theme-toggle')) return;

        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'theme-toggle';
        button.addEventListener('click', function () {
            isDark = !document.documentElement.classList.contains('dark');
            applyTheme(isDark);
        });

        nav.appendChild(button);
        applyTheme(document.documentElement.classList.contains('dark'));
    });
})();
