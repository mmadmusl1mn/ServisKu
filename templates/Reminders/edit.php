<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Reminder $reminder
 * @var \Cake\Collection\CollectionInterface|string[] $vehicles
 */
$this->assign('title', 'Edit Reminder');
$this->assign('page_title', 'Edit Reminder');

// Bootstrap classes shared by every box in this form.
$input = ['class' => 'form-control', 'error' => false];
$select = ['class' => 'form-select', 'error' => false];
$label = fn(string $text): array => ['text' => $text, 'class' => 'form-label'];
?>
<div class="mb-4"><a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-sm sk-btn-tonal"><i class="bi bi-arrow-left me-1"></i>Back to Reminders</a></div>

<div class="card" style="max-width: 720px;">
    <div class="card-header">Reminder Details</div>
    <div class="card-body">
        <?= $this->element('form_errors', ['errors' => $reminder->getErrors()]) ?>
        <?= $this->Form->create($reminder) ?>
        <div class="row g-3">
            <div class="col-md-6"><?= $this->Form->control('vehicle_id', ['label' => $label('Vehicle *'), 'options' => $vehicles, 'empty' => 'Choose a vehicle'] + $select) ?></div>
            <div class="col-md-6"><?= $this->Form->control('title', ['label' => $label('Title *')] + $input) ?></div>
            <div class="col-md-6"><?= $this->Form->control('reminder_type', ['label' => $label('Remind by *'), 'options' => ['date' => 'Date', 'mileage' => 'Mileage']] + $select) ?></div>
            <div class="col-md-6"><?= $this->Form->control('status', ['label' => $label('Status *'), 'options' => ['open' => 'Open', 'done' => 'Done']] + $select) ?></div>
            <div class="col-md-6"><?= $this->Form->control('due_date', ['label' => $label('Due Date'), 'empty' => true] + $input) ?></div>
            <div class="col-md-6"><?= $this->Form->control('due_mileage', ['label' => $label('Due Mileage (km)')] + $input) ?></div>
        </div>
        <div class="mt-4 pt-3 border-top d-flex gap-2">
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save Changes</button>
            <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn sk-btn-tonal">Cancel</a>
        </div>
        <?= $this->Form->end() ?>
    </div>
</div>
