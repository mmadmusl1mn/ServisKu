<?php
$this->assign('title', 'Vehicles');
$this->assign('page_title', 'Vehicles');
$listUrl = $this->Url->build(['action' => 'index']);
?>
<div class="sk-page-header">
    <div>
        <h2 class="sk-page-title">Vehicles</h2>
        <p class="sk-page-subtitle">Find a vehicle by plate number, type or fuel.</p>
    </div>
    <?= $this->Html->link('Add Vehicle', ['action' => 'add'], ['class' => 'btn btn-primary']) ?>
</div>
<div class="card mb-4">
    <form method="get" action="<?= h($listUrl) ?>" class="card-body row g-3 align-items-end">
        <?php foreach (['per_page', 'sort', 'direction'] as $key): ?>
            <?php if (is_string($this->getRequest()->getQuery($key))): ?>
                <input type="hidden" name="<?= $key ?>" value="<?= h($this->getRequest()->getQuery($key)) ?>">
            <?php endif; ?>
        <?php endforeach; ?>
        <div class="col-md-4">
            <label for="plate" class="form-label">Plate number</label>
            <input id="plate" class="form-control" type="search" name="q" value="<?= h($search) ?>">
        </div>
        <?php foreach (['vehicle_type' => ['Type', $types, $vehicleType], 'fuel_type' => ['Fuel', $fuels, $fuelType]] as $key => [$label, $options, $selected]): ?>
            <div class="col-md-2">
                <label for="<?= h($key) ?>" class="form-label"><?= h($label) ?></label>
                <select id="<?= h($key) ?>" name="<?= h($key) ?>" class="form-select">
                    <option value="">All</option>
                    <?php foreach ($options as $value => $text): ?>
                        <option value="<?= h($value) ?>" <?= $value === $selected ? 'selected' : '' ?>><?= h($text) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endforeach; ?>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Search</button>
            <a href="<?= h($listUrl) ?>" class="btn sk-btn-tonal">Reset</a>
        </div>
        <div class="col-12">
            <label class="form-check">
                <input class="form-check-input" type="checkbox" name="expiring" value="1" <?= $expiring ? 'checked' : '' ?>>
                <span class="form-check-label">Expiring soon (includes overdue road tax or insurance)</span>
            </label>
        </div>
    </form>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th><?= $this->Paginator->sort('plate', 'Plate') ?></th><th><?= $this->Paginator->sort('VehicleModels.make', 'Vehicle model') ?></th><th><?= $this->Paginator->sort('Owners.name', 'Owner') ?></th><th><?= $this->Paginator->sort('year', 'Year') ?></th><th><?= $this->Paginator->sort('current_mileage', 'Mileage (km)') ?></th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($vehicles as $vehicle): ?>
                <tr>
                    <th scope="row">
                        <?= h($vehicle->plate) ?>
                        <?php if ($vehicle->road_tax_expiry?->lessThan($expiryLimit)
                            || $vehicle->insurance_expiry?->lessThan($expiryLimit)): ?>
                            <span class="badge text-bg-warning">Expiring soon</span>
                        <?php endif; ?>
                    </th>
                    <td><?= h($vehicle->vehicle_model->full_name ?? '—') ?></td>
                    <td><?= h($vehicle->owner->name ?? '—') ?></td>
                    <td><?= h($vehicle->year ?? '—') ?></td>
                    <td><?= $vehicle->current_mileage === null ? '—' : number_format((int)$vehicle->current_mileage) ?></td>
                    <td class="text-nowrap">
                        <?= $this->Html->link('View', ['action' => 'view', $vehicle->id], ['class' => 'btn btn-sm sk-btn-tonal']) ?>
                        <?= $this->Html->link('Edit', ['action' => 'edit', $vehicle->id], ['class' => 'btn btn-sm sk-btn-tonal']) ?>
                        <?= $this->Form->postLink('Delete', ['action' => 'delete', $vehicle->id], [
                            'class' => 'btn btn-sm btn-outline-danger',
                            'confirm' => 'Delete this vehicle and its reminders? This cannot be undone.',
                        ]) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (count($vehicles) === 0): ?>
                <tr><td colspan="6" class="text-center py-4">No vehicles found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?= $this->element('pagination') ?>
</div>
