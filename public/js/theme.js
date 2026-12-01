// Theme switching. The initial theme is set earlier by partials/theme.html.php (before CSS).
// Saved choice ('light' | 'dark') wins over the system preference; 'system' removes the saved choice.

const storageKey = 'theme';
const colorSchemeQuery = window.matchMedia('(prefers-color-scheme: dark)');
const themeOptions = document.querySelectorAll('input[name="theme"]');

function getSavedTheme() {
    try {
        const theme = localStorage.getItem(storageKey);
        return theme === 'light' || theme === 'dark' ? theme : null;
    } catch (error) {
        return null;
    }
}

function saveTheme(theme) {
    try {
        if (theme === null) {
            localStorage.removeItem(storageKey);
        } else {
            localStorage.setItem(storageKey, theme);
        }
    } catch (error) {
        // Storage unavailable: the theme still works for the current page.
    }
}

function getSystemTheme() {
    return colorSchemeQuery.matches ? 'dark' : 'light';
}

function applyTheme(theme) {
    document.documentElement.dataset.theme = theme;
}

function syncThemeOptions() {
    const selected = getSavedTheme() ?? 'system';

    themeOptions.forEach((option) => {
        option.checked = option.value === selected;
    });
}

themeOptions.forEach((option) => {
    option.addEventListener('change', () => {
        if (option.value === 'system') {
            saveTheme(null);
            applyTheme(getSystemTheme());
        } else {
            saveTheme(option.value);
            applyTheme(option.value);
        }
    });
});

colorSchemeQuery.addEventListener('change', () => {
    if (getSavedTheme() !== null) {
        return;
    }

    applyTheme(getSystemTheme());
});

syncThemeOptions();
