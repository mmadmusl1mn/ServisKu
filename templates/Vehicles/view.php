<?php
$this->assign('title', 'Vehicle details');
$this->assign('page_title', 'Vehicle details');
$formatDate = static fn($date) => $date ? $date->format('d M Y') : '—';
?>
<div class="sk-page-header">
    <div>
        <div class="sk-eyebrow">Vehicle details</div>
        <h2 class="sk-page-title"><?= h($vehicle->plate) ?></h2>
        <p class="sk-page-subtitle"><?= h($vehicle->vehicle_model->full_name ?? 'Model unavailable') ?></p>
    </div>
    <?= $this->Html->link('Back to vehicles', ['action' => 'index'], ['class' => 'btn sk-btn-tonal']) ?>
</div>
<div class="card mb-4">
    <dl class="card-body row g-3 mb-0">
        <?php foreach ([
            'Owner' => $vehicle->owner->name ?? '—',
            'Mileage' => number_format((int)$vehicle->current_mileage) . ' km',
            'Year' => $vehicle->year,
            'Colour' => $vehicle->colour,
            'Chassis number' => $vehicle->chassis_no,
            'Road tax expiry' => $formatDate($vehicle->road_tax_expiry),
            'Insurance expiry' => $formatDate($vehicle->insurance_expiry),
        ] as $label => $value): ?>
            <div class="col-sm-6 col-lg-3">
                <dt class="small text-muted"><?= h($label) ?></dt>
                <dd class="mb-0"><?= h($value ?? '—') ?></dd>
            </div>
        <?php endforeach; ?>
    </dl>
</div>
<section class="card mb-4">
    <h3 class="card-header h5">Service history</h3>
    <?php if (empty($vehicle->service_records)): ?>
        <p class="card-body mb-0">No services recorded for this vehicle.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th><button type="button" class="sk-sort">Date</button></th>
                        <th><button type="button" class="sk-sort">Service</button></th>
                        <th><button type="button" class="sk-sort">Workshop</button></th>
                        <th><button type="button" class="sk-sort">Mileage (km)</button></th>
                        <th><button type="button" class="sk-sort">Total (RM)</button></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($vehicle->service_records as $record): ?>
                    <tr>
                        <td data-sort="<?= h($record->service_date->format('Y-m-d')) ?>"><?= h($formatDate($record->service_date)) ?></td>
                        <td><?= h($record->service_type->name ?? '—') ?></td>
                        <td><?= h($record->workshop->name ?? '—') ?></td>
                        <td><?= number_format((int)$record->mileage) ?></td>
                        <td><?= number_format((float)$record->total_cost, 2) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<section class="card mb-4">
    <h3 class="card-header h5">Reminders</h3>
    <?php if (empty($vehicle->reminders)): ?>
        <p class="card-body mb-0">No reminders for this vehicle.</p>
    <?php else: ?>
        <ul class="list-group list-group-flush">
            <?php foreach ($vehicle->reminders as $reminder): ?>
                <?php
                $done = $reminder->status === 'done';
                $due = $reminder->reminder_type === 'date'
                    ? $formatDate($reminder->due_date)
                    : ($reminder->due_mileage === null ? '—' : number_format((int)$reminder->due_mileage) . ' km');
                ?>
                <li class="list-group-item d-flex align-items-center justify-content-between">
                    <div><?= h($reminder->title) ?><div class="small text-muted">Due: <?= h($due) ?></div></div>
                    <span class="badge <?= $done ? 'text-bg-success' : 'text-bg-warning' ?>"><?= $done ? 'Done' : 'Open' ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
