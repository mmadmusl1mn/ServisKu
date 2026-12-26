<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Reminder $reminder
 * @var \Cake\Collection\CollectionInterface|string[] $vehicles
 * @var \Cake\Collection\CollectionInterface|string[] $users
 */
?>
<div class="reminders form content">
    <h3><?= __('Edit Reminder') ?></h3>
    <?= $this->Form->create($reminder) ?>
    <fieldset>
        <?php
            echo $this->Form->control('vehicle_id', ['options' => $vehicles, 'empty' => true]);
            echo $this->Form->control('user_id', ['options' => $users, 'empty' => true]);
            echo $this->Form->control('title');
            echo $this->Form->control('reminder_type');
            echo $this->Form->control('due_date', ['empty' => true]);
            echo $this->Form->control('due_mileage');
            echo $this->Form->control('status');
            echo $this->Form->control('notes');
        ?>
    </fieldset>
    <?= $this->Form->button(__('Submit')) ?>
    <?= $this->Html->link(__('Cancel'), ['action' => 'index'], ['class' => 'button']) ?>
    <?= $this->Form->end() ?>
</div>
