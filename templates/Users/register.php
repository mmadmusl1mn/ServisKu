<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
$this->assign('title', 'Create Account');
$csrfToken = (string) $this->request->getAttribute('csrfToken');
$errors = $user->getErrors();
?>
<div class="login-card">
    <div class="login-header">
        <div class="login-logo"><i class="bi bi-person-plus"></i></div>
        <h1 class="h4 fw-bold mb-1">Create Owner Account</h1>
        <p class="text-muted small mb-0">Manage your vehicles, service history, and reminders.</p>
    </div>

    <div class="login-body">
        <?= $this->Flash->render() ?>

        <?= $this->element('form_errors', ['errors' => $errors]) ?>

        <form method="post" action="<?= $this->Url->build(['controller' => 'Users', 'action' => 'register']) ?>" novalidate>
            <input type="hidden" name="_csrfToken" value="<?= h($csrfToken) ?>">
            <div class="mb-3">
                <label class="form-label">Full Name *</label>
                <input type="text" name="name" class="form-control" value="<?= h((string) $this->request->getData('name')) ?>" placeholder="e.g. Muhammadia Bin Muslimin" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label">Email Address *</label>
                <input type="email" name="email" class="form-control" value="<?= h((string) $this->request->getData('email')) ?>" placeholder="student@student.uitm.edu.my" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <input type="text" name="phone" class="form-control" value="<?= h((string) $this->request->getData('phone')) ?>" placeholder="e.g. 012-345 6789">
            </div>
            <div class="row g-2 mb-4">
                <div class="col-sm-6">
                    <label class="form-label">Password *</label>
                    <input type="password" name="password" class="form-control" minlength="8" placeholder="Min. 8 characters" required>
                </div>
                <div class="col-sm-6">
                    <label class="form-label">Confirm Password *</label>
                    <input type="password" name="password_confirmation" class="form-control" minlength="8" placeholder="Repeat password" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Create Account</button>
        </form>

        <div class="text-center mt-3 small text-muted">
            Already have an account?
            <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'login']) ?>" class="fw-semibold text-decoration-none">Sign In</a>
        </div>
    </div>
</div>
