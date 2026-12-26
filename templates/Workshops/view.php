<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Workshop $workshop
 */
$this->assign('title', $workshop->name);
$this->assign('page_title', 'Workshop Details');
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <a href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-sm sk-btn-tonal"><i class="bi bi-arrow-left me-1"></i>Back to Workshops</a>
    <a href="<?= $this->Url->build(['action' => 'edit', $workshop->id]) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil me-1"></i>Edit Workshop</a>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header"><?= h($workshop->name) ?></div>
            <div class="card-body small">
                <p class="mb-3"><?= $workshop->is_authorised ? '<span class="badge text-bg-success">Authorised 3S Centre</span>' : '<span class="badge text-bg-secondary">Independent Workshop</span>' ?></p>
                <dl class="row mb-0 gy-2">
                    <dt class="col-4 text-muted fw-medium">Address</dt>
                    <dd class="col-8 mb-0"><?= h($workshop->address ?: '—') ?>, <?= h($workshop->postcode) ?> <?= h($workshop->city) ?>, <?= h($workshop->state) ?></dd>
                    <dt class="col-4 text-muted fw-medium">Phone</dt>
                    <dd class="col-8 mb-0"><?= h($workshop->phone ?: '—') ?></dd>
                    <dt class="col-4 text-muted fw-medium">Email</dt>
                    <dd class="col-8 mb-0"><?= h($workshop->email ?: '—') ?></dd>
                    <dt class="col-4 text-muted fw-medium">Hours</dt>
                    <dd class="col-8 mb-0"><?= h($workshop->operating_hours ?: '—') ?></dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Assigned Workshop Staff</span>
                <span class="badge text-bg-light border tabular-nums"><?= count($workshop->users) ?></span>
            </div>
            <div class="list-group list-group-flush">
                <?php if (empty($workshop->users)): ?>
                    <div class="sk-empty-state">
                        <div class="sk-empty-icon"><i class="bi bi-people"></i></div>
                        <div class="small text-muted">No staff assigned to this workshop.</div>
                    </div>
                <?php else: ?>
                    <?php foreach ($workshop->users as $st): ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold"><?= h($st->name) ?></div>
                                <div class="small text-muted"><?= h($st->email) ?> &bull; <?= h($st->phone ?: '—') ?></div>
                            </div>
                            <span class="badge text-bg-dark">Workshop Staff</span>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
