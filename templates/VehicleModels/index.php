<?php
/**
 * @var \App\View\AppView $this
 */
$this->assign('title', 'Vehicle Models');
$this->assign('page_title', 'Vehicle Models Catalogue');
$csrfToken = (string) $this->request->getAttribute('csrfToken');
?>
<div class="sk-page-header">
    <div>
        <div class="sk-eyebrow">Administration</div>
        <h2 class="sk-page-title">Vehicle Models</h2>
        <p class="sk-page-subtitle">Engine CC, fuel type, and transmission specifications stored once per model variant.</p>
    </div>
    <a href="<?= $this->Url->build(['action' => 'add']) ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Model</a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="get" action="<?= $this->Url->build(['action' => 'index']) ?>" class="row g-3 align-items-end">
        <?php foreach (['per_page', 'sort', 'direction'] as $key): ?>
            <?php if (is_string($this->getRequest()->getQuery($key))): ?>
                <input type="hidden" name="<?= $key ?>" value="<?= h($this->getRequest()->getQuery($key)) ?>">
            <?php endif; ?>
        <?php endforeach; ?>
            <div class="col-md-5"><label class="form-label">Search</label><input type="text" name="q" class="form-control" value="<?= h($search) ?>" placeholder="Make, model, or variant..."></div>
            <div class="col-md-2">
                <label class="form-label">Type</label>
                <select name="vehicle_type" class="form-select">
                    <option value="">All</option>
                    <option value="car" <?= $vehicleType === 'car' ? 'selected' : '' ?>>Car</option>
                    <option value="motorcycle" <?= $vehicleType === 'motorcycle' ? 'selected' : '' ?>>Motorcycle</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Fuel</label>
                <select name="fuel_type" class="form-select">
                    <option value="">All</option>
                    <option value="petrol" <?= $fuelType === 'petrol' ? 'selected' : '' ?>>Petrol</option>
                    <option value="hybrid" <?= $fuelType === 'hybrid' ? 'selected' : '' ?>>Hybrid</option>
                    <option value="ev" <?= $fuelType === 'ev' ? 'selected' : '' ?>>EV</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-dark flex-grow-1"><i class="bi bi-funnel me-1"></i>Filter</button>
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
                    <th><?= $this->Paginator->sort('make', 'Make & Model') ?></th>
                    <th><?= $this->Paginator->sort('variant', 'Variant') ?></th>
                    <th><?= $this->Paginator->sort('vehicle_type', 'Type') ?></th>
                    <th><?= $this->Paginator->sort('engine_cc', 'Engine CC') ?></th>
                    <th><?= $this->Paginator->sort('fuel_type', 'Fuel') ?></th>
                    <th><?= $this->Paginator->sort('transmission', 'Transmission') ?></th>
                    <th class="text-center"><?= $this->Paginator->sort('vehicle_count', 'Vehicles', ['direction' => 'desc']) ?></th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($vehicleModels->count() === 0): ?>
                <tr>
                    <td colspan="8">
                        <div class="sk-empty-state">
                            <div class="sk-empty-icon"><i class="bi bi-tags"></i></div>
                            <div class="fw-medium">No vehicle models found</div>
                        </div>
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($vehicleModels as $vm): ?>
                    <tr>
                        <td class="fw-semibold"><?= h($vm->make . ' ' . $vm->model) ?></td>
                        <td class="text-muted"><?= h($vm->variant ?: '—') ?></td>
                        <td><?= h(ucfirst($vm->vehicle_type)) ?></td>
                        <td class="tabular-nums"><?= $vm->engine_cc ? (int) $vm->engine_cc . ' cc' : '—' ?></td>
                        <td><span class="badge text-bg-light border"><?= h(strtoupper($vm->fuel_type)) ?></span></td>
                        <td class="small"><?= h(strtoupper($vm->transmission)) ?></td>
                        <td class="text-center"><span class="badge text-bg-light border tabular-nums"><?= (int) ($vehicleCounts[$vm->id] ?? 0) ?></span></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= $this->Url->build(['action' => 'edit', $vm->id]) ?>" class="sk-icon-btn sk-icon-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form method="post" action="<?= $this->Url->build(['action' => 'delete', $vm->id]) ?>" class="d-inline" data-confirm="Delete model <?= h($vm->full_name) ?>?">
                                <input type="hidden" name="_csrfToken" value="<?= h($csrfToken) ?>">
                                <button type="submit" class="sk-icon-btn sk-icon-danger" title="Delete"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?= $this->element('pagination') ?>
</div>
