export function initAdmin() {
    initSidebarToggle();
    initAutoSlug();
    initDeleteConfirmations();
    initGalleryUploadPreview();
}

function initSidebarToggle() {
    const toggle = document.querySelector('[data-admin-sidebar-toggle]');
    const drawer = document.querySelector('[data-admin-nav-drawer]');

    if (!toggle || !drawer) {
        return;
    }

    toggle.addEventListener('click', () => {
        const isHidden = drawer.classList.toggle('hidden');
        toggle.setAttribute('aria-expanded', String(!isHidden));
    });
}

function initAutoSlug() {
    const titleInput = document.querySelector('[data-slug-source]');
    const slugInput = document.querySelector('[data-slug-target]');

    if (!titleInput || !slugInput) {
        return;
    }

    let isManual = slugInput.getAttribute('data-slug-manual') === 'true' || slugInput.value.trim() !== '';

    const slugify = (value) =>
        value
            .toLowerCase()
            .normalize('NFKD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');

    slugInput.addEventListener('input', () => {
        isManual = slugInput.value.trim() !== '';
    });

    titleInput.addEventListener('input', () => {
        if (!isManual) {
            slugInput.value = slugify(titleInput.value);
        }
    });
}

function initDeleteConfirmations() {
    document.querySelectorAll('[data-confirm-delete]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const message = form.getAttribute('data-confirm-delete') || 'Are you sure you want to delete this item?';
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });
}

function initGalleryUploadPreview() {
    const input = document.querySelector('[data-gallery-upload-input]');
    const list = document.querySelector('[data-gallery-upload-list]');

    if (!input || !list) {
        return;
    }

    input.addEventListener('change', () => {
        list.innerHTML = '';
        const files = Array.from(input.files || []);

        files.forEach((file, index) => {
            const row = document.createElement('div');
            row.className = 'grid grid-cols-1 gap-2 border border-[#333333] bg-[#111111] p-3 sm:grid-cols-2';

            const altInput = document.createElement('input');
            altInput.type = 'text';
            altInput.name = `gallery_alt_texts[${index}]`;
            altInput.placeholder = `Alt text for ${file.name}`;
            altInput.className = 'border border-[#333333] bg-[#1A1A1A] px-3 py-2 text-xs text-[#F5F5F0] placeholder-[#A3A3A3]/60 focus:border-[#C6FF4D] focus:outline-none';

            const captionInput = document.createElement('input');
            captionInput.type = 'text';
            captionInput.name = `gallery_captions[${index}]`;
            captionInput.placeholder = `Optional caption (${(file.size / 1024).toFixed(0)} KB)`;
            captionInput.className = 'border border-[#333333] bg-[#1A1A1A] px-3 py-2 text-xs text-[#F5F5F0] placeholder-[#A3A3A3]/60 focus:border-[#C6FF4D] focus:outline-none';

            row.appendChild(altInput);
            row.appendChild(captionInput);
            list.appendChild(row);
        });
    });
}
