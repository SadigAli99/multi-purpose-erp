/**
 * Ultra simple modal open/close
 */

function initModals() {
    // OPEN
    document.querySelectorAll('[data-modal-open]').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();

            const modalId = btn.getAttribute('data-modal-open');
            const modal = document.getElementById(modalId);
            if (!modal) return;

            openModal(modal);

            // Gələcək üçün: modal açıldı event-i
            // (edit/view zamanı fetch edib doldurmaq üçün burdan istifadə edəcəksən)
            window.dispatchEvent(new CustomEvent('modal:opened', {
                detail: { modal, trigger: btn, mode: btn.getAttribute('data-mode') || null }
            }));
        });
    });

    // CLOSE (button)
    document.querySelectorAll('[data-modal-close]').forEach(btn => {
        btn.addEventListener('click', function () {
            const modal = btn.closest('.modal');
            if (modal) closeModal(modal);
        });
    });

    // CLOSE (overlay click)
    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeModal(modal);
        });
    });

    // CLOSE (ESC)
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            const opened = document.querySelector('.modal.show');
            if (opened) closeModal(opened);
        }
    });
}

function openModal(modal) {
    modal.classList.add('show');
    document.body.classList.add('modal-open');
}

function closeModal(modal) {
    modal.classList.remove('show');
    document.body.classList.remove('modal-open');
}

// Export (əgər başqa fayllar çağırırsa)
window.initModals = initModals;
window.openModal = openModal;
window.closeModal = closeModal;
