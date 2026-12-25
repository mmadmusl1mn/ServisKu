<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Part $part
 */
$this->assign('title', 'Edit Part');
$this->assign('page_title', 'Edit Part');
$csrfToken = (string) $this->request->getAttribute('csrfToken');
$errors = $part->getErrors();
?>
<div class="mb-4"><a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-sm sk-btn-tonal"><i class="bi bi-arrow-left me-1"></i>Back to Parts</a></div>

<div class="card" style="max-width: 640px;">
    <div class="card-header">Update Part: <code><?= h($part->part_no) ?></code></div>
    <div class="card-body">
        <?= $this->element('form_errors', ['errors' => $errors]) ?>

        <form method="post" action="<?= $this->Url->build(['action' => 'edit', $part->id]) ?>">
            <input type="hidden" name="_csrfToken" value="<?= h($csrfToken) ?>">
            <div class="row g-3">
                <div class="col-md-5"><label class="form-label">Part No. *</label><input type="text" name="part_no" class="form-control text-uppercase" value="<?= h((string) $part->part_no) ?>" required></div>
                <div class="col-md-7"><label class="form-label">Unit Price (RM) *</label><input type="number" step="0.01" min="0" name="unit_price" class="form-control" value="<?= h((string) $part->unit_price) ?>" required></div>
                <div class="col-12"><label class="form-label">Part Name *</label><input type="text" name="name" class="form-control" value="<?= h((string) $part->name) ?>" required></div>
            </div>
            <div class="mt-4 pt-3 border-top d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save Changes</button>
                <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn sk-btn-tonal">Cancel</a>
            </div>
        </form>
    </div>
</div>
