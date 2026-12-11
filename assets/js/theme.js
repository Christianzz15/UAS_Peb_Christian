(function () {
    const STORAGE_KEY = 'scentory-theme';

    function getPreferredTheme() {
        const saved = localStorage.getItem(STORAGE_KEY);
        if (saved === 'light' || saved === 'dark') {
            return saved;
        }
        return 'dark'; // Default: Dark Luxury
    }

    function applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem(STORAGE_KEY, theme);
        updateToggleUI(theme);
    }

    function updateToggleUI(theme) {
        const btns = document.querySelectorAll('[data-theme-toggle]');
        btns.forEach(btn => {
            btn.innerHTML = theme === 'dark'
                ? '☀️ <span>Light Mode</span>'
                : '🌙 <span>Dark Mode</span>';
            btn.setAttribute('aria-label', theme === 'dark' ? 'Aktifkan Mode Terang' : 'Aktifkan Mode Gelap');
        });
    }

    window.toggleScentoryTheme = function () {
        const current = document.documentElement.getAttribute('data-theme') || getPreferredTheme();
        applyTheme(current === 'dark' ? 'light' : 'dark');
    };

    // Terapkan tema secepat mungkin sebelum render selesai
    applyTheme(getPreferredTheme());

    document.addEventListener('DOMContentLoaded', function () {
        updateToggleUI(getPreferredTheme());
    });
})();