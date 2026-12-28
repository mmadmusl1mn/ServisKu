<?php
/**
 * @var \App\View\AppView $this
 */
$this->assign('title', 'Parts Catalogue');
$this->assign('page_title', 'Parts Catalogue');
$csrfToken = (string) $this->request->getAttribute('csrfToken');
?>
<div class="sk-page-header">
    <div>
        <div class="sk-eyebrow">Administration</div>
        <h2 class="sk-page-title">Parts Catalogue</h2>
        <p class="sk-page-subtitle">Standard spare parts &amp; default prices; unit prices are snapshotted onto invoices at service time.</p>
    </div>
    <a href="<?= $this->Url->build(['action' => 'add']) ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Part</a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="get" action="<?= $this->Url->build(['action' => 'index']) ?>" class="row g-3 align-items-end">
        <?php foreach (['per_page', 'sort', 'direction'] as $key): ?>
            <?php if (is_string($this->getRequest()->getQuery($key))): ?>
                <input type="hidden" name="<?= $key ?>" value="<?= h($this->getRequest()->getQuery($key)) ?>">
            <?php endif; ?>
        <?php endforeach; ?>
            <div class="col-md-5"><label class="form-label">Search Parts</label><input type="text" name="q" class="form-control" value="<?= h($search) ?>" placeholder="Part number (e.g. EO-0W20-4L) or part name..."></div>
            <div class="col-6 col-md-2"><label for="min_price" class="form-label">Lowest Price (RM)</label><input type="number" id="min_price" name="min_price" class="form-control" min="0" step="0.01" value="<?= h($minPrice) ?>"></div>
            <div class="col-6 col-md-2"><label for="max_price" class="form-label">Highest Price (RM)</label><input type="number" id="max_price" name="max_price" class="form-control" min="0" step="0.01" value="<?= h($maxPrice) ?>"></div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-dark flex-grow-1"><i class="bi bi-search me-1"></i>Search</button>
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
                    <th><?= $this->Paginator->sort('part_no', 'Part No.') ?></th>
                    <th><?= $this->Paginator->sort('name', 'Part Name') ?></th>
                    <th class="text-end"><?= $this->Paginator->sort('unit_price', 'Unit Price (RM)') ?></th>
                    <th class="text-center"><?= $this->Paginator->sort('used_count', 'Invoices Used', ['direction' => 'desc']) ?></th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($parts->count() === 0): ?>
                <tr>
                    <td colspan="5">
                        <div class="sk-empty-state">
                            <div class="sk-empty-icon"><i class="bi bi-box-seam"></i></div>
                            <div class="fw-medium">No parts found</div>
                        </div>
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($parts as $p): ?>
                    <tr>
                        <td><code class="fw-semibold"><?= h($p->part_no) ?></code></td>
                        <td class="fw-medium"><?= h($p->name) ?></td>
                        <td class="text-end fw-semibold tabular-nums">RM <?= number_format((float) $p->unit_price, 2) ?></td>
                        <td class="text-center"><span class="badge text-bg-light border tabular-nums"><?= (int) ($usageCounts[$p->id] ?? 0) ?></span></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= $this->Url->build(['action' => 'edit', $p->id]) ?>" class="sk-icon-btn sk-icon-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form method="post" action="<?= $this->Url->build(['action' => 'delete', $p->id]) ?>" class="d-inline" data-confirm="Delete part <?= h($p->part_no) ?>?">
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
