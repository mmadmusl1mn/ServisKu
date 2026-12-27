/* ==========================================================================
   ServisKu — Dark Mode
   Loaded in <head>, before the page is drawn, so a dark page never flashes white.
   The colours themselves are in css/dark.css.
   ========================================================================== */
(() => {
    const STORAGE_KEY = 'servisku-theme';
    const root = document.documentElement;

    const isDark = () => root.dataset.bsTheme === 'dark';

    // Remember the choice in this browser. Private windows can block storage, so ignore that error.
    const loadTheme = () => {
        try {
            return localStorage.getItem(STORAGE_KEY);
        } catch {
            return null;
        }
    };
    const saveTheme = (theme) => {
        try {
            localStorage.setItem(STORAGE_KEY, theme);
        } catch {
            // The theme still changes, it is just not remembered.
        }
    };

    // Bootstrap 5.3 and dark.css both read the data-bs-theme attribute on <html>.
    const applyTheme = (theme) => {
        root.dataset.bsTheme = theme === 'dark' ? 'dark' : 'light';
        document.querySelectorAll('.sk-theme-toggle').forEach((button) => {
            button.setAttribute('aria-checked', String(isDark()));
        });
        // Tell the dashboard charts to change colour too.
        document.dispatchEvent(new CustomEvent('sk:theme'));
    };

    // Light is the default until the user picks dark.
    applyTheme(loadTheme());

    // Switch theme with a circle that opens from the button.
    const switchTheme = (button) => {
        const next = isDark() ? 'light' : 'dark';
        saveTheme(next);

        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (!document.startViewTransition || reducedMotion) {
            applyTheme(next); // Older browser or reduced motion: change at once.
            return;
        }

        // The circle starts at the button and must reach the furthest corner of the screen.
        const box = button.getBoundingClientRect();
        const x = box.left + box.width / 2;
        const y = box.top + box.height / 2;
        const radius = Math.hypot(Math.max(x, innerWidth - x), Math.max(y, innerHeight - y));
        root.style.setProperty('--sk-reveal-x', `${x}px`);
        root.style.setProperty('--sk-reveal-y', `${y}px`);
        root.style.setProperty('--sk-reveal-r', `${radius}px`);

        root.classList.add('sk-theme-switching');
        const transition = document.startViewTransition(() => applyTheme(next));
        transition.finished.finally(() => root.classList.remove('sk-theme-switching'));
    };

    document.addEventListener('DOMContentLoaded', () => {
        applyTheme(root.dataset.bsTheme); // The button exists now, so set its state.
        document.querySelectorAll('.sk-theme-toggle').forEach((button) => {
            button.addEventListener('click', () => switchTheme(button));
        });
    });

    // Keep other open ServisKu tabs on the same theme.
    window.addEventListener('storage', (e) => {
        if (e.key === STORAGE_KEY) applyTheme(e.newValue);
    });
})();
