<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
$this->assign('title', 'Add User');
$this->assign('page_title', 'Add User');
$csrfToken = (string) $this->request->getAttribute('csrfToken');
$errors = $user->getErrors();
?>
<div class="mb-4"><a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-sm sk-btn-tonal"><i class="bi bi-arrow-left me-1"></i>Back to Users</a></div>

<div class="card" style="max-width: 720px;">
    <div class="card-header">Create User Account</div>
    <div class="card-body">
        <?= $this->element('form_errors', ['errors' => $errors]) ?>

        <form method="post" action="<?= $this->Url->build(['action' => 'add']) ?>">
            <input type="hidden" name="_csrfToken" value="<?= h($csrfToken) ?>">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Full Name *</label><input type="text" name="name" class="form-control" value="<?= h((string) $this->request->getData('name')) ?>" required></div>
                <div class="col-md-6"><label class="form-label">Email *</label><input type="email" name="email" class="form-control" value="<?= h((string) $this->request->getData('email')) ?>" required></div>
                <div class="col-md-6"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="<?= h((string) $this->request->getData('phone')) ?>"></div>
                <div class="col-md-6"><label class="form-label">Password *</label><input type="password" name="password" class="form-control" minlength="8" required></div>
                <div class="col-md-6">
                    <label for="role_select" class="form-label">Role *</label>
                    <select id="role_select" name="role" class="form-select" required>
                        <option value="owner" <?= $this->request->getData('role', 'owner') === 'owner' ? 'selected' : '' ?>>Vehicle Owner</option>
                        <option value="workshop" <?= $this->request->getData('role') === 'workshop' ? 'selected' : '' ?>>Workshop Staff</option>
                        <option value="admin" <?= $this->request->getData('role') === 'admin' ? 'selected' : '' ?>>System Admin</option>
                    </select>
                </div>
                <div class="col-md-6" id="workshop_field_wrap">
                    <label for="workshop_id" class="form-label">Assigned Workshop <span class="text-muted">(required for staff)</span></label>
                    <select id="workshop_id" name="workshop_id" class="form-select">
                        <option value="">-- None --</option>
                        <?php foreach ($workshops as $wid => $wname): ?>
                            <option value="<?= (int) $wid ?>" <?= (string) $this->request->getData('workshop_id') === (string) $wid ? 'selected' : '' ?>><?= h($wname) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-text">Owners and admins: choose one to activate Workshop view.</div>
                </div>
                <div class="col-12" id="owner_field_wrap">
                    <div class="form-check">
                        <input type="checkbox" id="is_owner" name="is_owner" value="1" class="form-check-input" <?= $this->request->getData('is_owner') ? 'checked' : '' ?>>
                        <label for="is_owner" class="form-check-label">Also a vehicle owner</label>
                        <div class="form-text">Activates Owner view, to register and follow their own vehicles.</div>
                    </div>
                </div>
            </div>
            <div class="mt-4 pt-3 border-top d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Create User</button>
                <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn sk-btn-tonal">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php $this->append('scriptBottom'); ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const roleSel = document.getElementById('role_select');
    const wsSel = document.getElementById('workshop_id');
    const ownerWrap = document.getElementById('owner_field_wrap');
    const ownerBox = document.getElementById('is_owner');
    // Staff need a workshop. Owners do not need the tick, because they already have Owner view.
    const sync = () => {
        const isStaff = roleSel.value === 'workshop';
        wsSel.required = isStaff;
        const isOwner = roleSel.value === 'owner';
        ownerWrap.hidden = isOwner;
        ownerBox.disabled = isOwner;
    };
    roleSel?.addEventListener('change', sync);
    sync();
});
</script>
<?php $this->end(); ?>
