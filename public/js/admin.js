/* ==========================================================================
   Admin Panel — Lightweight Vanilla JS (Zero jQuery)
   Handles sidebar toggle, copy tracking code, and delete modal wiring.
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
    const body = document.body;
    const toggleBtn = document.getElementById('sidebarToggle');
    const backdrop = document.getElementById('sidebarBackdrop');
    const STORAGE_KEY = 'admin_sidebar_collapsed';

    // Restore desktop sidebar state
    if (window.innerWidth >= 992 && localStorage.getItem(STORAGE_KEY) === '1') {
        body.classList.add('sidebar-collapsed');
    }

    if (toggleBtn) {
        toggleBtn.addEventListener('click', () => {
            if (window.innerWidth >= 992) {
                body.classList.toggle('sidebar-collapsed');
                localStorage.setItem(
                    STORAGE_KEY,
                    body.classList.contains('sidebar-collapsed') ? '1' : '0'
                );
            } else {
                body.classList.toggle('sidebar-mobile-open');
            }
        });
    }

    if (backdrop) {
        backdrop.addEventListener('click', () => {
            body.classList.remove('sidebar-mobile-open');
        });
    }

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 992) {
            body.classList.remove('sidebar-mobile-open');
        }
    });

    // Copy service_code to clipboard
    document.addEventListener('click', async (event) => {
        const btn = event.target.closest('[data-copy-code]');
        if (!btn) return;

        const code = btn.getAttribute('data-copy-code');
        try {
            await navigator.clipboard.writeText(code);
            const icon = btn.querySelector('i');
            if (icon) {
                const prev = icon.className;
                icon.className = 'bi bi-check-lg text-success';
                setTimeout(() => {
                    icon.className = prev;
                }, 1400);
            }
        } catch {
            // Fallback for older browsers / non-HTTPS local preview
            const temp = document.createElement('input');
            temp.value = code;
            document.body.appendChild(temp);
            temp.select();
            document.execCommand('copy');
            document.body.removeChild(temp);
        }
    });

    // Delete confirmation modal wiring
    const deleteModal = document.getElementById('deleteConfirmModal');
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', (event) => {
            const trigger = event.relatedTarget;
            if (!trigger) return;

            const action = trigger.getAttribute('data-action');
            const label = trigger.getAttribute('data-label') || 'data ini';

            const form = deleteModal.querySelector('#deleteConfirmForm');
            const target = deleteModal.querySelector('#deleteConfirmLabel');

            if (form && action) form.setAttribute('action', action);
            if (target) target.textContent = label;
        });
    }

    // Reusable Edit Service modal wiring
    const editModal = document.getElementById('editServiceModal');
    if (editModal) {
        editModal.addEventListener('show.bs.modal', (event) => {
            const trigger = event.relatedTarget;
            if (!trigger) return;

            const form = editModal.querySelector('#editServiceForm');
            if (form) form.setAttribute('action', trigger.getAttribute('data-action') || '');

            editModal.querySelector('#editServiceCode').textContent = trigger.getAttribute('data-code') || '';
            editModal.querySelector('#editCustomerName').value = trigger.getAttribute('data-customer-name') || '';
            editModal.querySelector('#editCustomerPhone').value = trigger.getAttribute('data-customer-phone') || '';
            editModal.querySelector('#editDeviceName').value = trigger.getAttribute('data-device-name') || '';
            editModal.querySelector('#editIssueDescription').value = trigger.getAttribute('data-issue-description') || '';
            editModal.querySelector('#editStatus').value = trigger.getAttribute('data-status') || 'pending';
            editModal.querySelector('#editEstimatedCost').value = trigger.getAttribute('data-estimated-cost') || '';
        });
    }
});
