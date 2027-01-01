<?php
/**
* Form for a new service card. 
* @var \App\View\AppView $this
 * @var \App\Model\Entity\ServiceRecord $serviceRecord
 */
$this->assign('title', 'New Service Card');
$this->assign('page_title', 'New Service Card');
$csrfToken = (string) $this->request->getAttribute('csrfToken');
$errors = $serviceRecord->getErrors();
// Keep the rows the user typed when the form comes back with an error.
$oldParts = $this->request->getData('parts') ?? [];
?>
<div class="mb-4">
    <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-sm sk-btn-tonal">
        <i class="bi bi-arrow-left me-1"></i>Back to Service Records
    </a>
</div>

<form method="post" action="<?= $this->Url->build(['action' => 'add']) ?>" novalidate>
    <input type="hidden" name="_csrfToken" value="<?= h($csrfToken) ?>">
    <?= $this->element('form_errors', ['errors' => $errors]) ?>

    <div class="row g-4">
        <div class="col-xxl-7">
            <div class="card mb-4">
                <div class="card-header">Service Visit Details</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="vehicle_id" class="form-label">Vehicle *</label>
                            <select id="vehicle_id" name="vehicle_id" class="form-select" required>
                                <option value="">-- Select Registered Vehicle --</option>
                                <?php foreach ($vehicles as $v): ?>
                                    <option value="<?= (int) $v->id ?>" data-mileage="<?= (int) $v->current_mileage ?>"
                                        <?= (string) $this->request->getData('vehicle_id', $selectedVehicleId) === (string) $v->id ? 'selected' : '' ?>>
                                        <?= h($v->plate) ?> — <?= h($v->vehicle_model->full_name) ?> (<?= h($v->owner->name) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div id="vehicle_mileage_hint" class="form-text"></div>
                        </div>
                        <div class="col-md-4">
                            <label for="mileage" class="form-label">Mileage (km) *</label>
                            <input type="number" id="mileage" name="mileage" class="form-control" min="0" value="<?= h((string) $this->request->getData('mileage')) ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Workshop</label>
                            <select name="workshop_id" class="form-select">
                                <option value="">-- Select Workshop --</option>
                                <?php foreach ($workshops as $w): ?>
                                    <option value="<?= (int) $w->id ?>" <?= (string) $this->request->getData('workshop_id', $defaultWorkshopId) === (string) $w->id ? 'selected' : '' ?>>
                                        <?= h($w->name) ?> (<?= h($w->city) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Service Type / Package</label>
                            <select id="package-choice" name="service_type_id" class="form-select">
                                <option value="">-- Select Package --</option>
                                <?php foreach ($serviceTypes as $st): ?>
                                    <option data-defaults="<?= h(json_encode($packageParts[$st->id] ?? [])) ?>" value="<?= (int) $st->id ?>" <?= (string) $this->request->getData('service_type_id') === (string) $st->id ? 'selected' : '' ?>>
                                        <?= h($st->name) ?> (<?= h(ucfirst($st->category)) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Invoice No.</label>
                            <input type="text" name="invoice_no" class="form-control text-uppercase" value="<?= h((string) $this->request->getData('invoice_no', $suggestedInvoiceNo)) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Service Date *</label>
                            <input type="date" name="service_date" class="form-control" value="<?= h((string) $this->request->getData('service_date', date('Y-m-d'))) ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Technician Name</label>
                            <input type="text" name="technician_name" class="form-control" value="<?= h((string) $this->request->getData('technician_name', $authUser->isWorkshop() ? $authUser->name : '')) ?>" placeholder="e.g. Faizal">
                        </div>

                        <div class="col-md-4">
                            <label for="labour_cost" class="form-label">Labour Cost (RM) *</label>
                            <input type="number" step="0.01" min="0" id="labour_cost" name="labour_cost" class="form-control" value="<?= h((string) $this->request->getData('labour_cost', '90.00')) ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Payment Method</label>
                            <select name="payment_method" class="form-select">
                                <option value="">-- Unpaid / Pending --</option>
                                <option value="cash" <?= $this->request->getData('payment_method') === 'cash' ? 'selected' : '' ?>>Cash</option>
                                <option value="card" <?= $this->request->getData('payment_method') === 'card' ? 'selected' : '' ?>>Card</option>
                                <option value="ewallet" <?= $this->request->getData('payment_method') === 'ewallet' ? 'selected' : '' ?>>e-Wallet</option>
                            </select>
                        </div>
                        <div class="col-md-4 d-flex flex-column justify-content-end gap-1 pb-1">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="under_warranty" id="under_warranty" value="1" <?= $this->request->getData('under_warranty') ? 'checked' : '' ?>>
                                <label class="form-check-label small fw-medium" for="under_warranty">Under Warranty</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="auto_reminder" id="auto_reminder" value="1" checked>
                                <label class="form-check-label small fw-medium" for="auto_reminder">Auto-create next reminder</label>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Technician Notes</label>
                            <textarea name="notes" rows="2" class="form-control" placeholder="e.g. Check CVT fluid at 40k"><?= h((string) $this->request->getData('notes')) ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xxl-5">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Parts Used</span>
                    <button type="button" id="addPartRowBtn" class="btn btn-sm sk-btn-tonal">
                        <i class="bi bi-plus-lg me-1"></i>Add Part
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead>
                            <tr>
                                <th style="min-width:200px;">Part</th>
                                <th style="width:80px;">Qty</th>
                                <th style="width:120px;">Price</th>
                                <th class="text-end" style="width:110px;">Sub</th>
                                <th style="width:36px;"></th>
                            </tr>
                        </thead>
                        <tbody id="partsRowsBody">
                            <?php foreach ($oldParts as $idx => $op): ?>
                                <?php if (!empty($op['part_id'])): ?>
                                    <tr class="part-row">
                                        <td>
                                            <select name="parts[<?= (int) $idx ?>][part_id]" class="form-select form-select-sm part-select" required>
                                                <option value="">-- Part --</option>
                                                <?php foreach ($parts as $p): ?>
                                                    <option value="<?= (int) $p->id ?>" data-price="<?= h((string) $p->unit_price) ?>"
                                                        <?= (string) $op['part_id'] === (string) $p->id ? 'selected' : '' ?>>
                                                        <?= h($p->part_no) ?> — <?= h($p->name) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </td>
                                        <td><input type="number" name="parts[<?= (int) $idx ?>][quantity]" class="form-control form-control-sm part-qty" min="1" value="<?= (int) ($op['quantity'] ?? 1) ?>" required></td>
                                        <td><input type="number" step="0.01" min="0" name="parts[<?= (int) $idx ?>][unit_price]" class="form-control form-control-sm part-price" value="<?= h((string) ($op['unit_price'] ?? 0)) ?>" required></td>
                                        <td class="text-end small fw-semibold tabular-nums part-subtotal">RM 0.00</td>
                                        <td><button type="button" class="sk-icon-btn sk-icon-danger remove-part-row" title="Remove"><i class="bi bi-x-lg"></i></button></td>
                                    </tr>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-between small text-muted mb-1">
                        <span>Parts Subtotal</span>
                        <strong class="tabular-nums" style="color: var(--sk-text-primary);" id="parts_total_display">RM 0.00</strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-semibold">Invoiced Total</span>
                        <span class="h5 fw-bold mb-0 tabular-nums" style="color: var(--sk-accent);" id="grand_total_display">RM 0.00</span>
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary py-2 fw-semibold">
                    <i class="bi bi-check-lg me-1"></i>Save Service Card
                </button>
                <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn sk-btn-tonal">Cancel</a>
            </div>
        </div>
    </div>
</form>

<template id="partRowTemplate">
    <tr class="part-row">
        <td>
            <select name="parts[__INDEX__][part_id]" class="form-select form-select-sm part-select" required>
                <option value="">-- Select Part --</option>
                <?php foreach ($parts as $p): ?>
                    <option value="<?= (int) $p->id ?>" data-price="<?= h((string) $p->unit_price) ?>"><?= h($p->part_no) ?> — <?= h($p->name) ?></option>
                <?php endforeach; ?>
            </select>
        </td>
        <td><input type="number" name="parts[__INDEX__][quantity]" class="form-control form-control-sm part-qty" min="1" value="1" required></td>
        <td><input type="number" step="0.01" min="0" name="parts[__INDEX__][unit_price]" class="form-control form-control-sm part-price" value="0.00" required></td>
        <td class="text-end small fw-semibold tabular-nums part-subtotal">RM 0.00</td>
        <td><button type="button" class="sk-icon-btn sk-icon-danger remove-part-row" title="Remove"><i class="bi bi-x-lg"></i></button></td>
    </tr>
</template>
