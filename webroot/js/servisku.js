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

    // Sort short tables that have no page numbers (Dashboard, vehicle details).
    // List pages are sorted by the database instead, because they have more than one page.
    const sortValue = (row, column) => {
        const cell = row.cells[column];
        // data-sort holds the real value when the text cannot be sorted, for example a date.
        return (cell?.dataset.sort ?? cell?.textContent ?? '').trim().replaceAll(',', '');
    };

    document.querySelectorAll('.sk-sort').forEach((button) => {
        button.addEventListener('click', () => {
            const table = button.closest('table');
            const column = button.closest('th').cellIndex;
            const direction = button.classList.contains('asc') ? 'desc' : 'asc';

            table.querySelectorAll('.sk-sort').forEach((other) => other.classList.remove('asc', 'desc'));
            button.classList.add(direction);

            // numeric: true puts 900 before 1200.
            const rows = [...table.tBodies[0].rows].sort((a, b) => (
                sortValue(a, column).localeCompare(sortValue(b, column), undefined, { numeric: true })
            ));
            if (direction === 'desc') rows.reverse();
            table.tBodies[0].append(...rows);
        });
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

    const packageRows = document.getElementById('package-rows');
    if (packageRows) {
        let next = packageRows.querySelectorAll('[data-package-row]').length;
        document.getElementById('add-default').addEventListener('click', () => {
            const row = document.getElementById('package-template').content.cloneNode(true);
            row.querySelectorAll('[name]').forEach(field => {
                field.name = field.name.replace(/\[\d+\]/, '[' + next + ']');
            });
            next++;
            const select = row.querySelector('select');
            packageRows.append(row);
            select.focus();
        });
        packageRows.addEventListener('click', event => {
            event.target.closest('[data-remove-default]')?.closest('[data-package-row]').remove();
        });
    }

    const choice = document.getElementById('package-choice');
    if (choice && partsBody && partTemplate && addPartBtn) {
        choice.addEventListener('change', () => {
            const defaults = JSON.parse(choice.selectedOptions[0]?.dataset.defaults || '[]');
            if (partsBody.querySelector('.part-row') &&
                !window.confirm('Replace the current parts with this package selection (' + defaults.length + ' parts)? Cancel keeps your current parts.')) return;
            partsBody.replaceChildren();
            for (const [partId, quantity] of defaults) {
                addPartBtn.click();
                const row = partsBody.lastElementChild;
                const select = row.querySelector('.part-select');
                select.value = String(partId);
                row.querySelector('.part-qty').value = quantity;
                select.dispatchEvent(new Event('change'));
            }
            recalcTotals();
        });
    }

    let partIdx = 0;
    partsBody?.querySelectorAll('.part-select').forEach(field => {
        const index = field.name.match(/^parts\[(\d+)\]/);
        if (index) partIdx = Math.max(partIdx, Number(index[1]) + 1);
    });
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
