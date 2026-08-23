// ============================================================
// main.js  ─  Common JavaScript for LifeCare HMS
// Location : frontend/js/main.js
// Project  : LifeCare Hospital Management System
// ============================================================

// ----------------------------------------------------------
// MODAL HELPERS
// Used by all admin CRUD pages (doctors, patients, appointments)
// ----------------------------------------------------------

/**
 * Open a modal overlay by its HTML id.
 * @param {string} id  - The id of the .modal-overlay element
 */
function openModal(id) {
    var el = document.getElementById(id);
    if (el) el.classList.add('active');
}

/**
 * Close a modal overlay by its HTML id.
 * @param {string} id  - The id of the .modal-overlay element
 */
function closeModal(id) {
    var el = document.getElementById(id);
    if (el) el.classList.remove('active');
}

/**
 * Helper: set a <select> element to a given value.
 * @param {string} selectId - id of the <select> element
 * @param {string|number} value - the option value to select
 */
function setSelectValue(selectId, value) {
    var sel = document.getElementById(selectId);
    if (!sel) return;
    for (var i = 0; i < sel.options.length; i++) {
        if (sel.options[i].value == value) {
            sel.selectedIndex = i;
            break;
        }
    }
}

// ----------------------------------------------------------
// Close any modal when the user clicks outside it
// ----------------------------------------------------------
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.modal-overlay').forEach(function (overlay) {
        overlay.addEventListener('click', function (e) {
            if (e.target === overlay) {
                overlay.classList.remove('active');
            }
        });
    });
});

// ----------------------------------------------------------
// AUTO-HIDE ALERT MESSAGES after 5 seconds
// ----------------------------------------------------------
document.addEventListener('DOMContentLoaded', function () {
    var alerts = document.querySelectorAll('.alert');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.6s ease';
            alert.style.opacity    = '0';
            setTimeout(function () { alert.style.display = 'none'; }, 600);
        }, 5000);
    });
});
