<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User|null $authUser
 */
$ctrl = $this->request->getParam('controller');
$csrfToken = (string) $this->request->getAttribute('csrfToken');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($this->fetch('title')) ?> | ServisKu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <?= $this->Html->css(['servisku', 'dark']) ?>
    <?php // In <head> on purpose: sets dark or light before the page is drawn ?>
    <?= $this->Html->script('theme') ?>
</head>
<body>
<div class="app-shell">
    <aside class="app-sidebar" id="appSidebar" aria-label="Main navigation">
        <a href="<?= $this->Url->build(['controller' => 'Dashboard', 'action' => 'index']) ?>" class="sidebar-brand">
            <div class="brand-icon"><i class="bi bi-wrench-adjustable-circle-fill"></i></div>
            <div>
                <div class="brand-title">ServisKu</div>
                <div class="brand-sub">Vehicle Care Platform</div>
            </div>
        </a>

        <?= $this->element('view_switch') ?>

        <nav class="sidebar-nav">
            <div class="nav-label">Overview</div>
            <a href="<?= $this->Url->build(['controller' => 'Dashboard', 'action' => 'index']) ?>"
               class="nav-link <?= $ctrl === 'Dashboard' ? 'active' : '' ?>">
                <i class="bi bi-grid-1x2"></i><span>Dashboard</span>
            </a>

            <div class="nav-label">Service Operations</div>
            <a href="<?= $this->Url->build(['controller' => 'Vehicles', 'action' => 'index']) ?>"
               class="nav-link <?= $ctrl === 'Vehicles' ? 'active' : '' ?>">
                <i class="bi bi-car-front"></i><span>Vehicles</span>
            </a>
            <a href="<?= $this->Url->build(['controller' => 'ServiceRecords', 'action' => 'index']) ?>"
               class="nav-link <?= $ctrl === 'ServiceRecords' ? 'active' : '' ?>">
                <i class="bi bi-clipboard2-check"></i><span>Service Records</span>
            </a>
            <a href="<?= $this->Url->build(['controller' => 'Reminders', 'action' => 'index']) ?>"
               class="nav-link <?= $ctrl === 'Reminders' ? 'active' : '' ?>">
                <i class="bi bi-bell"></i><span>Reminders</span>
            </a>
            <a href="<?= $this->Url->build(['controller' => 'Reports', 'action' => 'index']) ?>"
               class="nav-link <?= $ctrl === 'Reports' ? 'active' : '' ?>">
                <i class="bi bi-bar-chart-line"></i><span>Reports &amp; PDF</span>
            </a>

            <?php if ($authUser && $authUser->isAdmin()): ?>
                <div class="nav-label">Administration</div>
                <a href="<?= $this->Url->build(['controller' => 'Workshops', 'action' => 'index']) ?>"
                   class="nav-link <?= $ctrl === 'Workshops' ? 'active' : '' ?>">
                    <i class="bi bi-building"></i><span>Workshops</span>
                </a>
                <a href="<?= $this->Url->build(['controller' => 'VehicleModels', 'action' => 'index']) ?>"
                   class="nav-link <?= $ctrl === 'VehicleModels' ? 'active' : '' ?>">
                    <i class="bi bi-tags"></i><span>Vehicle Models</span>
                </a>
                <a href="<?= $this->Url->build(['controller' => 'ServiceTypes', 'action' => 'index']) ?>"
                   class="nav-link <?= $ctrl === 'ServiceTypes' ? 'active' : '' ?>">
                    <i class="bi bi-sliders2"></i><span>Service Types</span>
                </a>
                <a href="<?= $this->Url->build(['controller' => 'Parts', 'action' => 'index']) ?>"
                   class="nav-link <?= $ctrl === 'Parts' ? 'active' : '' ?>">
                    <i class="bi bi-box-seam"></i><span>Parts Catalogue</span>
                </a>
                <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'index']) ?>"
                   class="nav-link <?= $ctrl === 'Users' ? 'active' : '' ?>">
                    <i class="bi bi-people"></i><span>Users</span>
                </a>
            <?php endif; ?>
        </nav>

        <?php if ($authUser): ?>
            <div class="sidebar-footer">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <div class="avatar-circle"><?= h(strtoupper(substr($authUser->name, 0, 1))) ?></div>
                    <div class="overflow-hidden">
                        <div class="fw-semibold small text-truncate" style="color: var(--sk-text-primary);"><?= h($authUser->name) ?></div>
                        <div class="text-muted text-truncate" style="font-size: 0.74rem;">
                            <?= $authUser->isAdmin() ? 'Administrator' : ($authUser->isWorkshop() ? 'Workshop Staff' : 'Vehicle Owner') ?>
                        </div>
                    </div>
                </div>
                <form method="post" action="<?= $this->Url->build(['controller' => 'Users', 'action' => 'logout']) ?>">
                    <input type="hidden" name="_csrfToken" value="<?= h($csrfToken) ?>">
                    <button type="submit" class="btn sk-btn-tonal btn-sm w-100">
                        <i class="bi bi-box-arrow-right me-1"></i>Sign Out
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </aside>

    <div class="app-main">
        <header class="app-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="sk-icon-btn d-lg-none" id="sidebarToggle" type="button" aria-label="Toggle navigation">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h1 class="topbar-title"><?= h($this->fetch('page_title') ?: $this->fetch('title')) ?></h1>
            </div>
            <?php if ($authUser): ?>
                <div class="d-flex align-items-center gap-2">
                    <?= $this->element('theme_toggle') ?>
                    <?php if ($authUser->isWorkshop() && $authUser->workshop): ?>
                        <span class="badge text-bg-light border d-none d-md-inline-flex align-items-center gap-1">
                            <i class="bi bi-geo-alt"></i><?= h($authUser->workshop->name) ?>
                        </span>
                    <?php endif; ?>
                    <div class="dropdown">
                        <button class="btn sk-btn-tonal btn-sm dropdown-toggle d-inline-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="badge <?= $authUser->isAdmin() ? 'text-bg-danger' : ($authUser->isWorkshop() ? 'text-bg-dark' : 'text-bg-primary') ?>">
                                <?= h(ucfirst($authUser->currentView())) ?><?= $authUser->switchViews() ? ' view' : '' ?>
                            </span>
                            <span class="d-none d-sm-inline"><?= h($authUser->name) ?></span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li class="px-3 py-2">
                                <div class="fw-semibold small"><?= h($authUser->name) ?></div>
                                <div class="text-muted" style="font-size: 0.76rem;"><?= h($authUser->email) ?></div>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="<?= $this->Url->build(['controller' => 'Dashboard', 'action' => 'index']) ?>">
                                    <i class="bi bi-grid-1x2 me-2"></i>Dashboard
                                </a>
                            </li>
                              <li>
                                <a class="dropdown-item" href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'profile']) ?>">
                                    <i class="bi bi-person me-2"></i>My Profile
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="<?= $this->Url->build(['controller' => 'Reports', 'action' => 'index']) ?>">
                                    <i class="bi bi-bar-chart-line me-2"></i>Reports &amp; PDF
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="post" action="<?= $this->Url->build(['controller' => 'Users', 'action' => 'logout']) ?>">
                                    <input type="hidden" name="_csrfToken" value="<?= h($csrfToken) ?>">
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i>Sign Out
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>
        </header>

        <main class="app-content">
            <?= $this->Flash->render() ?>
            <?= $this->fetch('content') ?>
        </main>

        <footer class="app-footer">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                <div>&copy; <?= date('Y') ?> <strong style="color: var(--sk-text-secondary);">ServisKu</strong> &mdash; Car Service &amp; Maintenance Management System</div>
                <div>IMS566 Group Project &bull; CakePHP 5 &bull; PHP <?= PHP_VERSION ?></div>
            </div>
        </footer>
    </div>
</div>

<div class="sidebar-backdrop d-lg-none" id="sidebarBackdrop"></div>

<!-- Apple-Inspired Confirmation Modal (replaces native browser confirm) -->
<div class="modal fade" id="skConfirmModal" tabindex="-1" aria-labelledby="skConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header border-0 pb-1">
                <h5 class="modal-title fw-semibold fs-6" id="skConfirmModalLabel">Confirm Action</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-2 pb-3" id="skConfirmModalMessage">
                Are you sure you want to proceed?
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn sk-btn-tonal btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger btn-sm" id="skConfirmModalOk">Delete</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<?= $this->Html->script('servisku') ?>
<?= $this->fetch('scriptBottom') ?>
</body>
</html>
