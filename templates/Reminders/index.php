<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Reminder> $reminders
 * @var string $search
 * @var string $filter
 */
$this->assign('title', 'Reminders');
$this->assign('page_title', 'Reminders');
?>
<div class="sk-page-header">
    <div>
        <div class="sk-eyebrow">Service Operations</div>
        <h2 class="sk-page-title">Service Reminders</h2>
        <p class="sk-page-subtitle">Know when each vehicle needs its next service, by date or mileage.</p>
    </div>
    <a href="<?= $this->Url->build(['action' => 'add']) ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>New Reminder</a>
</div>

<div class="card mb-4">
    <form method="get" action="<?= $this->Url->build(['action' => 'index']) ?>" class="card-body row g-3 align-items-end">
        <?php foreach (['per_page', 'sort', 'direction'] as $key): ?>
            <?php if (is_string($this->getRequest()->getQuery($key))): ?>
                <input type="hidden" name="<?= $key ?>" value="<?= h($this->getRequest()->getQuery($key)) ?>">
            <?php endif; ?>
        <?php endforeach; ?>
        <div class="col-md-5">
            <label for="q" class="form-label">Search</label>
            <input id="q" type="search" name="q" class="form-control" value="<?= h($search) ?>" placeholder="Title or plate number">
        </div>
        <div class="col-md-3">
            <label for="filter" class="form-label">Show</label>
            <select id="filter" name="filter" class="form-select">
                <?php foreach (['' => 'All', 'overdue' => 'Overdue only', 'soon' => 'Due in 7 days'] as $value => $text): ?>
                    <option value="<?= h($value) ?>" <?= $filter === $value ? 'selected' : '' ?>><?= h($text) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Search</button>
            <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn sk-btn-tonal">Reset</a>
        </div>
    </form>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('title', 'Title') ?></th>
                    <th><?= $this->Paginator->sort('Vehicles.plate', 'Vehicle') ?></th>
                    <th><?= $this->Paginator->sort('due_date', 'Due Date') ?></th>
                    <th class="text-end"><?= $this->Paginator->sort('due_mileage', 'Due Mileage (km)') ?></th>
                    <th><?= $this->Paginator->sort('status', 'Status') ?></th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (count($reminders) === 0): ?>
                <tr>
                    <td colspan="6">
                        <div class="sk-empty-state">
                            <div class="sk-empty-icon"><i class="bi bi-bell"></i></div>
                            <div class="fw-medium">No reminders found</div>
                        </div>
                    </td>
                </tr>
            <?php endif; ?>
            <?php foreach ($reminders as $reminder): ?>
                <tr>
                    <td class="fw-medium"><?= h($reminder->title) ?></td>
                    <td class="text-nowrap"><?= h($reminder->vehicle->plate ?? '—') ?></td>
                    <td class="text-nowrap"><?= $reminder->due_date ? h($reminder->due_date->format('d M Y')) : '—' ?></td>
                    <td class="text-end tabular-nums"><?= $reminder->due_mileage !== null ? $this->Number->format($reminder->due_mileage) : '—' ?></td>
                    <td>
                        <?php if ($reminder->isOverdue()): ?>
                            <span class="badge text-bg-danger">Overdue</span>
                        <?php elseif ($reminder->status === 'done'): ?>
                            <span class="badge text-bg-success">Done</span>
                        <?php else: ?>
                            <span class="badge text-bg-warning">Open</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end text-nowrap">
                        <?php if ($reminder->status === 'open'): ?>
                            <?= $this->Form->postLink('<i class="bi bi-check-lg"></i>', ['action' => 'markDone', $reminder->id], [
                                'class' => 'sk-icon-btn sk-icon-primary',
                                'title' => 'Mark as done',
                                'escapeTitle' => false,
                            ]) ?>
                        <?php endif; ?>
                        <a href="<?= $this->Url->build(['action' => 'edit', $reminder->id]) ?>" class="sk-icon-btn sk-icon-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                        <?= $this->Form->postLink('<i class="bi bi-trash"></i>', ['action' => 'delete', $reminder->id], [
                            'class' => 'sk-icon-btn sk-icon-danger',
                            'title' => 'Delete',
                            'escapeTitle' => false,
                            'confirm' => 'Delete this reminder?',
                        ]) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?= $this->element('pagination') ?>
</div>
