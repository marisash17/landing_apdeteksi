document.addEventListener('DOMContentLoaded', () => {
    // Menu mobile
    const toggle = document.getElementById('menu-toggle');
    const menu = document.getElementById('mobile-menu');
    if (toggle && menu) {
        const setOpen = (open) => {
            menu.classList.toggle('hidden', !open);
            toggle.setAttribute('aria-expanded', String(open));
            toggle.querySelector('span').textContent = open ? 'close' : 'menu';
        };
        toggle.addEventListener('click', () => setOpen(menu.classList.contains('hidden')));
        menu.querySelectorAll('a').forEach(a => a.addEventListener('click', () => setOpen(false)));
    }

    // Animasi muncul saat scroll
    const items = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) { e.target.classList.add('is-visible'); io.unobserve(e.target); }
            });
        }, { threshold: 0.12 });
        items.forEach(el => io.observe(el));
    } else {
        items.forEach(el => el.classList.add('is-visible'));
    }

    // Penanda menu aktif saat scroll (scrollspy)
    const navLinks = document.querySelectorAll('[data-nav]');
    const sections = [...navLinks]
        .map(a => document.querySelector(a.getAttribute('href')))
        .filter(Boolean);
    const setActive = (id) => {
        navLinks.forEach(a => {
            const on = a.getAttribute('href') === `#${id}`;
            a.classList.toggle('is-active', on);
            if (on) a.setAttribute('aria-current', 'true'); else a.removeAttribute('aria-current');
        });
    };
    if (sections.length && 'IntersectionObserver' in window) {
        const spy = new IntersectionObserver((entries) => {
            entries.forEach(e => { if (e.isIntersecting) setActive(e.target.id); });
        }, { rootMargin: '-35% 0px -60% 0px' });
        sections.forEach(sec => spy.observe(sec));

        // Di paling atas halaman (hero) tidak ada menu yang aktif
        window.addEventListener('scroll', () => {
            if (window.scrollY < 200) setActive('');
        }, { passive: true });
    }

    // Status tombol unduh
    const btn = document.getElementById('btn-download-apk');
    const status = document.getElementById('download-status');
    if (btn && status) {
        btn.addEventListener('click', () => {
            status.textContent = `Mengunduh ${btn.dataset.filename} (${btn.dataset.size})...`;
        });
    }
});
