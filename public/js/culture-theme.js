(function () {
    const preferenceKey = 'culture-theme';
    const root = document.documentElement;

    function readPreference() {
        try {
            const saved = localStorage.getItem(preferenceKey);
            if (saved === 'light' || saved === 'dark') return saved;

            const legacyDarkMode = localStorage.getItem('darkMode');
            const legacyTheme = localStorage.getItem('theme') || localStorage.getItem('moderateur_theme');
            const legacy = legacyDarkMode === 'true' ? 'dark' : legacyDarkMode === 'false' ? 'light' : legacyTheme;

            if (legacy === 'light' || legacy === 'dark') {
                localStorage.setItem(preferenceKey, legacy);
                return legacy;
            }
        } catch (error) {
            // Keep the theme usable when browser storage is disabled.
        }

        return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }

    function applyTheme(theme, persist) {
        const isDark = theme === 'dark';
        root.classList.toggle('dark', isDark);
        root.dataset.theme = theme;

        if (document.body) {
            document.body.classList.toggle('dark', isDark);
            document.body.classList.toggle('light', !isDark);
            document.body.classList.toggle('bg-dark', isDark && document.body.classList.contains('moderator-layout'));
        }

        document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
            button.setAttribute('aria-label', isDark ? 'Activer le mode clair' : 'Activer le mode sombre');
            button.setAttribute('title', isDark ? 'Mode clair' : 'Mode sombre');
            const icon = button.querySelector('[data-theme-icon]');
            if (icon) {
                icon.className = icon.classList.contains('bi')
                    ? `bi bi-${isDark ? 'sun' : 'moon'}`
                    : `fas fa-${isDark ? 'sun' : 'moon'}`;
            }
        });

        if (persist) {
            try {
                localStorage.setItem(preferenceKey, theme);
            } catch (error) {
                // The active page still changes even when storage is unavailable.
            }
        }
    }

    applyTheme(readPreference(), false);

    document.addEventListener('DOMContentLoaded', function () {
        applyTheme(root.dataset.theme || readPreference(), false);
        document.addEventListener('click', function (event) {
            const button = event.target.closest('[data-theme-toggle]');
            if (!button) return;
            applyTheme(root.dataset.theme === 'dark' ? 'light' : 'dark', true);
        });
    });

    window.addEventListener('storage', function (event) {
        if (event.key === preferenceKey) applyTheme(event.newValue === 'dark' ? 'dark' : 'light', false);
    });

    if (window.matchMedia) {
        const systemTheme = window.matchMedia('(prefers-color-scheme: dark)');
        const syncSystemTheme = function (event) {
            try {
                if (!localStorage.getItem(preferenceKey)) applyTheme(event.matches ? 'dark' : 'light', false);
            } catch (error) {
                applyTheme(event.matches ? 'dark' : 'light', false);
            }
        };
        if (systemTheme.addEventListener) systemTheme.addEventListener('change', syncSystemTheme);
        else if (systemTheme.addListener) systemTheme.addListener(syncSystemTheme);
    }
})();
