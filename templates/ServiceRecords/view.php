<?php
/**
* Details of one service card. 
* @var \App\View\AppView $this
 * @var \App\Model\Entity\ServiceRecord $serviceRecord
 */
$this->assign('title', 'Service Card ' . ($serviceRecord->invoice_no ?? '#' . $serviceRecord->id));
$this->assign('page_title', 'Service Card & Invoice');
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-sm sk-btn-tonal">
        <i class="bi bi-arrow-left me-1"></i>Back to Service Records
    </a>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= $this->Url->build(['action' => 'exportPdf', $serviceRecord->id]) ?>" target="_blank" class="btn btn-sm btn-primary">
            <i class="bi bi-file-earmark-pdf me-1"></i>Export Invoice PDF
        </a>
        <?php if ($canManage): ?>
            <a href="<?= $this->Url->build(['action' => 'edit', $serviceRecord->id]) ?>" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-pencil me-1"></i>Edit Service Card
            </a>
        <?php endif; ?>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span><code class="fw-bold"><?= h($serviceRecord->invoice_no ?? 'NO-INVOICE') ?></code> &mdash; <?= h($serviceRecord->service_type?->name ?? 'General Service') ?></span>
                <div class="d-flex gap-2">
                    <?php if ($serviceRecord->payment_method): ?><span class="badge text-bg-dark"><?= h(strtoupper($serviceRecord->payment_method)) ?></span><?php endif; ?>
                    <?php if ($serviceRecord->under_warranty): ?><span class="badge text-bg-success">Under Warranty</span><?php endif; ?>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="sk-eyebrow">Vehicle</div>
                        <div class="mt-1">
                            <span class="plate-badge"><?= h($serviceRecord->vehicle->plate) ?></span>
                            <a href="<?= $this->Url->build(['controller' => 'Vehicles', 'action' => 'view', $serviceRecord->vehicle->id]) ?>" class="ms-2 fw-semibold text-decoration-none">
                                <?= h($serviceRecord->vehicle->vehicle_model->full_name) ?> (<?= (int) $serviceRecord->vehicle->year ?>)
                            </a>
                        </div>
                        <div class="small text-muted mt-1">Owner: <?= h($serviceRecord->vehicle->owner->name) ?> (<?= h($serviceRecord->vehicle->owner->phone) ?>)</div>
                    </div>
                    <div class="col-md-6">
                        <div class="sk-eyebrow">Workshop</div>
                        <div class="fw-semibold"><?= h($serviceRecord->workshop?->name ?? '—') ?></div>
                        <?php if ($serviceRecord->workshop): ?>
                            <div class="small text-muted"><?= h($serviceRecord->workshop->address) ?>, <?= h($serviceRecord->workshop->postcode) ?> <?= h($serviceRecord->workshop->city) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-4"><div class="sk-eyebrow">Service Date</div><div class="fw-medium tabular-nums"><?= h($serviceRecord->service_date->format('d M Y')) ?></div></div>
                    <div class="col-md-4"><div class="sk-eyebrow">Mileage Recorded</div><div class="fw-medium tabular-nums"><?= number_format((int) $serviceRecord->mileage) ?> km</div></div>
                    <div class="col-md-4"><div class="sk-eyebrow">Technician</div><div class="fw-medium"><?= h($serviceRecord->technician_name ?: '—') ?></div></div>
                </div>

                <?php if ($serviceRecord->notes): ?>
                    <div class="p-3 rounded-3 mb-4 small" style="background: var(--sk-bg-tertiary); border: 1px solid var(--sk-border);">
                        <strong style="color: var(--sk-text-primary);">Workshop Notes:</strong>
                        <span class="text-muted"><?= h($serviceRecord->notes) ?></span>
                    </div>
                <?php endif; ?>

                <div class="sk-eyebrow mb-2">Itemised Parts &amp; Labour</div>
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead>
                            <tr>
                                <th>Part No.</th>
                                <th>Description</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Unit Price (RM)</th>
                                <th class="text-end">Subtotal (RM)</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($serviceRecord->service_record_parts as $rp): ?>
                            <tr>
                                <td><code><?= h($rp->part->part_no) ?></code></td>
                                <td><?= h($rp->part->name) ?></td>
                                <td class="text-center tabular-nums"><?= (int) $rp->quantity ?></td>
                                <td class="text-end tabular-nums"><?= number_format((float) $rp->unit_price, 2) ?></td>
                                <td class="text-end fw-medium tabular-nums"><?= number_format((float) $rp->subtotal, 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                            <tr style="background: var(--sk-bg-tertiary);">
                                <td colspan="4" class="text-muted">Workshop Labour Charge</td>
                                <td class="text-end fw-medium tabular-nums"><?= number_format((float) $serviceRecord->labour_cost, 2) ?></td>
                            </tr>
                            <tr>
                                <td colspan="4" class="fw-bold pt-3">TOTAL INVOICED AMOUNT</td>
                                <td class="text-end fw-bold fs-5 pt-3 tabular-nums" style="color: var(--sk-accent);">RM <?= number_format((float) $serviceRecord->total_cost, 2) ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Linked Maintenance Reminders</div>
            <div class="list-group list-group-flush">
                <?php if (empty($serviceRecord->reminders)): ?>
                    <div class="sk-empty-state">
                        <div class="sk-empty-icon"><i class="bi bi-bell-slash"></i></div>
                        <div class="small text-muted">No reminder linked to this service card.</div>
                    </div>
                <?php else: ?>
                    <?php foreach ($serviceRecord->reminders as $rem): ?>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <div class="fw-semibold small"><?= h($rem->title) ?></div>
                                    <div class="small text-muted tabular-nums mt-1">
                                        Due: <?= $rem->due_date ? h($rem->due_date->format('d M Y')) : '—' ?>
                                        <?php if ($rem->due_mileage): ?> &bull; <?= number_format((int) $rem->due_mileage) ?> km<?php endif; ?>
                                    </div>
                                </div>
                                <span class="badge <?= $rem->status === 'done' ? 'text-bg-success' : ($rem->isOverdue($serviceRecord->vehicle) ? 'text-bg-danger' : 'text-bg-primary') ?>">
                                    <?= $rem->status === 'done' ? 'Done' : ($rem->isOverdue($serviceRecord->vehicle) ? 'Overdue' : 'Open') ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
