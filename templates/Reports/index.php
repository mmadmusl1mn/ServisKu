<?php
/**
 * @var \App\View\AppView $this
 * @var array<string, string> $filters
 * @var array<\App\Model\Entity\ServiceRecord> $records
 * @var array<string, float|int> $summary
 * @var array<int, string> $workshops
 */
$this->assign('title', 'Reports');
$this->assign('page_title', 'Reports');
?>
<div class="sk-page-header">
    <div>
        <h2 class="sk-page-title">Service Report</h2>
        <p class="sk-page-subtitle">See service cards and their cost for a period.</p>
    </div>
    <a href="<?= $this->Url->build(['action' => 'exportPdf', '?' => $filters]) ?>" target="_blank" class="btn btn-primary"><i class="bi bi-file-earmark-pdf me-1"></i>Export PDF</a>
</div>

<div class="card mb-4">
    <form method="get" action="<?= $this->Url->build(['action' => 'index']) ?>" class="card-body row g-3 align-items-end">
        <?php foreach (['per_page', 'sort', 'direction'] as $key): ?>
            <?php if (is_string($this->getRequest()->getQuery($key))): ?>
                <input type="hidden" name="<?= $key ?>" value="<?= h($this->getRequest()->getQuery($key)) ?>">
            <?php endif; ?>
        <?php endforeach; ?>
        <div class="col-md-3">
            <label for="date_from" class="form-label">Date from</label>
            <input id="date_from" type="date" name="date_from" class="form-control" value="<?= h($filters['date_from']) ?>">
        </div>
        <div class="col-md-3">
            <label for="date_to" class="form-label">Date to</label>
            <input id="date_to" type="date" name="date_to" class="form-control" value="<?= h($filters['date_to']) ?>">
        </div>
        <?php if (!$authUser->isWorkshop()): // Staff only see their own workshop. ?>
            <div class="col-md-3">
                <label for="workshop_id" class="form-label">Workshop</label>
                <select id="workshop_id" name="workshop_id" class="form-select">
                    <option value="">All workshops</option>
                    <?php foreach ($workshops as $id => $name): ?>
                        <option value="<?= (int)$id ?>" <?= $filters['workshop_id'] === (string)$id ? 'selected' : '' ?>><?= h($name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Search</button>
            <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn sk-btn-tonal">Reset</a>
        </div>
    </form>
</div>

<div class="row g-3 mb-4">
    <?php foreach (['Service cards' => $summary['count'], 'Labour (RM)' => $summary['labour'], 'Parts (RM)' => $summary['parts'], 'Total (RM)' => $summary['total']] as $label => $value): ?>
        <div class="col-sm-6 col-lg-3">
            <div class="card kpi-card h-100">
                <div class="card-body">
                    <div class="kpi-label"><?= h($label) ?></div>
                    <div class="kpi-value mt-2"><?= is_int($value) ? $value : number_format($value, 2) ?></div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <?php foreach (['date' => 'Date', 'invoice' => 'Invoice', 'vehicle' => 'Vehicle', 'workshop' => 'Workshop', 'service' => 'Service', 'total' => 'Total (RM)'] as $column => $label): ?>
                        <?php
                        // Click a title to sort by it. Click it again to turn the order around.
                        $isSorted = $filters['sort'] === $column;
                        $next = $isSorted && $filters['direction'] === 'asc' ? 'desc' : 'asc';
                        $url = $this->Url->build(['action' => 'index', '?' => ['sort' => $column, 'direction' => $next, 'per_page' => $this->getRequest()->getQuery('per_page', '10')] + $filters]);
                        ?>
                        <th class="<?= $column === 'total' ? 'text-end' : '' ?>"><a href="<?= $url ?>" class="<?= $isSorted ? h($filters['direction']) : '' ?>"><?= h($label) ?></a></th>
                    <?php endforeach; ?>
                    <th scope="col" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($records as $record): ?>
                <tr>
                    <td><?= h($record->service_date->format('d M Y')) ?></td>
                    <td><?= h($record->invoice_no ?? '—') ?></td>
                    <td><?= h($record->vehicle->plate ?? '—') ?></td>
                    <td><?= h($record->workshop->name ?? '—') ?></td>
                    <td><?= h($record->service_type->name ?? '—') ?></td>
                    <td class="text-end"><?= number_format((float)$record->total_cost, 2) ?></td>
                    <td class="text-end">
                        <?= $this->Html->link(
                            'View Details',
                            ['controller' => 'ServiceRecords', 'action' => 'view', $record->id],
                            [
                                'class' => 'btn btn-sm btn-outline-primary text-nowrap',
                                'aria-label' => 'View details for service record ' . $record->id,
                            ],
                        ) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if ($records === []): ?>
                <tr><td colspan="7" class="text-center py-4">No service cards found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?= $this->element('pagination', compact('page', 'pages', 'size') + ['count' => $summary['count']]) ?>
</div>
