import { getLenis } from './animations';

export function initNavigation() {
    initHeaderScrollState();
    initDesktopIndicator();
    initMobileMenu();
    initSmoothScrollLinks();
}

function initHeaderScrollState() {
    const header = document.querySelector('[data-site-header]');
    if (!header) {
        return;
    }

    const update = () => {
        const scrolled = window.scrollY > 24;
        header.classList.toggle('bg-[#111111]/95', scrolled);
        header.classList.toggle('border-[#333333]', scrolled);
    };

    update();
    window.addEventListener('scroll', update, { passive: true });
}

function initDesktopIndicator() {
    const nav = document.querySelector('[data-desktop-nav]');
    const indicator = nav?.querySelector('[data-nav-indicator]');
    if (!nav || !indicator) {
        return;
    }

    const links = Array.from(nav.querySelectorAll('[data-nav-link]'));
    const activeLink = nav.querySelector('[data-nav-active="true"]');

    const moveTo = (target) => {
        if (!target) {
            indicator.style.opacity = '0';
            return;
        }
        const navRect = nav.getBoundingClientRect();
        const linkRect = target.getBoundingClientRect();
        indicator.style.width = `${linkRect.width}px`;
        indicator.style.transform = `translateX(${linkRect.left - navRect.left}px)`;
        indicator.style.opacity = '1';
    };

    if (activeLink) {
        requestAnimationFrame(() => moveTo(activeLink));
    }

    links.forEach((link) => {
        link.addEventListener('mouseenter', () => moveTo(link));
        link.addEventListener('focus', () => moveTo(link));
    });

    nav.addEventListener('mouseleave', () => moveTo(activeLink));
    window.addEventListener('resize', () => moveTo(activeLink), { passive: true });
}

function initMobileMenu() {
    const toggle = document.querySelector('[data-mobile-menu-toggle]');
    const panel = document.querySelector('[data-mobile-menu-panel]');
    if (!toggle || !panel) {
        return;
    }

    const label = toggle.querySelector('[data-mobile-toggle-label]');
    const burgerTop = toggle.querySelector('[data-burger-top]');
    const burgerBottom = toggle.querySelector('[data-burger-bottom]');
    let isOpen = false;

    const setOpen = (nextState) => {
        isOpen = nextState;
        toggle.setAttribute('aria-expanded', String(isOpen));
        panel.setAttribute('aria-hidden', String(!isOpen));

        panel.classList.toggle('opacity-100', isOpen);
        panel.classList.toggle('opacity-0', !isOpen);
        panel.classList.toggle('pointer-events-auto', isOpen);
        panel.classList.toggle('pointer-events-none', !isOpen);

        document.body.style.overflow = isOpen ? 'hidden' : '';

        if (label) {
            label.textContent = isOpen ? 'Close' : 'Menu';
        }
        if (burgerTop && burgerBottom) {
            burgerTop.classList.toggle('translate-y-[3px]', isOpen);
            burgerTop.classList.toggle('rotate-45', isOpen);
            burgerBottom.classList.toggle('-translate-y-[2.5px]', isOpen);
            burgerBottom.classList.toggle('-rotate-45', isOpen);
        }

        const lenis = getLenis();
        if (lenis) {
            isOpen ? lenis.stop() : lenis.start();
        }
    };

    toggle.addEventListener('click', () => setOpen(!isOpen));

    panel.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setOpen(false));
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && isOpen) {
            setOpen(false);
            toggle.focus();
        }
    });
}

function initSmoothScrollLinks() {
    const backToTop = document.querySelector('[data-scroll-top]');
    if (backToTop) {
        backToTop.addEventListener('click', () => {
            const lenis = getLenis();
            if (lenis) {
                lenis.scrollTo(0, { duration: 1.1 });
            } else {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        });
    }

    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener('click', (event) => {
            const targetId = anchor.getAttribute('href');
            if (!targetId || targetId === '#') {
                return;
            }
            const targetEl = document.querySelector(targetId);
            if (!targetEl) {
                return;
            }

            event.preventDefault();
            const lenis = getLenis();
            if (lenis) {
                lenis.scrollTo(targetEl, { offset: -72, duration: 1.0 });
            } else {
                targetEl.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
}
