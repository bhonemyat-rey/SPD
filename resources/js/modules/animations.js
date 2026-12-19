import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';

gsap.registerPlugin(ScrollTrigger);

let lenisInstance = null;

export function getLenis() {
    return lenisInstance;
}

export function initAnimations() {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const isFinePointer = window.matchMedia('(pointer: fine)').matches;
    const isDesktop = window.matchMedia('(min-width: 1024px)').matches;

    if (prefersReducedMotion) {
        return;
    }

    // 1. Lenis smooth scroll on desktop/pointer devices (keeps native touch momentum on mobile)
    if (isFinePointer) {
        lenisInstance = new Lenis({
            duration: 1.05,
            easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
            smoothWheel: true,
            touchMultiplier: 1.2,
        });

        lenisInstance.on('scroll', ScrollTrigger.update);

        gsap.ticker.add((time) => {
            lenisInstance?.raf(time * 1000);
        });
        gsap.ticker.lagSmoothing(0);
    }

    // 2. Subtle page entrance
    const main = document.querySelector('[data-page-transition]');
    if (main) {
        gsap.from(main, {
            opacity: 0,
            duration: 0.45,
            ease: 'power2.out',
            clearProps: 'opacity',
        });
    }

    // 3. Hero line reveal & metadata stagger
    const heroLines = document.querySelectorAll('[data-hero-line]');
    const heroFades = document.querySelectorAll('[data-hero-fade]');

    if (heroLines.length > 0 || heroFades.length > 0) {
        const heroTl = gsap.timeline({ defaults: { ease: 'power3.out' } });

        if (heroLines.length > 0) {
            heroTl.from(heroLines, {
                yPercent: 105,
                opacity: 0,
                duration: 0.85,
                stagger: 0.1,
                clearProps: 'transform,opacity',
            });
        }

        if (heroFades.length > 0) {
            heroTl.from(
                heroFades,
                {
                    y: 16,
                    opacity: 0,
                    duration: 0.65,
                    stagger: 0.08,
                    clearProps: 'transform,opacity',
                },
                heroLines.length > 0 ? '-=0.45' : 0,
            );
        }
    }

    // 4. Scroll-triggered section & card reveals
    const revealItems = document.querySelectorAll('[data-reveal]');
    revealItems.forEach((element) => {
        gsap.from(element, {
            y: isDesktop ? 28 : 16,
            opacity: 0,
            duration: isDesktop ? 0.75 : 0.55,
            ease: 'power3.out',
            clearProps: 'transform,opacity',
            scrollTrigger: {
                trigger: element,
                start: 'top 90%',
                once: true,
            },
        });
    });

    // 5. Subtle parallax scrub on real project images (desktop only)
    if (isDesktop && isFinePointer) {
        const parallaxImages = document.querySelectorAll('[data-parallax-image]');
        parallaxImages.forEach((img) => {
            gsap.fromTo(
                img,
                { yPercent: -5, scale: 1.08 },
                {
                    yPercent: 5,
                    scale: 1.08,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: img.closest('.project-media-frame') || img,
                        start: 'top bottom',
                        end: 'bottom top',
                        scrub: 0.6,
                    },
                },
            );
        });
    }

    // 6. Footer reveal
    const footer = document.querySelector('[data-footer-reveal]');
    if (footer) {
        gsap.from(footer, {
            y: 24,
            opacity: 0.4,
            duration: 0.7,
            ease: 'power2.out',
            clearProps: 'transform,opacity',
            scrollTrigger: {
                trigger: footer,
                start: 'top 95%',
                once: true,
            },
        });
    }

    // 7. Magnetic buttons & subtle custom cursor (desktop fine-pointer only)
    if (isFinePointer && isDesktop) {
        initMagneticButtons();
        initCustomCursor();
    }
}

function initMagneticButtons() {
    const magneticItems = document.querySelectorAll('[data-magnetic]');
    magneticItems.forEach((el) => {
        const xTo = gsap.quickTo(el, 'x', { duration: 0.35, ease: 'power3.out' });
        const yTo = gsap.quickTo(el, 'y', { duration: 0.35, ease: 'power3.out' });

        el.addEventListener('mousemove', (event) => {
            const rect = el.getBoundingClientRect();
            const relX = event.clientX - rect.left - rect.width / 2;
            const relY = event.clientY - rect.top - rect.height / 2;
            xTo(relX * 0.22);
            yTo(relY * 0.22);
        });

        el.addEventListener('mouseleave', () => {
            xTo(0);
            yTo(0);
        });
    });
}

function initCustomCursor() {
    const cursor = document.getElementById('custom-cursor');
    if (!cursor) {
        return;
    }

    const xTo = gsap.quickTo(cursor, 'x', { duration: 0.22, ease: 'power3.out' });
    const yTo = gsap.quickTo(cursor, 'y', { duration: 0.22, ease: 'power3.out' });

    window.addEventListener('mousemove', (event) => {
        cursor.classList.add('is-visible');
        xTo(event.clientX - cursor.offsetWidth / 2);
        yTo(event.clientY - cursor.offsetHeight / 2);
    });

    document.addEventListener('mouseleave', () => {
        cursor.classList.remove('is-visible');
    });

    document.addEventListener('mouseover', (event) => {
        const interactive = event.target.closest('[data-cursor-interactive], a, button');
        cursor.classList.toggle('is-active', Boolean(interactive));
    });
}

export function refreshScrollTriggers() {
    ScrollTrigger.refresh();
}
