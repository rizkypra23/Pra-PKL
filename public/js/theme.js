(function () {
    const storageKey = 'uks-theme';
    let savedTheme = 'light';

    try {
        savedTheme = window.localStorage.getItem(storageKey) || 'light';
    } catch (error) {
        console.warn('Preferensi tema tidak dapat dibaca.', error);
    }

    function applyTheme(theme) {
        const selectedTheme = theme === 'dark' ? 'dark' : 'light';
        document.documentElement.dataset.theme = selectedTheme;

        try {
            window.localStorage.setItem(storageKey, selectedTheme);
        } catch (error) {
            console.warn('Preferensi tema tidak dapat disimpan.', error);
        }

        document.dispatchEvent(new CustomEvent('themechange', {
            detail: { theme: selectedTheme }
        }));

        updateThemeControls(selectedTheme);
    }

    function updateThemeControls(theme) {
        document.querySelectorAll('[data-theme-label]').forEach(function (label) {
            label.textContent = theme === 'dark' ? 'Mode terang' : 'Mode gelap';
        });

        document.querySelectorAll('[data-theme-choice]').forEach(function (button) {
            button.setAttribute('aria-pressed', String(button.dataset.themeChoice === theme));
        });
    }

    applyTheme(savedTheme);

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-theme-toggle]').forEach(function (button) {
            button.addEventListener('click', function () {
                applyTheme(document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark');
            });
        });

        document.querySelectorAll('[data-theme-choice]').forEach(function (button) {
            button.addEventListener('click', function () {
                applyTheme(button.dataset.themeChoice);
            });
        });

        updateThemeControls(document.documentElement.dataset.theme);
    });
})();
