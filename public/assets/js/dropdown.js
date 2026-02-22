/**
 * Dropdown.js - User dropdown və table action dropdowns
 */

function initDropdowns() {
    initUserDropdown();
    initTableDropdowns();
}

/* =========================
   USER DROPDOWN (Navbar)
========================= */
function initUserDropdown() {
    const userToggle = document.getElementById('userMenuToggle');
    const userDropdown = document.getElementById('userDropdown');

    if (!userToggle || !userDropdown) return;

    userToggle.addEventListener('click', function (e) {
        e.stopPropagation();
        userDropdown.classList.toggle('open');
    });

    // Close on outside click
    document.addEventListener('click', function (e) {
        if (!userDropdown.contains(e.target)) {
            userDropdown.classList.remove('open');
        }
    });
}

/* =========================
   TABLE DROPDOWNS (Actions)
========================= */
function initTableDropdowns() {
    document.querySelectorAll('.dropdown-toggle').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();

            const dropdown = btn.closest('.dropdown');
            const menu = dropdown.querySelector('.dropdown-menu');

            // Close other open dropdowns
            document.querySelectorAll('.dropdown.open').forEach(d => {
                if (d !== dropdown) {
                    closeDropdown(d);
                }
            });

            // Toggle current dropdown
            const isOpen = dropdown.classList.toggle('open');

            if (isOpen && menu) {
                positionDropdown(btn, menu);
            } else if (menu) {
                menu.style.display = 'none';
            }
        });
    });

    // Close on outside click
    document.addEventListener('click', function () {
        closeAllDropdowns();
    });

    // Close on scroll
    window.addEventListener('scroll', closeAllDropdowns, true);

    // Close on resize
    window.addEventListener('resize', closeAllDropdowns);
}

/**
 * Position dropdown menu (for table actions)
 */
function positionDropdown(btn, menu) {
    const rect = btn.getBoundingClientRect();

    menu.style.display = 'block';
    menu.style.position = 'fixed';
    menu.style.top = (rect.bottom + 6) + 'px';
    menu.style.left = 'auto';
    menu.style.right = (window.innerWidth - rect.right) + 'px';

    // Check if menu goes below viewport
    const menuRect = menu.getBoundingClientRect();
    if (menuRect.bottom > window.innerHeight) {
        menu.style.top = (rect.top - menuRect.height - 6) + 'px';
    }
}

/**
 * Close single dropdown
 */
function closeDropdown(dropdown) {
    dropdown.classList.remove('open');
    const menu = dropdown.querySelector('.dropdown-menu');
    if (menu) {
        menu.style.display = 'none';
    }
}

/**
 * Close all dropdowns
 */
function closeAllDropdowns() {
    document.querySelectorAll('.dropdown.open').forEach(closeDropdown);
}

// Export
window.initDropdowns = initDropdowns;
window.closeAllDropdowns = closeAllDropdowns;
