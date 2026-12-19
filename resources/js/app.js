import { initAdmin } from './modules/admin';
import { initAnimations } from './modules/animations';
import { initContact } from './modules/contact';
import { initNavigation } from './modules/navigation';
import { initProjects } from './modules/projects';

document.documentElement.classList.add('js-enhanced');

const boot = () => {
    try {
        initAdmin();
    } catch (error) {
        console.warn('Admin module skipped:', error);
    }

    try {
        initAnimations();
    } catch (error) {
        console.warn('Animation module skipped:', error);
    }

    try {
        initNavigation();
    } catch (error) {
        console.warn('Navigation module skipped:', error);
    }

    try {
        initProjects();
    } catch (error) {
        console.warn('Projects module skipped:', error);
    }

    try {
        initContact();
    } catch (error) {
        console.warn('Contact module skipped:', error);
    }
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
} else {
    boot();
}
