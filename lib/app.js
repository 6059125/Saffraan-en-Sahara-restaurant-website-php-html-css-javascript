document.addEventListener('DOMContentLoaded', () => {
    const menuBtn = document.getElementById('menu-btn');
    const nav = document.getElementById('nav');

    // =========================
    // HAMBURGER MENU
    // =========================
    if (menuBtn && nav) {
        menuBtn.addEventListener('click', function () {
            const open = nav.classList.toggle('open');
            menuBtn.setAttribute('aria-expanded', open);
            menuBtn.setAttribute('aria-label', open ? 'Menu sluiten' : 'Menu openen');
        });

        document.addEventListener('click', function (e) {
            if (!nav.contains(e.target) && !menuBtn.contains(e.target)) {
                nav.classList.remove('open');
                menuBtn.setAttribute('aria-expanded', 'false');
                menuBtn.setAttribute('aria-label', 'Menu openen');
            }
        });
    }

    // =========================
    // ACCESSIBILITY BUTTONS
    // =========================
    const darkButtons = [
        document.getElementById('btn-dark'),
        document.getElementById('btn-dark-m')
    ];

    const fontButtons = [
        document.getElementById('btn-font'),
        document.getElementById('btn-font-m')
    ];

    const contrastButtons = [
        document.getElementById('btn-contrast'),
        document.getElementById('btn-contrast-m')
    ];

    // =========================
    // OPSLAGEN / LADEN
    // =========================
    if (localStorage.getItem('dark') === 'true') {
        document.documentElement.classList.add('dark');
    }

    if (localStorage.getItem('groot') === 'true') {
        document.documentElement.classList.add('groot');
    }

    if (localStorage.getItem('contrast') === 'true') {
        document.documentElement.classList.add('contrast');
    }

    // =========================
    // EVENTS
    // =========================
    darkButtons.forEach(btn => {
        if (btn) {
            btn.addEventListener('click', toggleDark);
        }
    });

    fontButtons.forEach(btn => {
        if (btn) {
            btn.addEventListener('click', toggleFont);
        }
    });

    contrastButtons.forEach(btn => {
        if (btn) {
            btn.addEventListener('click', toggleContrast);
        }
    });

    updateKnoppen();
});

// =========================
// FUNCTIES
// =========================
function toggleDark() {
    document.documentElement.classList.toggle('dark');
    localStorage.setItem('dark', document.documentElement.classList.contains('dark'));
    updateKnoppen();
}

function toggleFont() {
    document.documentElement.classList.toggle('groot');
    localStorage.setItem('groot', document.documentElement.classList.contains('groot'));
    updateKnoppen();
}

function toggleContrast() {
    document.documentElement.classList.toggle('contrast');
    localStorage.setItem('contrast', document.documentElement.classList.contains('contrast'));
    updateKnoppen();
}

function updateKnoppen() {
    const darkAan = document.documentElement.classList.contains('dark');
    const fontAan = document.documentElement.classList.contains('groot');
    const contrastAan = document.documentElement.classList.contains('contrast');

    const allDarkButtons = [
        document.getElementById('btn-dark'),
        document.getElementById('btn-dark-m')
    ];

    const allFontButtons = [
        document.getElementById('btn-font'),
        document.getElementById('btn-font-m')
    ];

    const allContrastButtons = [
        document.getElementById('btn-contrast'),
        document.getElementById('btn-contrast-m')
    ];

    allDarkButtons.forEach(btn => {
        if (btn) btn.setAttribute('aria-pressed', darkAan);
    });

    allFontButtons.forEach(btn => {
        if (btn) btn.setAttribute('aria-pressed', fontAan);
    });

    allContrastButtons.forEach(btn => {
        if (btn) btn.setAttribute('aria-pressed', contrastAan);
    });
}