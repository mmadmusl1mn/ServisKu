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
                    <label for="workshop_id" class="form-label">Assigned Workshop (Staff only)</label>
                    <select id="workshop_id" name="workshop_id" class="form-select">
                        <option value="">-- None (Owner / Admin) --</option>
                        <?php foreach ($workshops as $wid => $wname): ?>
                            <option value="<?= (int) $wid ?>" <?= (string) $this->request->getData('workshop_id') === (string) $wid ? 'selected' : '' ?>><?= h($wname) ?></option>
                        <?php endforeach; ?>
                    </select>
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
    const wrap = document.getElementById('workshop_field_wrap');
    const wsSel = document.getElementById('workshop_id');
    const sync = () => {
        const isWs = roleSel.value === 'workshop';
        wrap.style.opacity = isWs ? '1' : '0.5';
        wsSel.disabled = !isWs;
        if (!isWs) wsSel.value = '';
    };
    roleSel?.addEventListener('change', sync);
    sync();
});
</script>
<?php $this->end(); ?>
