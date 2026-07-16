/**
 * Système de notifications Toast - Clinique Santé
 * Utilisation : showToast('success' | 'danger' | 'warning' | 'info', 'Message ici')
 */

const TOAST_ICONS = {
    success: 'fa-circle-check',
    danger: 'fa-circle-exclamation',
    warning: 'fa-triangle-exclamation',
    info: 'fa-circle-info',
};

const TOAST_TITLES = {
    success: 'Succès',
    danger: 'Erreur',
    warning: 'Attention',
    info: 'Information',
};

function ensureToastContainer() {
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        document.body.appendChild(container);
    }
    return container;
}

function showToast(type, message, title) {
    const validTypes = ['success', 'danger', 'warning', 'info'];
    if (!validTypes.includes(type)) type = 'info';

    const container = ensureToastContainer();
    const toast = document.createElement('div');
    toast.className = 'toast toast-' + type;
    toast.innerHTML = `
        <div class="toast-icon"><i class="fa-solid ${TOAST_ICONS[type]}"></i></div>
        <div class="toast-body">
            <div class="toast-title">${title || TOAST_TITLES[type]}</div>
            <div class="toast-message"></div>
        </div>
        <button class="toast-close" type="button" aria-label="Fermer">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <div class="toast-progress"></div>
    `;
    // Insertion du message en texte pour éviter toute injection HTML
    toast.querySelector('.toast-message').textContent = message;

    container.appendChild(toast);

    const removeToast = () => {
        toast.classList.add('toast-hide');
        setTimeout(() => toast.remove(), 300);
    };

    toast.querySelector('.toast-close').addEventListener('click', removeToast);
    const autoTimer = setTimeout(removeToast, 4500);

    // Pause la disparition automatique au survol
    toast.addEventListener('mouseenter', () => clearTimeout(autoTimer));
}

// Affiche automatiquement le message flash envoyé par le serveur PHP (s'il existe)
document.addEventListener('DOMContentLoaded', function () {
    if (typeof window.serverFlash !== 'undefined' && window.serverFlash) {
        showToast(window.serverFlash.type, window.serverFlash.message);
    }
});
