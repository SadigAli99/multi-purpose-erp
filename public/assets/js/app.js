/**
 * App.js - Admin Panel Main JavaScript
 * Əsas initialization və utility funksiyalar
 */

document.addEventListener('DOMContentLoaded', function () {

    // Lucide Icons init
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    // Initialize all components
    initSidebar();
    initDropdowns();
    initModals();
    initCharts();
    initForms();
    initFileUploads();

});

/**
 * Utility: Outside click handler
 */
function onClickOutside(element, callback) {
    document.addEventListener('click', function (e) {
        if (!element.contains(e.target)) {
            callback();
        }
    });
}

/**
 * Utility: Toast notification
 */
function showToast(message, type = 'success') {
    let toast = document.getElementById('appToast');

    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'appToast';
        toast.className = 'toast';
        document.body.appendChild(toast);
    }

    toast.innerHTML = `
        <i data-lucide="${type === 'success' ? 'check-circle' : 'alert-circle'}"></i>
        <span>${message}</span>
    `;

    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    toast.classList.add('show');

    setTimeout(() => {
        toast.classList.remove('show');
    }, 3000);
}

// Export for global use
window.showToast = showToast;
