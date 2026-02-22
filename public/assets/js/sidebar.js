/**
 * Sidebar.js - Sidebar toggle və dropdown
 */

function initSidebar() {
    const sidebar = document.querySelector('.sidebar');
    const menuToggle = document.querySelector('.navbar-toggle');

    if (!sidebar || !menuToggle) return;

    /* =========================
       SIDEBAR TOGGLE (Desktop/Mobile)
    ========================= */
    menuToggle.addEventListener('click', function (e) {
        e.stopPropagation();

        // Desktop - collapse
        if (window.innerWidth > 768) {
            sidebar.classList.toggle('collapsed');
            return;
        }

        // Mobile - slide in/out
        sidebar.classList.toggle('open');
    });

    /* =========================
       CLICK OUTSIDE → CLOSE (Mobile)
    ========================= */
    document.addEventListener('click', function (e) {
        if (window.innerWidth <= 768 && !sidebar.contains(e.target) && !menuToggle.contains(e.target)) {
            sidebar.classList.remove('open');
        }
    });

    /* =========================
       SIDEBAR DROPDOWN TOGGLE
    ========================= */
    document.querySelectorAll('.sidebar-dropdown-toggle').forEach(toggle => {
        toggle.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();

            const parent = toggle.closest('.has-dropdown');

            // Close other dropdowns
            document.querySelectorAll('.sidebar .has-dropdown.open').forEach(item => {
                if (item !== parent) {
                    item.classList.remove('open');
                }
            });

            parent.classList.toggle('open');
        });
    });

    /* =========================
       RESIZE HANDLER
    ========================= */
    window.addEventListener('resize', function () {
        if (window.innerWidth > 768) {
            sidebar.classList.remove('open');
        }
    });
}

// Export
window.initSidebar = initSidebar;
