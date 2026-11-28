document.addEventListener('DOMContentLoaded', () => {
    const nav = document.getElementById('nav');
    const toggle = document.getElementById('nav-toggle');
    const menu = document.getElementById('nav-mobile');
    const links = document.querySelectorAll('[data-section]');

    window.addEventListener('scroll', () => {
        nav?.classList.toggle('scrolled', window.scrollY > 40);
    });

    toggle?.addEventListener('click', () => {
        menu?.classList.toggle('hidden');
        toggle.classList.toggle('open');
    });

    links.forEach((link) => {
        link.addEventListener('click', () => menu?.classList.add('hidden'));
    });

    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-link[data-section]');

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    navLinks.forEach((link) => {
                        link.classList.toggle('active', link.dataset.section === entry.target.id);
                    });
                }
            });
        },
        { rootMargin: '-40% 0px -55% 0px' }
    );

    sections.forEach((section) => observer.observe(section));

    document.querySelectorAll('[data-animate]').forEach((el, i) => {
        el.style.animationDelay = `${i * 0.08}s`;
    });
});
