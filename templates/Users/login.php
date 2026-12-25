<?php
/**
 * @var \App\View\AppView $this
 */
$this->assign('title', 'Sign In');
$csrfToken = (string) $this->request->getAttribute('csrfToken');
// Remember the page the guest wanted to open, so login can return there.
$redirect = $this->request->getQuery('redirect');
$loginUrl = ['controller' => 'Users', 'action' => 'login'] + ($redirect ? ['?' => ['redirect' => $redirect]] : []);
?>
<div class="login-card">
    <div class="login-header">
        <div class="login-logo"><i class="bi bi-wrench-adjustable-circle-fill"></i></div>
        <h1 class="h4 fw-bold mb-1">Sign in to ServisKu</h1>
        <p class="text-muted small mb-0">Car Service &amp; Maintenance Management</p>
    </div>

    <div class="login-body">
        <?= $this->Flash->render() ?>

        <form method="post" action="<?= $this->Url->build($loginUrl) ?>" novalidate>
            <input type="hidden" name="_csrfToken" value="<?= h($csrfToken) ?>">
            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" class="form-control" id="email" name="email"
                       value="<?= h((string) $this->request->getData('email')) ?>"
                       placeholder="name@servisku.my" required autofocus>
            </div>
            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password"
                       placeholder="Enter your password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                Sign In
            </button>
        </form>

        <div class="text-center mt-3 small text-muted">
            New vehicle owner?
            <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'register']) ?>" class="fw-semibold text-decoration-none">
                Create an account
            </a>
        </div>

        <div class="sk-demo-box mt-4 small">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-semibold" style="color: var(--sk-text-primary);"><i class="bi bi-key me-1"></i>Demo Accounts</span>
                <span class="text-muted" style="font-size: 0.75rem;">Password: <code>password123</code></span>
            </div>
            <div class="sk-demo-row">
                <span class="d-flex align-items-center gap-2">
                    <span class="badge text-bg-danger">Admin</span>
                    <code>admin@servisku.my</code>
                </span>
                <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-medium demo-fill" data-email="admin@servisku.my">Use</button>
            </div>
            <div class="sk-demo-row">
                <span class="d-flex align-items-center gap-2">
                    <span class="badge text-bg-dark">Workshop</span>
                    <code>faizal@servisku.my</code>
                </span>
                <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-medium demo-fill" data-email="faizal@servisku.my">Use</button>
            </div>
            <div class="sk-demo-row">
                <span class="d-flex align-items-center gap-2">
                    <span class="badge text-bg-primary">Owner</span>
                    <code>2023672986@student.uitm.edu.my</code>
                </span>
                <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-medium demo-fill" data-email="2023672986@student.uitm.edu.my">Use</button>
            </div>
        </div>
    </div>
</div>
<script>
document.querySelectorAll('.demo-fill').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('email').value = btn.dataset.email;
        document.getElementById('password').value = 'password123';
    });
});
</script>
