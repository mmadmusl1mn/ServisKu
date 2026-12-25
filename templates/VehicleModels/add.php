<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\VehicleModel $vehicleModel
 */
$this->assign('title', 'Add Vehicle Model');
$this->assign('page_title', 'Add Vehicle Model');
$csrfToken = (string) $this->request->getAttribute('csrfToken');
$errors = $vehicleModel->getErrors();
?>
<div class="mb-4"><a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-sm sk-btn-tonal"><i class="bi bi-arrow-left me-1"></i>Back to Models</a></div>

<div class="card" style="max-width: 720px;">
    <div class="card-header">New Vehicle Model</div>
    <div class="card-body">
        <?php if (!empty($errors)): ?>
            <div class="sk-flash sk-flash-danger small mb-4" role="alert">
                <span class="sk-flash-icon"><i class="bi bi-exclamation-lg"></i></span>
                <ul class="mb-0 ps-3 flex-grow-1"><?php foreach ($errors as $fe) { foreach ($fe as $m) { echo '<li>' . h($m) . '</li>'; } } ?></ul>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= $this->Url->build(['action' => 'add']) ?>">
            <input type="hidden" name="_csrfToken" value="<?= h($csrfToken) ?>">
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label">Make *</label><input type="text" name="make" class="form-control" value="<?= h((string) $this->request->getData('make')) ?>" placeholder="Honda" required></div>
                <div class="col-md-4"><label class="form-label">Model *</label><input type="text" name="model" class="form-control" value="<?= h((string) $this->request->getData('model')) ?>" placeholder="City" required></div>
                <div class="col-md-4"><label class="form-label">Variant</label><input type="text" name="variant" class="form-control" value="<?= h((string) $this->request->getData('variant')) ?>" placeholder="1.5 V"></div>
                <div class="col-md-3">
                    <label class="form-label">Vehicle Type *</label>
                    <select name="vehicle_type" class="form-select">
                        <option value="car" <?= $this->request->getData('vehicle_type', 'car') === 'car' ? 'selected' : '' ?>>Car</option>
                        <option value="motorcycle" <?= $this->request->getData('vehicle_type') === 'motorcycle' ? 'selected' : '' ?>>Motorcycle</option>
                    </select>
                </div>
                <div class="col-md-3"><label class="form-label">Engine CC</label><input type="number" name="engine_cc" class="form-control" min="0" value="<?= h((string) $this->request->getData('engine_cc')) ?>" placeholder="1498"></div>
                <div class="col-md-3">
                    <label class="form-label">Fuel Type *</label>
                    <select name="fuel_type" class="form-select">
                        <option value="petrol" <?= $this->request->getData('fuel_type', 'petrol') === 'petrol' ? 'selected' : '' ?>>Petrol</option>
                        <option value="hybrid" <?= $this->request->getData('fuel_type') === 'hybrid' ? 'selected' : '' ?>>Hybrid</option>
                        <option value="ev" <?= $this->request->getData('fuel_type') === 'ev' ? 'selected' : '' ?>>EV</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Transmission *</label>
                    <select name="transmission" class="form-select">
                        <option value="cvt" <?= $this->request->getData('transmission', 'cvt') === 'cvt' ? 'selected' : '' ?>>CVT</option>
                        <option value="auto" <?= $this->request->getData('transmission') === 'auto' ? 'selected' : '' ?>>Auto</option>
                        <option value="manual" <?= $this->request->getData('transmission') === 'manual' ? 'selected' : '' ?>>Manual</option>
                    </select>
                </div>
            </div>
            <div class="mt-4 pt-3 border-top d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save Model</button>
                <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn sk-btn-tonal">Cancel</a>
            </div>
        </form>
    </div>
</div>
