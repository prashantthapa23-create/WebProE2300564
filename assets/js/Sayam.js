/* ==========================================
   Sayam.js
   Author: Sayam Man Shrestha (E2400010)
   Module: BIT210 - Web Programming
   Scope : Ministry Officer Dashboard,
           Provider Review & Analytics
   ========================================== */

/**
 * filterProviders(status)
 * Filters the provider review table by reading data-status
 * attributes from each row. Updates active filter button state.
 * @param {string} status - 'all' | 'PENDING' | 'APPROVED' | 'REJECTED'
 */
function filterProviders(status) {
    const rows = document.querySelectorAll('#providerTable tbody tr');

    rows.forEach(function (row) {
        const rowStatus = row.getAttribute('data-status');
        if (status === 'all' || rowStatus === status) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });

    // Update active state on filter buttons
    document.querySelectorAll('.filter-btn').forEach(function (btn) {
        btn.classList.remove('active');
    });
    const activeBtn = document.querySelector('.filter-btn[data-filter="' + status + '"]');
    if (activeBtn) activeBtn.classList.add('active');
}

/**
 * openReviewModal(providerID, name, email, contact, profile, status)
 * Populates the Bootstrap 5 modal with provider details,
 * then programmatically shows it.
 */
function openReviewModal(providerID, name, email, contact, profile, status) {
    // Populate modal fields via DOM manipulation
    const setVal = function (id, val) {
        const el = document.getElementById(id);
        if (el) el.textContent = val;
    };

    setVal('modalProviderName',    name);
    setVal('modalProviderEmail',   email);
    setVal('modalProviderContact', contact);
    setVal('modalProviderProfile', profile);

    // Set the hidden providerID for the form action
    const idField = document.getElementById('modalProviderID');
    if (idField) idField.value = providerID;

    // Show/hide approve or reject buttons based on current status
    const approveBtn = document.getElementById('approveBtn');
    const rejectBtn  = document.getElementById('rejectBtn');
    if (approveBtn) approveBtn.style.display = (status !== 'APPROVED') ? 'inline-block' : 'none';
    if (rejectBtn)  rejectBtn.style.display  = (status !== 'REJECTED') ? 'inline-block' : 'none';

    // Instantiate and show the Bootstrap modal
    const modalEl = document.getElementById('reviewModal');
    if (modalEl) {
        const modal = new bootstrap.Modal(modalEl);
        modal.show();
    }
}

/**
 * confirmAction(action)
 * Shows a browser confirmation dialog before submitting
 * the approve or reject action to prevent accidental clicks.
 * @param {string} action - 'APPROVED' | 'REJECTED'
 */
function confirmAction(action) {
    const name = document.getElementById('modalProviderName');
    const providerName = name ? name.textContent : 'this provider';
    const actionLabel  = action === 'APPROVED' ? 'APPROVE' : 'REJECT';

    const confirmed = confirm(
        'Are you sure you want to ' + actionLabel + ' the registration for "' + providerName + '"?\n\nThis action will update the provider\'s account status.'
    );

    if (confirmed) {
        // Set the action field and submit the form
        const actionField = document.getElementById('actionField');
        if (actionField) actionField.value = action;

        const form = document.getElementById('reviewForm');
        if (form) form.submit();
    }
}

/**
 * updateStatCounters()
 * Counts table rows by data-status attribute and
 * updates the dashboard stat card counters dynamically.
 */
function updateStatCounters() {
    const rows    = document.querySelectorAll('#providerTable tbody tr');
    let pending   = 0;
    let approved  = 0;
    let rejected  = 0;

    rows.forEach(function (row) {
        const s = row.getAttribute('data-status');
        if (s === 'PENDING')  pending++;
        if (s === 'APPROVED') approved++;
        if (s === 'REJECTED') rejected++;
    });

    // Update DOM counters
    const update = function (id, val) {
        const el = document.getElementById(id);
        if (el) el.textContent = val;
    };

    update('countPending',  pending);
    update('countApproved', approved);
    update('countRejected', rejected);
    update('countTotal',    rows.length);
}

/**
 * searchProviders()
 * Live search filter that hides table rows not matching
 * the search input value (name or email).
 */
function searchProviders() {
    const input   = document.getElementById('searchInput');
    if (!input) return;
    const query   = input.value.toLowerCase();
    const rows    = document.querySelectorAll('#providerTable tbody tr');

    rows.forEach(function (row) {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(query) ? '' : 'none';
    });
}

/* === DOM Ready === */
document.addEventListener('DOMContentLoaded', function () {
    updateStatCounters();

    // Attach live search
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keyup', searchProviders);
    }

    // Default filter = show all
    const defaultFilter = document.querySelector('.filter-btn[data-filter="all"]');
    if (defaultFilter) defaultFilter.classList.add('active');
});
