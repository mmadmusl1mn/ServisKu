document.addEventListener('DOMContentLoaded', () => {
    // Mobile Sidebar Navigation Drawer
    const sidebar = document.getElementById('appSidebar');
    const toggleBtn = document.getElementById('sidebarToggle');
    const backdrop = document.getElementById('sidebarBackdrop');

    const closeSidebar = () => {
        sidebar?.classList.remove('show');
        backdrop?.classList.remove('show');
    };

    toggleBtn?.addEventListener('click', () => {
        sidebar?.classList.toggle('show');
        backdrop?.classList.toggle('show');
    });
    backdrop?.addEventListener('click', closeSidebar);
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeSidebar();
    });

    // Apple-Style Confirmation Modal for form[data-confirm]
    const confirmModalEl = document.getElementById('skConfirmModal');
    const confirmMsgEl = document.getElementById('skConfirmModalMessage');
    const confirmOkBtn = document.getElementById('skConfirmModalOk');
    const confirmModal = confirmModalEl && window.bootstrap ? new bootstrap.Modal(confirmModalEl) : null;
    let pendingForm = null;

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (form.dataset.confirmed === 'true') {
                return;
            }
            const msg = form.getAttribute('data-confirm') || 'Are you sure you want to delete this record?';
            if (confirmModal && confirmMsgEl) {
                e.preventDefault();
                pendingForm = form;
                confirmMsgEl.textContent = msg;
                confirmModal.show();
            } else if (!window.confirm(msg)) {
                e.preventDefault();
            }
        });
    });

    confirmOkBtn?.addEventListener('click', () => {
        if (pendingForm) {
            pendingForm.dataset.confirmed = 'true';
            confirmModal?.hide();
            pendingForm.submit();
            pendingForm = null;
        }
    });

    confirmModalEl?.addEventListener('hidden.bs.modal', () => {
        pendingForm = null;
    });

    // Vehicle odometer hint on Service Record & Reminder forms
    const vehicleSelect = document.getElementById('vehicle_id');
    const mileageInput = document.getElementById('mileage');
    const mileageHint = document.getElementById('vehicle_mileage_hint');

    const syncMileageHint = () => {
        if (!vehicleSelect) return;
        const opt = vehicleSelect.options[vehicleSelect.selectedIndex];
        const km = opt?.dataset?.mileage;
        if (mileageHint) {
            mileageHint.textContent = km ? `Current odometer: ${Number(km).toLocaleString()} km` : '';
        }
        if (mileageInput && !mileageInput.value && km) {
            mileageInput.value = km;
        }
    };
    vehicleSelect?.addEventListener('change', syncMileageHint);
    syncMileageHint();

    // Dynamic Service Record Parts Table & Total Cost Calculator
    const partsBody = document.getElementById('partsRowsBody');
    const addPartBtn = document.getElementById('addPartRowBtn');
    const partTemplate = document.getElementById('partRowTemplate');
    const labourInput = document.getElementById('labour_cost');
    const partsTotalEl = document.getElementById('parts_total_display');
    const grandTotalEl = document.getElementById('grand_total_display');

    const recalcTotals = () => {
        if (!partsBody || !labourInput || !partsTotalEl || !grandTotalEl) return;
        let partsSum = 0;

        partsBody.querySelectorAll('tr.part-row').forEach((row) => {
            const qty = parseFloat(row.querySelector('.part-qty')?.value) || 0;
            const price = parseFloat(row.querySelector('.part-price')?.value) || 0;
            const sub = Math.max(0, qty) * Math.max(0, price);
            partsSum += sub;
            const subCell = row.querySelector('.part-subtotal');
            if (subCell) subCell.textContent = 'RM ' + sub.toFixed(2);
        });

        const labour = Math.max(0, parseFloat(labourInput.value) || 0);
        partsTotalEl.textContent = 'RM ' + partsSum.toFixed(2);
        grandTotalEl.textContent = 'RM ' + (labour + partsSum).toFixed(2);
    };

    const bindPartRow = (row) => {
        const select = row.querySelector('.part-select');
        const priceInput = row.querySelector('.part-price');
        const qtyInput = row.querySelector('.part-qty');
        const removeBtn = row.querySelector('.remove-part-row');

        select?.addEventListener('change', () => {
            const opt = select.options[select.selectedIndex];
            if (opt?.dataset?.price && priceInput) {
                priceInput.value = Number(opt.dataset.price).toFixed(2);
            }
            recalcTotals();
        });
        priceInput?.addEventListener('input', recalcTotals);
        qtyInput?.addEventListener('input', recalcTotals);
        removeBtn?.addEventListener('click', () => {
            row.remove();
            recalcTotals();
        });
    };

    if (partsBody) {
        partsBody.querySelectorAll('tr.part-row').forEach(bindPartRow);
        recalcTotals();
    }

    labourInput?.addEventListener('input', recalcTotals);

    let partIdx = partsBody ? partsBody.querySelectorAll('tr.part-row').length + 100 : 100;
    addPartBtn?.addEventListener('click', () => {
        if (!partTemplate || !partsBody) return;
        const html = partTemplate.innerHTML.replaceAll('__INDEX__', String(partIdx++));
        const temp = document.createElement('tbody');
        temp.innerHTML = html.trim();
        const newRow = temp.firstElementChild;
        if (newRow) {
            partsBody.appendChild(newRow);
            bindPartRow(newRow);
            recalcTotals();
        }
    });
});
