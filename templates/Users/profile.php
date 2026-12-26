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
