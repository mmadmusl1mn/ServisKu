<?php
/**
 * List of service types with search and filter.
 *
 * @var \App\View\AppView $this
 */
$this->assign('title', 'Service Types');
$this->assign('page_title', 'Service Types & Packages');
$csrfToken = (string) $this->request->getAttribute('csrfToken');
?>
<div class="sk-page-header">
    <div>
        <div class="sk-eyebrow">Administration</div>
        <h2 class="sk-page-title">Service Types</h2>
        <p class="sk-page-subtitle">Standard service intervals (km / months) configured once for consistent scheduling.</p>
    </div>
    <a href="<?= $this->Url->build(['action' => 'add']) ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Service Type</a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="get" action="<?= $this->Url->build(['action' => 'index']) ?>" class="row g-3 align-items-end">
        <?php foreach (['per_page', 'sort', 'direction'] as $key): ?>
            <?php if (is_string($this->getRequest()->getQuery($key))): ?>
                <input type="hidden" name="<?= $key ?>" value="<?= h($this->getRequest()->getQuery($key)) ?>">
            <?php endif; ?>
        <?php endforeach; ?>
            <div class="col-md-6"><label class="form-label">Search</label><input type="text" name="q" class="form-control" value="<?= h($search) ?>" placeholder="Service package name or description..."></div>
            <div class="col-md-3">
                <label class="form-label">Category</label>
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    <?php foreach (['periodic', 'repair', 'tyre', 'other'] as $cat): ?>
                        <option value="<?= h($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>><?= h(ucfirst($cat)) ?></option>
                    <?php endforeach; ?>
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
                    <th><?= $this->Paginator->sort('name', 'Package Name') ?></th>
                    <th><?= $this->Paginator->sort('category', 'Category') ?></th>
                    <th><?= $this->Paginator->sort('interval_km', 'Interval (km)') ?></th>
                    <th><?= $this->Paginator->sort('interval_months', 'Interval (months)') ?></th>
                    <th class="text-center"><?= $this->Paginator->sort('used_count', 'Used', ['direction' => 'desc']) ?></th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($serviceTypes->count() === 0): ?>
                <tr>
                    <td colspan="6">
                        <div class="sk-empty-state">
                            <div class="sk-empty-icon"><i class="bi bi-sliders2"></i></div>
                            <div class="fw-medium">No service types found</div>
                        </div>
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($serviceTypes as $st): ?>
                    <tr>
                        <td>
                            <div class="fw-semibold"><?= h($st->name) ?></div>
                            <div class="small text-muted"><?= h($st->description ?: '—') ?></div>
                        </td>
                        <td><span class="badge text-bg-light border"><?= h(ucfirst($st->category)) ?></span></td>
                        <td class="tabular-nums"><?= $st->interval_km ? number_format((int) $st->interval_km) . ' km' : '—' ?></td>
                        <td class="tabular-nums"><?= $st->interval_months ? (int) $st->interval_months . ' mos' : '—' ?></td>
                        <td class="text-center"><span class="badge text-bg-light border tabular-nums"><?= (int) ($usageCounts[$st->id] ?? 0) ?></span></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= $this->Url->build(['action' => 'edit', $st->id]) ?>" class="sk-icon-btn sk-icon-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form method="post" action="<?= $this->Url->build(['action' => 'delete', $st->id]) ?>" class="d-inline" data-confirm="Delete service type <?= h($st->name) ?>?">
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
