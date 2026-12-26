<?php
/**
 * My Profile: the signed-in user's own details.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
$this->assign('title', 'My Profile');
$this->assign('page_title', 'My Profile');
$csrfToken = (string) $this->request->getAttribute('csrfToken');
?>
<div class="card" style="max-width: 720px;">
    <div class="card-header">My Details</div>
    <div class="card-body">
        <?= $this->element('form_errors', ['errors' => $user->getErrors()]) ?>
 
        <!-- Name and email are for reading only -->
        <p><strong>Name:</strong> <?= h($user->name) ?></p>
        <p><strong>Email:</strong> <?= h($user->email) ?></p>
 
        <form method="post" action="<?= $this->Url->build(['action' => 'profile']) ?>">
            <input type="hidden" name="_csrfToken" value="<?= h($csrfToken) ?>">
            <label for="phone" class="form-label">Phone</label>
            <input type="text" id="phone" name="phone" class="form-control" maxlength="20" value="<?= h((string) $user->phone) ?>">
            <button type="submit" class="btn btn-primary mt-3">Save</button>
        </form>
    </div>
</div>
 
<div class="card mt-4" style="max-width: 720px;">
    <div class="card-header">Change Password</div>
    <div class="card-body">
        <form method="post" action="<?= $this->Url->build(['action' => 'changePassword']) ?>">
            <input type="hidden" name="_csrfToken" value="<?= h($csrfToken) ?>">
            <div class="mb-3">
                <label for="current_password" class="form-label">Current Password</label>
                <input type="password" id="current_password" name="current_password" class="form-control" autocomplete="current-password" required>
            </div>
            <div class="mb-3">
                <label for="new_password" class="form-label">New Password (at least 8 characters)</label>
                <input type="password" id="new_password" name="new_password" class="form-control" minlength="8" autocomplete="new-password" required>
            </div>
            <div class="mb-3">
                <label for="repeat_password" class="form-label">Repeat New Password</label>
                <input type="password" id="repeat_password" name="repeat_password" class="form-control" minlength="8" autocomplete="new-password" required>
            </div>
            <button type="submit" class="btn btn-primary">Change Password</button>
        </form>
    </div>
</div>
 