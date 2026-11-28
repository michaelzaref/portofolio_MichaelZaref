document.addEventListener('DOMContentLoaded', () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const nav = document.getElementById('nav');
    const toggle = document.getElementById('nav-toggle');
    const menu = document.getElementById('nav-mobile');
    const backdrop = document.getElementById('nav-backdrop');
    const progress = document.getElementById('scroll-progress');
    const mobileCta = document.getElementById('mobile-cta');
    const backToTop = document.getElementById('back-to-top');
    const contactSection = document.getElementById('contact');
    const contactForm = document.getElementById('contact-form');
    const messageField = document.getElementById('contact-message');
    const charCount = document.getElementById('char-count');
    const copyEmailBtn = document.getElementById('copy-email');
    const toast = document.getElementById('toast');

    const sectionVisibility = new Map();

    const setMenuOpen = (open) => {
        menu?.classList.toggle('hidden', !open);
        backdrop?.classList.toggle('hidden', !open);
        toggle?.classList.toggle('open', open);
        toggle?.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle?.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
        document.body.style.overflow = open ? 'hidden' : '';
    };

    window.addEventListener('scroll', () => {
        nav?.classList.toggle('scrolled', window.scrollY > 40);

        if (progress) {
            const scrollTop = window.scrollY;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            progress.style.transform = `scaleX(${docHeight > 0 ? scrollTop / docHeight : 0})`;
        }

        if (mobileCta) {
            const pastHero = window.scrollY > 400;
            const contactVisible = contactSection?.getBoundingClientRect().top < window.innerHeight * 0.5;
            const show = pastHero && !contactVisible;
            mobileCta.classList.toggle('visible', show);
            mobileCta.setAttribute('aria-hidden', show ? 'false' : 'true');
        }

        if (backToTop) {
            const showTop = window.scrollY > window.innerHeight * 1.5;
            backToTop.classList.toggle('visible', showTop);
            backToTop.setAttribute('aria-hidden', showTop ? 'false' : 'true');
        }
    }, { passive: true });

    window.dispatchEvent(new Event('scroll'));

    toggle?.addEventListener('click', () => {
        const isOpen = menu?.classList.contains('hidden');
        setMenuOpen(Boolean(isOpen));
    });

    backdrop?.addEventListener('click', () => setMenuOpen(false));

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !menu?.classList.contains('hidden')) {
            setMenuOpen(false);
            toggle?.focus();
        }
    });

    document.querySelectorAll('[data-section]').forEach((link) => {
        link.addEventListener('click', () => setMenuOpen(false));
    });

    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-link[data-section]');

    const sectionObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                sectionVisibility.set(entry.target.id, entry.intersectionRatio);
            });

            let activeId = 'home';
            let highestRatio = 0;

            sectionVisibility.forEach((ratio, id) => {
                if (ratio > highestRatio) {
                    highestRatio = ratio;
                    activeId = id;
                }
            });

            if (window.scrollY < 120) {
                activeId = 'home';
            }

            navLinks.forEach((link) => {
                link.classList.toggle('active', link.dataset.section === activeId);
            });
        },
        { threshold: [0, 0.15, 0.35, 0.55, 0.75] }
    );

    sections.forEach((section) => sectionObserver.observe(section));

    if (!prefersReducedMotion) {
        const revealObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        revealObserver.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
        );

        document.querySelectorAll('.reveal').forEach((el, index) => {
            el.style.setProperty('--reveal-delay', `${Math.min(index % 4, 3) * 60}ms`);
            revealObserver.observe(el);
        });
    } else {
        document.querySelectorAll('.reveal').forEach((el) => el.classList.add('visible'));
    }

    const animateSkillBars = (container) => {
        container.querySelectorAll('.skill-fill').forEach((bar) => bar.classList.add('animated'));
    };

    if (prefersReducedMotion) {
        document.querySelectorAll('[data-skills]').forEach(animateSkillBars);
    } else {
        const skillObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        animateSkillBars(entry.target);
                        skillObserver.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.3 }
        );

        document.querySelectorAll('[data-skills]').forEach((el) => skillObserver.observe(el));
    }

    document.querySelectorAll('[data-counter]').forEach((el) => {
        const target = el.dataset.counter;
        const suffix = target.replace(/[\d.]+/, '') || '';
        const numeric = parseFloat(target) || 0;
        const isDecimal = target.includes('.');

        if (prefersReducedMotion) {
            el.textContent = target;
            return;
        }

        let started = false;

        const counterObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting && !started) {
                        started = true;
                        const duration = 1200;
                        const start = performance.now();

                        const tick = (now) => {
                            const progressValue = Math.min((now - start) / duration, 1);
                            const eased = 1 - Math.pow(1 - progressValue, 3);
                            const current = numeric * eased;
                            el.textContent = (isDecimal ? current.toFixed(1) : Math.round(current)) + suffix;

                            if (progressValue < 1) {
                                requestAnimationFrame(tick);
                            }
                        };

                        requestAnimationFrame(tick);
                        counterObserver.unobserve(el);
                    }
                });
            },
            { threshold: 0.5 }
        );

        counterObserver.observe(el);
    });

    if (messageField && charCount) {
        const maxLength = 2000;

        const updateCount = () => {
            const length = messageField.value.length;
            charCount.textContent = `${length} / ${maxLength}`;
            charCount.classList.toggle('warning', length > maxLength * 0.9);
        };

        messageField.addEventListener('input', updateCount);
        updateCount();
    }

    contactForm?.addEventListener('submit', () => {
        const submitBtn = contactForm.querySelector('[type="submit"]');
        if (!submitBtn) {
            return;
        }

        submitBtn.setAttribute('aria-busy', 'true');
        submitBtn.disabled = true;
        submitBtn.dataset.originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = 'Sending…';
    });

    copyEmailBtn?.addEventListener('click', async () => {
        const email = copyEmailBtn.dataset.email;
        if (!email || !toast) {
            return;
        }

        try {
            await navigator.clipboard.writeText(email);
            toast.textContent = 'Email copied to clipboard';
            toast.classList.add('visible');
            window.setTimeout(() => toast.classList.remove('visible'), 2500);
        } catch {
            toast.textContent = 'Could not copy email';
            toast.classList.add('visible');
            window.setTimeout(() => toast.classList.remove('visible'), 2500);
        }
    });

    backToTop?.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
    });

    if (window.location.hash === '#contact' || document.querySelector('[role="alert"]')) {
        document.getElementById('contact-form')?.scrollIntoView({
            behavior: prefersReducedMotion ? 'auto' : 'smooth',
            block: 'center',
        });
    }

    const trackSection = (sectionId) => {
        if (typeof window.gaEvent !== 'function') return;
        window.gaEvent('section_view', { section_id: sectionId });
    };

    const trackedSections = new Set();
    const gaSectionObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting || trackedSections.has(entry.target.id)) return;
                trackedSections.add(entry.target.id);
                trackSection(entry.target.id);
            });
        },
        { threshold: 0.35 }
    );

    document.querySelectorAll('section[id]').forEach((section) => {
        if (section.id !== 'home') gaSectionObserver.observe(section);
    });

    document.addEventListener('click', (event) => {
        const link = event.target.closest('a[href]');
        if (!link || typeof window.gaEvent !== 'function') return;

        const href = link.getAttribute('href') || '';
        if (href.startsWith('#')) return;

        const isExternal = link.hostname && link.hostname !== window.location.hostname;
        const isResume = href.includes('/resume/') || /download cv/i.test(link.textContent || '');

        if (isResume) {
            window.gaEvent('file_download', {
                file_name: href.split('/').pop() || 'resume',
                link_url: href,
            });
            return;
        }

        if (isExternal) {
            window.gaEvent('click', {
                link_url: link.href,
                outbound: true,
            });
        }
    });

    copyEmailBtn?.addEventListener('click', () => {
        if (typeof window.gaEvent === 'function') {
            window.gaEvent('copy_email', { method: 'clipboard' });
        }
    });
});
