import gsap from 'gsap';
import { getLenis, refreshScrollTriggers } from './animations';

export function initProjects() {
    initCategoryFiltering();
    initProjectLightbox();
}

function initCategoryFiltering() {
    const filterBar = document.querySelector('[data-project-filter-bar]');
    if (!filterBar) {
        return;
    }

    const buttons = Array.from(filterBar.querySelectorAll('[data-filter-button]'));
    const cards = Array.from(document.querySelectorAll('[data-project-card]'));
    const emptyState = document.querySelector('[data-projects-empty]');
    const countLabel = document.querySelector('[data-project-count-label]');
    const emptyBadge = document.querySelector('[data-empty-category-badge]');
    const emptyHeading = document.querySelector('[data-empty-heading]');
    const emptyBody = document.querySelector('[data-empty-body]');
    const resetFilterBtn = document.querySelector('[data-reset-filter]');
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const applyFilter = (selectedCategory, updateUrl = true) => {
        const normalized = selectedCategory.toLowerCase();
        let visibleCount = 0;
        const newlyVisible = [];

        cards.forEach((card) => {
            const cardCategory = (card.getAttribute('data-category') || '').toLowerCase();
            const matches = normalized === 'all' || cardCategory === normalized;
            card.classList.toggle('hidden', !matches);
            if (matches) {
                visibleCount += 1;
                newlyVisible.push(card);
            }
        });

        // Update button styles & aria-current
        buttons.forEach((button) => {
            const value = button.getAttribute('data-filter-value') || '';
            const isActive = value.toLowerCase() === normalized;
            button.setAttribute('aria-current', String(isActive));

            button.classList.toggle('border-[#C6FF4D]', isActive);
            button.classList.toggle('bg-[#C6FF4D]', isActive);
            button.classList.toggle('font-semibold', isActive);
            button.classList.toggle('text-[#111111]', isActive);

            button.classList.toggle('border-[#333333]', !isActive);
            button.classList.toggle('bg-[#1A1A1A]', !isActive);
            button.classList.toggle('text-[#A3A3A3]', !isActive);

            const countBadge = button.querySelector('span:last-child');
            if (countBadge) {
                countBadge.classList.toggle('text-[#111111]/80', isActive);
                countBadge.classList.toggle('text-[#A3A3A3]/70', !isActive);
            }
        });

        // Update live counter
        if (countLabel) {
            countLabel.textContent = `${visibleCount} ${visibleCount === 1 ? 'Published Project' : 'Published Projects'}`;
        }

        // Toggle graceful empty state
        if (emptyState) {
            const isEmpty = visibleCount === 0;
            emptyState.classList.toggle('hidden', !isEmpty);

            if (isEmpty) {
                if (emptyBadge) {
                    emptyBadge.textContent =
                        normalized === 'all' ? '00 / Archive Empty' : `00 / ${selectedCategory}`;
                }
                if (emptyHeading) {
                    emptyHeading.textContent =
                        cards.length === 0
                            ? 'Published projects will appear here.'
                            : `No published projects in "${selectedCategory}" yet.`;
                }
                if (emptyBody && cards.length > 0) {
                    emptyBody.textContent =
                        'There are currently no published entries assigned to this category. Select another category or view all published projects.';
                }
            }
        }

        if (!prefersReducedMotion && newlyVisible.length > 0) {
            gsap.fromTo(
                newlyVisible,
                { opacity: 0, y: 16 },
                {
                    opacity: 1,
                    y: 0,
                    duration: 0.4,
                    stagger: 0.06,
                    ease: 'power2.out',
                    clearProps: 'transform,opacity',
                },
            );
        }

        if (updateUrl) {
            const url = new URL(window.location.href);
            if (normalized === 'all') {
                url.searchParams.delete('category');
            } else {
                url.searchParams.set('category', selectedCategory);
            }
            window.history.replaceState({}, '', url.toString());
        }

        refreshScrollTriggers();
    };

    buttons.forEach((button) => {
        button.addEventListener('click', (event) => {
            event.preventDefault();
            const category = button.getAttribute('data-filter-value') || 'All';
            applyFilter(category, true);
        });
    });

    if (resetFilterBtn) {
        resetFilterBtn.addEventListener('click', (event) => {
            event.preventDefault();
            applyFilter('All', true);
        });
    }
}

function initProjectLightbox() {
    const modal = document.querySelector('[data-lightbox-modal]');
    const triggers = document.querySelectorAll('[data-lightbox-trigger]');
    if (!modal || triggers.length === 0) {
        return;
    }

    const imgTarget = modal.querySelector('[data-lightbox-image]');
    const captionTarget = modal.querySelector('[data-lightbox-caption-target]');
    const closeBtn = modal.querySelector('[data-lightbox-close]');
    let lastFocused = null;

    const open = (trigger) => {
        lastFocused = trigger;
        const src = trigger.getAttribute('data-lightbox-src') || '';
        const alt = trigger.getAttribute('data-lightbox-alt') || '';
        const caption = trigger.getAttribute('data-lightbox-caption') || alt;

        if (imgTarget) {
            imgTarget.setAttribute('src', src);
            imgTarget.setAttribute('alt', alt);
        }
        if (captionTarget) {
            captionTarget.textContent = caption;
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        getLenis()?.stop();
        closeBtn?.focus();
    };

    const close = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        getLenis()?.start();
        lastFocused?.focus();
    };

    triggers.forEach((trigger) => {
        trigger.addEventListener('click', () => open(trigger));
    });

    closeBtn?.addEventListener('click', close);

    modal.addEventListener('click', (event) => {
        if (event.target === modal) {
            close();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && modal.getAttribute('aria-hidden') === 'false') {
            close();
        }
    });
}
