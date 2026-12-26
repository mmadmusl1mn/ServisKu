<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\VehicleModel $vehicleModel
 */
$this->assign('title', 'Edit Vehicle Model');
$this->assign('page_title', 'Edit Vehicle Model');
$csrfToken = (string) $this->request->getAttribute('csrfToken');
$errors = $vehicleModel->getErrors();
?>
<div class="mb-4"><a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-sm sk-btn-tonal"><i class="bi bi-arrow-left me-1"></i>Back to Models</a></div>

<div class="card" style="max-width: 720px;">
    <div class="card-header">Update Model: <?= h($vehicleModel->full_name) ?></div>
    <div class="card-body">
        <?php if (!empty($errors)): ?>
            <div class="sk-flash sk-flash-danger small mb-4" role="alert">
                <span class="sk-flash-icon"><i class="bi bi-exclamation-lg"></i></span>
                <ul class="mb-0 ps-3 flex-grow-1"><?php foreach ($errors as $fe) { foreach ($fe as $m) { echo '<li>' . h($m) . '</li>'; } } ?></ul>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= $this->Url->build(['action' => 'edit', $vehicleModel->id]) ?>">
            <input type="hidden" name="_csrfToken" value="<?= h($csrfToken) ?>">
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label">Make *</label><input type="text" name="make" class="form-control" value="<?= h((string) $vehicleModel->make) ?>" required></div>
                <div class="col-md-4"><label class="form-label">Model *</label><input type="text" name="model" class="form-control" value="<?= h((string) $vehicleModel->model) ?>" required></div>
                <div class="col-md-4"><label class="form-label">Variant</label><input type="text" name="variant" class="form-control" value="<?= h((string) $vehicleModel->variant) ?>"></div>
                <div class="col-md-3">
                    <label class="form-label">Vehicle Type *</label>
                    <select name="vehicle_type" class="form-select">
                        <option value="car" <?= $vehicleModel->vehicle_type === 'car' ? 'selected' : '' ?>>Car</option>
                        <option value="motorcycle" <?= $vehicleModel->vehicle_type === 'motorcycle' ? 'selected' : '' ?>>Motorcycle</option>
                    </select>
                </div>
                <div class="col-md-3"><label class="form-label">Engine CC</label><input type="number" name="engine_cc" class="form-control" min="0" value="<?= h((string) $vehicleModel->engine_cc) ?>"></div>
                <div class="col-md-3">
                    <label class="form-label">Fuel Type *</label>
                    <select name="fuel_type" class="form-select">
                        <option value="petrol" <?= $vehicleModel->fuel_type === 'petrol' ? 'selected' : '' ?>>Petrol</option>
                        <option value="hybrid" <?= $vehicleModel->fuel_type === 'hybrid' ? 'selected' : '' ?>>Hybrid</option>
                        <option value="ev" <?= $vehicleModel->fuel_type === 'ev' ? 'selected' : '' ?>>EV</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Transmission *</label>
                    <select name="transmission" class="form-select">
                        <option value="cvt" <?= $vehicleModel->transmission === 'cvt' ? 'selected' : '' ?>>CVT</option>
                        <option value="auto" <?= $vehicleModel->transmission === 'auto' ? 'selected' : '' ?>>Auto</option>
                        <option value="manual" <?= $vehicleModel->transmission === 'manual' ? 'selected' : '' ?>>Manual</option>
                    </select>
                </div>
            </div>
            <div class="mt-4 pt-3 border-top d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save Changes</button>
                <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn sk-btn-tonal">Cancel</a>
            </div>
        </form>
    </div>
</div>
