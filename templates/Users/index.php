<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User[] $users
 */
$this->assign('title', 'Users');
$this->assign('page_title', 'User Management');
$csrfToken = (string) $this->request->getAttribute('csrfToken');
?>
<div class="sk-page-header">
    <div>
        <div class="sk-eyebrow">Administration</div>
        <h2 class="sk-page-title">System Users</h2>
        <p class="sk-page-subtitle">Manage Vehicle Owners, Workshop Staff (assigned to a workshop), and System Admins.</p>
    </div>
    <a href="<?= $this->Url->build(['action' => 'add']) ?>" class="btn btn-primary"><i class="bi bi-person-plus me-1"></i>Add User</a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="get" action="<?= $this->Url->build(['action' => 'index']) ?>" class="row g-3 align-items-end">
        <?php foreach (['per_page', 'sort', 'direction'] as $key): ?>
            <?php if (is_string($this->getRequest()->getQuery($key))): ?>
                <input type="hidden" name="<?= $key ?>" value="<?= h($this->getRequest()->getQuery($key)) ?>">
            <?php endif; ?>
        <?php endforeach; ?>
            <div class="col-md-6">
                <label class="form-label">Search</label>
                <input type="text" name="q" class="form-control" value="<?= h($search) ?>" placeholder="Name, email, or phone...">
            </div>
            <div class="col-md-3">
                <label class="form-label">Role</label>
                <select name="role" class="form-select">
                    <option value="">All Roles</option>
                    <option value="owner" <?= $role === 'owner' ? 'selected' : '' ?>>Owner</option>
                    <option value="workshop" <?= $role === 'workshop' ? 'selected' : '' ?>>Workshop Staff</option>
                    <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>Admin</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-dark flex-grow-1"><i class="bi bi-funnel me-1"></i>Filter</button>
                <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn sk-btn-tonal">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('name', 'Name') ?></th>
                    <th><?= $this->Paginator->sort('email', 'Email') ?> &amp; <?= $this->Paginator->sort('phone', 'Phone') ?></th>
                    <th><?= $this->Paginator->sort('role', 'Role') ?></th>
                    <th><?= $this->Paginator->sort('Workshops.name', 'Assigned Workshop') ?></th>
                    <th class="text-center"><?= $this->Paginator->sort('vehicle_count', 'Vehicles', ['direction' => 'desc']) ?></th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($users->count() === 0): ?>
                <tr>
                    <td colspan="6">
                        <div class="sk-empty-state">
                            <div class="sk-empty-icon"><i class="bi bi-people"></i></div>
                            <div class="fw-medium">No users found</div>
                        </div>
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td class="fw-semibold"><?= h($u->name) ?></td>
                        <td class="small">
                            <div><?= h($u->email) ?></div>
                            <div class="text-muted"><?= h($u->phone ?: '—') ?></div>
                        </td>
                        <td>
                            <span class="badge <?= $u->role === 'admin' ? 'text-bg-danger' : ($u->role === 'workshop' ? 'text-bg-dark' : 'text-bg-primary') ?>">
                                <?= h(ucfirst($u->role)) ?>
                            </span>
                            <?php if ($u->role !== 'workshop' && $u->workshop_id !== null): ?>
                                <span class="badge text-bg-dark" title="Also works at a workshop">+ Workshop</span>
                            <?php endif; ?>
                            <?php if ($u->role !== 'owner' && $u->is_owner): ?>
                                <span class="badge text-bg-primary" title="Also a vehicle owner">+ Owner</span>
                            <?php endif; ?>
                        </td>
                        <td class="small text-muted"><?= h($u->workshop?->name ?? '—') ?></td>
                        <td class="text-center"><span class="badge text-bg-light border tabular-nums"><?= (int) ($vehicleCounts[$u->id] ?? 0) ?></span></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= $this->Url->build(['action' => 'edit', $u->id]) ?>" class="sk-icon-btn sk-icon-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                            <?php if ((int) $u->id !== (int) $authUser->id): ?>
                                <form method="post" action="<?= $this->Url->build(['action' => 'delete', $u->id]) ?>" class="d-inline" data-confirm="Delete user <?= h($u->name) ?>?">
                                    <input type="hidden" name="_csrfToken" value="<?= h($csrfToken) ?>">
                                    <button type="submit" class="sk-icon-btn sk-icon-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?= $this->element('pagination') ?>
</div>
