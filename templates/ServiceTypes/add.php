<?php
/**
 * Form to add a new service type.
 * 
* @var \App\View\AppView $this
 * @var \App\Model\Entity\ServiceType $serviceType
 */
$this->assign('title', 'Add Service Type');
$this->assign('page_title', 'Add Service Type');
$csrfToken = (string) $this->request->getAttribute('csrfToken');
$errors = $serviceType->getErrors();
?>
<div class="mb-4"><a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-sm sk-btn-tonal"><i class="bi bi-arrow-left me-1"></i>Back to Service Types</a></div>

<div class="card" style="max-width: 700px;">
    <div class="card-header">New Service Type</div>
    <div class="card-body">
        <?= $this->element('form_errors', ['errors' => $errors]) ?>

        <form method="post" action="<?= $this->Url->build(['action' => 'add']) ?>">
            <input type="hidden" name="_csrfToken" value="<?= h($csrfToken) ?>">
            <div class="row g-3">
                <div class="col-md-8"><label class="form-label">Package Name *</label><input type="text" name="name" class="form-control" value="<?= h((string) $this->request->getData('name')) ?>" placeholder="e.g. 30,000 km periodic service" required></div>
                <div class="col-md-4">
                    <label class="form-label">Category *</label>
                    <select name="category" class="form-select">
                        <?php foreach (['periodic', 'repair', 'tyre', 'other'] as $cat): ?>
                            <option value="<?= h($cat) ?>" <?= $this->request->getData('category', 'periodic') === $cat ? 'selected' : '' ?>><?= h(ucfirst($cat)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6"><label class="form-label">Interval (km)</label><input type="number" name="interval_km" class="form-control" min="0" value="<?= h((string) $this->request->getData('interval_km')) ?>" placeholder="10000"></div>
                <div class="col-md-6"><label class="form-label">Interval (months)</label><input type="number" name="interval_months" class="form-control" min="0" max="255" value="<?= h((string) $this->request->getData('interval_months')) ?>" placeholder="6"></div>
                <div class="col-12"><label class="form-label">Description</label><textarea name="description" rows="3" class="form-control" placeholder="Oil, filter, 30-point check"><?= h((string) $this->request->getData('description')) ?></textarea></div>
            </div>
            <?= $this->element('package_parts', compact('catalogue', 'lines')) ?>
            <div class="mt-4 pt-3 border-top d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save Service Type</button>
                <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn sk-btn-tonal">Cancel</a>
            </div>
        </form>
    </div>
</div>
