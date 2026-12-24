<?php
/**
 * Page numbers under a list. Shows nothing when everything fits on one page.
 *
 * @var \App\View\AppView $this
 */
if ($this->Paginator->total() <= 1) {
    return;
}
?>
<div class="card-footer d-flex justify-content-between align-items-center small text-muted">
    <span><?= $this->Paginator->counter('Page {{page}} of {{pages}} ({{count}} records)') ?></span>
    <ul class="pagination pagination-sm mb-0">
        <?= $this->Paginator->prev('‹') . $this->Paginator->numbers() . $this->Paginator->next('›') ?>
    </ul>
</div>
