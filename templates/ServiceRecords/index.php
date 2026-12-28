<?php
/**
* List of service cards. 
* @var \App\View\AppView $this
 * @var \App\Model\Entity\ServiceRecord[] $serviceRecords
 */
$this->assign('title', 'Service Records');
$this->assign('page_title', 'Service Records');
$csrfToken = (string) $this->request->getAttribute('csrfToken');
?>
<div class="sk-page-header">
    <div>
        <div class="sk-eyebrow">Service Operations</div>
        <h2 class="sk-page-title">Service Cards &amp; Invoices</h2>
        <p class="sk-page-subtitle">Track workshop visits, itemised replacement parts, warranty status, and PDF invoices.</p>
    </div>
    <?php if (!$authUser->isOwner()): ?>
        <a href="<?= $this->Url->build(['action' => 'add']) ?>" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>New Service Card
        </a>
    <?php endif; ?>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="get" action="<?= $this->Url->build(['action' => 'index']) ?>" class="row g-3 align-items-end">
        <?php foreach (['per_page', 'sort', 'direction'] as $key): ?>
            <?php if (is_string($this->getRequest()->getQuery($key))): ?>
                <input type="hidden" name="<?= $key ?>" value="<?= h($this->getRequest()->getQuery($key)) ?>">
            <?php endif; ?>
        <?php endforeach; ?>
            <div class="col-md-3">
                <label class="form-label">Search</label>
                <input type="text" name="q" class="form-control" value="<?= h($search) ?>" placeholder="Invoice, plate, technician...">
            </div>
            <?php if (!$authUser->isWorkshop()): // staff only see their own workshop ?>
            <div class="col-md-3">
                <label class="form-label">Workshop</label>
                <select name="workshop_id" class="form-select">
                    <option value="">All Workshops</option>
                    <?php foreach ($workshops as $w): ?>
                        <option value="<?= (int) $w->id ?>" <?= (string) $workshopId === (string) $w->id ? 'selected' : '' ?>><?= h($w->name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php endif; ?>
            <div class="col-md-2">
                <label class="form-label">Service Type</label>
                <select name="service_type_id" class="form-select">
                    <option value="">All Types</option>
                    <?php foreach ($serviceTypes as $st): ?>
                        <option value="<?= (int) $st->id ?>" <?= (string) $serviceTypeId === (string) $st->id ? 'selected' : '' ?>><?= h($st->name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Payment</label>
                <select name="payment_method" class="form-select">
                    <option value="">All</option>
                    <option value="cash" <?= $paymentMethod === 'cash' ? 'selected' : '' ?>>Cash</option>
                    <option value="card" <?= $paymentMethod === 'card' ? 'selected' : '' ?>>Card</option>
                    <option value="ewallet" <?= $paymentMethod === 'ewallet' ? 'selected' : '' ?>>e-Wallet</option>
                </select>
            </div>
            <div class="col-md-12 col-xxl-2 d-flex gap-2">
                <button type="submit" class="btn btn-dark"><i class="bi bi-funnel me-1"></i>Filter</button>
                <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn sk-btn-tonal">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('invoice_no', 'Invoice') ?> &amp; <?= $this->Paginator->sort('service_date', 'Date', ['direction' => 'desc']) ?></th>
                    <th><?= $this->Paginator->sort('Vehicles.plate', 'Vehicle') ?> &amp; <?= $this->Paginator->sort('Owners.name', 'Owner') ?></th>
                    <th><?= $this->Paginator->sort('Workshops.name', 'Workshop') ?> &amp; <?= $this->Paginator->sort('ServiceTypes.name', 'Service') ?></th>
                    <th class="text-center"><?= $this->Paginator->sort('part_count', 'Parts', ['direction' => 'desc']) ?></th>
                    <th class="text-end"><?= $this->Paginator->sort('total_cost', 'Total (RM)', ['direction' => 'desc']) ?></th>
                    <th><?= $this->Paginator->sort('payment_method', 'Payment') ?> / <?= $this->Paginator->sort('under_warranty', 'Warranty', ['direction' => 'desc']) ?></th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($serviceRecords->count() === 0): ?>
                <tr>
                    <td colspan="7">
                        <div class="sk-empty-state">
                            <div class="sk-empty-icon"><i class="bi bi-clipboard2-check"></i></div>
                            <div class="fw-medium">No service records found</div>
                            <div class="small text-muted mt-1">Adjust your filters or create a new service card.</div>
                        </div>
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($serviceRecords as $sr): ?>
                    <tr>
                        <td>
                            <a href="<?= $this->Url->build(['action' => 'view', $sr->id]) ?>" class="text-decoration-none">
                                <code class="fw-semibold"><?= h($sr->invoice_no ?? '#' . $sr->id) ?></code>
                            </a>
                            <div class="small text-muted mt-1 tabular-nums"><?= h($sr->service_date->format('d M Y')) ?></div>
                        </td>
                        <td>
                            <span class="plate-badge"><?= h($sr->vehicle->plate) ?></span>
                            <div class="small fw-medium mt-1"><?= h($sr->vehicle->vehicle_model->full_name) ?></div>
                            <div class="small text-muted"><?= h($sr->vehicle->owner->name) ?></div>
                        </td>
                        <td class="small">
                            <div class="fw-semibold"><?= h($sr->service_type?->name ?? 'General Service') ?></div>
                            <div class="text-muted"><?= h($sr->workshop?->name ?? '—') ?> &bull; <span class="tabular-nums"><?= number_format((int) $sr->mileage) ?> km</span></div>
                        </td>
                        <td class="text-center"><span class="badge text-bg-light border tabular-nums"><?= (int) ($partCounts[$sr->id] ?? 0) ?></span></td>
                        <td class="text-end fw-semibold text-nowrap tabular-nums">RM <?= number_format((float) $sr->total_cost, 2) ?></td>
                        <td class="small">
                            <?php if ($sr->payment_method): ?><span class="badge text-bg-secondary"><?= h(strtoupper($sr->payment_method)) ?></span><?php endif; ?>
                            <?php if ($sr->under_warranty): ?><span class="badge text-bg-success">Warranty</span><?php endif; ?>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="<?= $this->Url->build(['action' => 'view', $sr->id]) ?>" class="sk-icon-btn" title="View"><i class="bi bi-eye"></i></a>
                            <a href="<?= $this->Url->build(['action' => 'exportPdf', $sr->id]) ?>" target="_blank" class="sk-icon-btn sk-icon-danger" title="PDF Invoice"><i class="bi bi-file-earmark-pdf"></i></a>
                            <?php if (!$authUser->isOwner()): ?>
                                <a href="<?= $this->Url->build(['action' => 'edit', $sr->id]) ?>" class="sk-icon-btn sk-icon-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form method="post" action="<?= $this->Url->build(['action' => 'delete', $sr->id]) ?>" class="d-inline"
                                      data-confirm="Delete service record <?= h($sr->invoice_no ?? '#' . $sr->id) ?>?">
                                    <input type="hidden" name="_csrfToken" value="<?= h($csrfToken) ?>">
                                    <button type="submit" class="sk-icon-btn sk-icon-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?= $this->element('pagination') ?>
</div>
