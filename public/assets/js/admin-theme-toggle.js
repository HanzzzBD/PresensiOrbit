(function() {
    var STORAGE_KEY = 'theme';
    function applyMode(mode) {
        var isDark = mode === 'dark';
        document.body.classList.toggle('dark-mode', isDark);
        var icon = document.getElementById('darkModeIcon');
        if (icon) {
            icon.classList.toggle('fa-sun', isDark);
            icon.classList.toggle('fa-moon', !isDark);
        }
    }
    var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
    var saved = localStorage.getItem(STORAGE_KEY) || (prefersDark ? 'dark' : 'light');
    applyMode(saved);
    var btn = document.getElementById('toggleDarkMode');
    if (btn) {
        btn.addEventListener('click', function() {
            var next = document.body.classList.contains('dark-mode') ? 'light' : 'dark';
            localStorage.setItem(STORAGE_KEY, next);
            applyMode(next);
        });
    }
})();




