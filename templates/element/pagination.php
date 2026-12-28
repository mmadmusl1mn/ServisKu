<?php
/** @var \App\View\AppView $this */
$query = $this->getRequest()->getQueryParams();
if (!isset($pages)) {
    $page = $this->Paginator->current();
    $pages = max(1, (int)$this->Paginator->total());
    $size = (int)$this->Paginator->param('perPage');
    $count = (int)$this->Paginator->param('totalCount');
}
$start = $count ? ($page - 1) * $size + 1 : 0;
$end = min($page * $size, $count);
unset($query['page'], $query['limit']);
$selected = $query['per_page'] ?? '10';
unset($query['per_page']);
?>
<div class="card-footer d-flex flex-wrap gap-3 justify-content-between align-items-center small">
    <form method="get" action="<?= h($this->Url->build(['action' => 'index'])) ?>" class="d-flex gap-2 align-items-center">
        <?php foreach ($query as $key => $value): ?>
            <?php if (is_scalar($value)): ?>
                <input type="hidden" name="<?= h($key) ?>" value="<?= h($value) ?>">
            <?php endif; ?>
        <?php endforeach; ?>
        <label for="per-page">Show</label>
        <select id="per-page" class="form-select form-select-sm w-auto flex-shrink-0 pe-5" name="per_page">
            <?php foreach (['10', '25', '50', '100', 'all'] as $option): ?>
                <option value="<?= $option ?>" <?= $selected === $option ? 'selected' : '' ?>><?= ucfirst($option) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-sm btn-outline-primary">Apply</button>
    </form>
    <span>Showing <?= $start ?>–<?= $end ?> of <?= $count ?> records</span>
    <?php if ($pages > 1): ?>
        <nav aria-label="Record pages">
            <ul class="pagination pagination-sm flex-wrap mb-0">
                <?php $last = 0; ?>
                <?php foreach (array_unique(array_merge([1], range(max(1, $page - 2), min($pages, $page + 2)), [$pages])) as $n): ?>
                    <?php if (!$last && $page > 1): ?>
                        <li class="page-item"><?= $this->Html->link('Previous', ['action' => 'index', '?' => ['page' => $page - 1] + $this->getRequest()->getQueryParams()], ['class' => 'page-link']) ?></li>
                    <?php endif; ?>
                    <?php if ($n > $last + 1): ?>
                        <li class="page-item disabled"><span class="page-link">…</span></li>
                    <?php endif; ?>
                    <?php if ($page === $n): ?>
                        <li class="page-item active"><span class="page-link" aria-current="page"><?= $n ?></span></li>
                    <?php else: ?>
                        <li class="page-item"><?= $this->Html->link((string)$n, ['action' => 'index', '?' => ['page' => $n] + $this->getRequest()->getQueryParams()], ['class' => 'page-link']) ?></li>
                    <?php endif; ?>
                    <?php $last = $n; ?>
                <?php endforeach; ?>
                <?php if ($page < $pages): ?>
                    <li class="page-item"><?= $this->Html->link('Next', ['action' => 'index', '?' => ['page' => $page + 1] + $this->getRequest()->getQueryParams()], ['class' => 'page-link']) ?></li>
                <?php endif; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>
