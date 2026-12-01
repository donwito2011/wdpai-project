<script>
    // Sets data-theme on <html> before CSS loads to avoid a flash of the wrong theme (FOUC).
    // Priority: saved user choice in localStorage, then the system preference.
    (function () {
        const storageKey = 'theme';
        let savedTheme = null;

        try {
            savedTheme = localStorage.getItem(storageKey);
        } catch (error) {
            savedTheme = null;
        }

        const hasSavedTheme = savedTheme === 'light' || savedTheme === 'dark';
        const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

        document.documentElement.dataset.theme = hasSavedTheme
            ? savedTheme
            : (systemPrefersDark ? 'dark' : 'light');
    })();
</script>
