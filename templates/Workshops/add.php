<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Workshop $workshop
 */
$this->assign('title', 'Add Workshop');
$this->assign('page_title', 'Add Workshop');
$csrfToken = (string) $this->request->getAttribute('csrfToken');
$errors = $workshop->getErrors();
?>
<div class="mb-4"><a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-sm sk-btn-tonal"><i class="bi bi-arrow-left me-1"></i>Back to Workshops</a></div>

<div class="card" style="max-width: 780px;">
    <div class="card-header">Register Workshop</div>
    <div class="card-body">
        <?php if (!empty($errors)): ?>
            <div class="sk-flash sk-flash-danger small mb-4" role="alert">
                <span class="sk-flash-icon"><i class="bi bi-exclamation-lg"></i></span>
                <ul class="mb-0 ps-3 flex-grow-1"><?php foreach ($errors as $fe) { foreach ($fe as $m) { echo '<li>' . h($m) . '</li>'; } } ?></ul>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= $this->Url->build(['action' => 'add']) ?>">
            <input type="hidden" name="_csrfToken" value="<?= h($csrfToken) ?>">
            <div class="row g-3">
                <div class="col-md-8"><label class="form-label">Workshop Name *</label><input type="text" name="name" class="form-control" value="<?= h((string) $this->request->getData('name')) ?>" required></div>
                <div class="col-md-4 d-flex align-items-end pb-2">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_authorised" id="is_authorised" value="1" <?= $this->request->getData('is_authorised') ? 'checked' : '' ?>>
                        <label class="form-check-label small fw-medium" for="is_authorised">Authorised 3S Centre</label>
                    </div>
                </div>
                <div class="col-12"><label class="form-label">Address</label><input type="text" name="address" class="form-control" value="<?= h((string) $this->request->getData('address')) ?>" placeholder="e.g. Jalan Utas 15/7"></div>
                <div class="col-md-3"><label class="form-label">Postcode</label><input type="text" name="postcode" maxlength="5" class="form-control" value="<?= h((string) $this->request->getData('postcode')) ?>" placeholder="40200"></div>
                <div class="col-md-4"><label class="form-label">City *</label><input type="text" name="city" class="form-control" value="<?= h((string) $this->request->getData('city')) ?>" required></div>
                <div class="col-md-5"><label class="form-label">State</label><input type="text" name="state" class="form-control" value="<?= h((string) $this->request->getData('state')) ?>" placeholder="Selangor"></div>
                <div class="col-md-4"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="<?= h((string) $this->request->getData('phone')) ?>"></div>
                <div class="col-md-4"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= h((string) $this->request->getData('email')) ?>"></div>
                <div class="col-md-4"><label class="form-label">Operating Hours</label><input type="text" name="operating_hours" class="form-control" value="<?= h((string) $this->request->getData('operating_hours')) ?>" placeholder="Mon-Sat 8:30-17:30"></div>
            </div>
            <div class="mt-4 pt-3 border-top d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save Workshop</button>
                <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn sk-btn-tonal">Cancel</a>
            </div>
        </form>
    </div>
</div>
