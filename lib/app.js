const menuBtn = document.getElementById('menu-btn');
const nav     = document.getElementById('nav');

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
        }
    });
}

if (localStorage.getItem('dark') === 'true')     document.documentElement.classList.add('dark');
if (localStorage.getItem('groot') === 'true')    document.documentElement.classList.add('groot');
if (localStorage.getItem('contrast') === 'true') document.documentElement.classList.add('contrast');
updateKnoppen();

function toggleDark() {
    const aan = document.documentElement.classList.toggle('dark');
    localStorage.setItem('dark', aan);
    updateKnoppen();
}

function toggleFont() {
    const aan = document.documentElement.classList.toggle('groot');
    localStorage.setItem('groot', aan);
    updateKnoppen();
}

function toggleContrast() {
    const aan = document.documentElement.classList.toggle('contrast');
    localStorage.setItem('contrast', aan);
    updateKnoppen();
}

function updateKnoppen() {
    const dark     = document.documentElement.classList.contains('dark');
    const groot    = document.documentElement.classList.contains('groot');
    const contrast = document.documentElement.classList.contains('contrast');

    ['btn-dark', 'btn-font', 'btn-contrast'].forEach((id, i) => {
        const btn = document.getElementById(id);
        const aan = [dark, groot, contrast][i];
        if (btn) btn.setAttribute('aria-pressed', aan);
    });
}