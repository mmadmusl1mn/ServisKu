<?php
$title = $vehicle->isNew() ? 'Add Vehicle' : 'Edit Vehicle';
$this->assign('title', $title);
$this->assign('page_title', $title);
$back = $this->Url->build(['action' => 'index']);
$common = ['class' => 'form-control', 'label' => ['class' => 'form-label'], 'error' => false];
?>
<div class="sk-page-header">
    <h2 class="sk-page-title"><?= h($title) ?></h2>
    <a class="btn sk-btn-tonal" href="<?= h($back) ?>">Back to vehicles</a>
</div>
<div class="card" style="max-width: 840px">
    <div class="card-body p-4">
        <?= $this->element('form_errors', ['errors' => $vehicle->getErrors()]) ?>
        <?= $this->Form->create($vehicle, ['type' => 'post']) ?>
        <div class="row g-3">
            <?php if ($chooseOwner): ?>
                <div class="col-12">
                    <?= $this->Form->control('user_id', ['label' => 'Owner', 'options' => $owners, 'empty' => 'Choose an owner', 'class' => 'form-select', 'required' => true] + $common) ?>
                </div>
            <?php endif; ?>
            <div class="col-md-6">
                <?= $this->Form->control('vehicle_model_id', ['label' => 'Vehicle model', 'options' => $models, 'empty' => 'Choose a model', 'class' => 'form-select', 'required' => true] + $common) ?>
            </div>
            <?php foreach ([
                'plate' => ['Plate number', 'text', ['maxlength' => 15, 'required' => true]],
                'chassis_no' => ['Chassis number', 'text', ['maxlength' => 17]],
                'year' => ['Manufacturing year', 'number', ['min' => 1970, 'max' => (int)date('Y') + 1, 'required' => true]],
                'colour' => ['Colour', 'text', ['maxlength' => 60]],
                'current_mileage' => ['Mileage (km)', 'number', ['min' => 0, 'max' => 4294967295, 'required' => true]],
                'road_tax_expiry' => ['Road tax expiry', 'date', []],
                'insurance_expiry' => ['Insurance expiry', 'date', []],
            ] as $field => [$label, $type, $options]): ?>
                <div class="col-md-6">
                    <?= $this->Form->control($field, ['type' => $type, 'label' => $label] + $options + $common) ?>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary"><?= $vehicle->isNew() ? 'Register vehicle' : 'Save changes' ?></button>
            <a class="btn sk-btn-tonal" href="<?= h($back) ?>">Cancel</a>
        </div>
        <?= $this->Form->end() ?>
    </div>
</div>
