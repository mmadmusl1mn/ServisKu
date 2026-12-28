<?php
/**
 * @var \App\View\AppView $this
 */
$this->assign('title', 'Workshops');
$this->assign('page_title', 'Workshops');
$csrfToken = (string) $this->request->getAttribute('csrfToken');
?>
<div class="sk-page-header">
    <div>
        <div class="sk-eyebrow">Administration</div>
        <h2 class="sk-page-title">Workshops Directory</h2>
        <p class="sk-page-subtitle">Manage authorised 3S centres and independent partner workshops.</p>
    </div>
    <a href="<?= $this->Url->build(['action' => 'add']) ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Workshop</a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="get" action="<?= $this->Url->build(['action' => 'index']) ?>" class="row g-3 align-items-end">
        <?php foreach (['per_page', 'sort', 'direction'] as $key): ?>
            <?php if (is_string($this->getRequest()->getQuery($key))): ?>
                <input type="hidden" name="<?= $key ?>" value="<?= h($this->getRequest()->getQuery($key)) ?>">
            <?php endif; ?>
        <?php endforeach; ?>
            <div class="col-md-6"><label class="form-label">Search</label><input type="text" name="q" class="form-control" value="<?= h($search) ?>" placeholder="Workshop name, city, or state..."></div>
            <div class="col-md-3">
                <label class="form-label">Authorisation</label>
                <select name="is_authorised" class="form-select">
                    <option value="">All Workshops</option>
                    <option value="1" <?= $authorised === '1' ? 'selected' : '' ?>>Authorised Only</option>
                    <option value="0" <?= $authorised === '0' ? 'selected' : '' ?>>Independent Only</option>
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
                    <th><?= $this->Paginator->sort('name', 'Workshop Name') ?></th>
                    <th><?= $this->Paginator->sort('city', 'Location') ?></th>
                    <th><?= $this->Paginator->sort('phone', 'Contact') ?></th>
                    <th><?= $this->Paginator->sort('is_authorised', 'Authorised', ['direction' => 'desc']) ?></th>
                    <th class="text-center"><?= $this->Paginator->sort('staff_count', 'Staff', ['direction' => 'desc']) ?></th>
                    <th class="text-center"><?= $this->Paginator->sort('service_count', 'Services', ['direction' => 'desc']) ?></th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($workshops->count() === 0): ?>
                <tr>
                    <td colspan="7">
                        <div class="sk-empty-state">
                            <div class="sk-empty-icon"><i class="bi bi-building"></i></div>
                            <div class="fw-medium">No workshops found</div>
                        </div>
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($workshops as $w): ?>
                    <tr>
                        <td>
                            <a href="<?= $this->Url->build(['action' => 'view', $w->id]) ?>" class="fw-semibold text-decoration-none" style="color: var(--sk-text-primary);"><?= h($w->name) ?></a>
                            <div class="small text-muted"><?= h($w->operating_hours ?: '—') ?></div>
                        </td>
                        <td class="small">
                            <div><?= h($w->address ?: '—') ?></div>
                            <div class="text-muted"><?= h($w->postcode) ?> <?= h($w->city) ?><?= $w->state ? ', ' . h($w->state) : '' ?></div>
                        </td>
                        <td class="small"><div><?= h($w->phone ?: '—') ?></div><div class="text-muted"><?= h($w->email ?: '—') ?></div></td>
                        <td><?= $w->is_authorised ? '<span class="badge text-bg-success">Authorised</span>' : '<span class="badge text-bg-secondary">Independent</span>' ?></td>
                        <td class="text-center"><span class="badge text-bg-light border tabular-nums"><?= (int) ($staffCounts[$w->id] ?? 0) ?></span></td>
                        <td class="text-center"><span class="badge text-bg-light border tabular-nums"><?= (int) ($serviceCounts[$w->id] ?? 0) ?></span></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= $this->Url->build(['action' => 'view', $w->id]) ?>" class="sk-icon-btn" title="View"><i class="bi bi-eye"></i></a>
                            <a href="<?= $this->Url->build(['action' => 'edit', $w->id]) ?>" class="sk-icon-btn sk-icon-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form method="post" action="<?= $this->Url->build(['action' => 'delete', $w->id]) ?>" class="d-inline" data-confirm="Delete workshop <?= h($w->name) ?>?">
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
