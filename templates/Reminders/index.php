<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Reminder> $reminders
 */
?>
<div class="reminders index content">
    <h3><?= __('Reminders') ?></h3>
    <div class="mb-3">
        <?= $this->Html->link(__('New Reminder'), ['action' => 'add'], ['class' => 'button']) ?>
        <?= $this->Html->link(__('All'), ['action' => 'index'], ['class' => 'button']) ?>
        <?= $this->Html->link(__('Overdue Only'), ['action' => 'index', '?' => ['filter' => 'overdue']], ['class' => 'button']) ?>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= __('Title') ?></th>
                    <th><?= __('Vehicle') ?></th>
                    <th><?= __('Due Date') ?></th>
                    <th><?= __('Due Mileage') ?></th>
                    <th><?= __('Status') ?></th>
                    <th><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reminders as $reminder): ?>
                <tr>
                    <td><?= h($reminder->title) ?></td>
                    <td><?= $reminder->hasValue('vehicle') ? h($reminder->vehicle->plate ?? $reminder->vehicle->id) : '-' ?></td>
                    <td><?= $reminder->due_date ? h($reminder->due_date->format('Y-m-d')) : '-' ?></td>
                    <td><?= $reminder->due_mileage !== null ? $this->Number->format($reminder->due_mileage) : '-' ?></td>
                    <td>
                        <?= h($reminder->status) ?>
                        <?php if (method_exists($reminder, 'isOverdue') && $reminder->isOverdue()): ?>
                            <strong>(OVERDUE)</strong>
                        <?php endif; ?>
                    </td>
                    <td class="actions">
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $reminder->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $reminder->id],
                            ['confirm' => __('Are you sure you want to delete # {0}?', $reminder->id)]
                        ) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?= $this->element('pagination') ?>
</div>
