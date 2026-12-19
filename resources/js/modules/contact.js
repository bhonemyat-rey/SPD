export function initContact() {
    initCopyEmail();
    initFormSubmitState();
}

function initCopyEmail() {
    const copyButton = document.querySelector('[data-copy-email]');
    const feedback = document.querySelector('[data-copy-feedback]');
    if (!copyButton) {
        return;
    }

    let timeoutId = null;

    copyButton.addEventListener('click', async () => {
        const email = copyButton.getAttribute('data-copy-email');
        if (!email) {
            return;
        }

        try {
            if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(email);
            } else {
                const helper = document.createElement('textarea');
                helper.value = email;
                helper.setAttribute('readonly', '');
                helper.style.position = 'absolute';
                helper.style.left = '-9999px';
                document.body.appendChild(helper);
                helper.select();
                document.execCommand('copy');
                document.body.removeChild(helper);
            }

            if (feedback) {
                feedback.textContent = 'Copied to clipboard';
                clearTimeout(timeoutId);
                timeoutId = window.setTimeout(() => {
                    feedback.textContent = '';
                }, 2500);
            }
        } catch {
            if (feedback) {
                feedback.textContent = 'Select and copy the email above';
            }
        }
    });
}

function initFormSubmitState() {
    const form = document.querySelector('[data-contact-form]');
    if (!form) {
        return;
    }

    const submitButton = form.querySelector('[data-contact-submit]');
    const submitLabel = form.querySelector('[data-submit-label]');

    form.addEventListener('submit', () => {
        if (submitButton && submitLabel) {
            submitButton.setAttribute('aria-busy', 'true');
            submitButton.classList.add('opacity-75', 'pointer-events-none');
            submitLabel.textContent = 'Sending...';
        }
    });
}
