{{--
    AGED — Theme anti-flash inline.
    Doit être exécuté DANS <head>, APRÈS <meta charset>, AVANT @vite
    et avant toute CSS inline qui peignent le body.
    - respecte :
        1. localStorage 'aged-theme' (priorité max)
        2. préférence système prefers-color-scheme
        3. fallback 'light'
    Ecrit la classe sur <html> AVANT que le CSS ne s'applique → zero flash.
--}}
<style>
    [x-cloak] {
        display: none !important;
    }
</style>
<script>
(function () {
    try {
        var stored = null;
        try { stored = localStorage.getItem('aged-theme'); } catch (e) { stored = null; }
        var root = document.documentElement;
        var mode = (function () {
            if (stored === 'dark' || stored === 'light') return stored;
            if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) return 'dark';
            return 'light';
        })();
        root.classList.remove('light', 'dark');
        root.classList.add(mode);
        root.style.colorScheme = mode;
    } catch (e) {
        document.documentElement.classList.add('light');
    }
})();
</script>
