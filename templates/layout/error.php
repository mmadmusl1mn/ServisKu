<?php
/**
 * @var \App\View\AppView $this
 */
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
<div class="login-wrapper">
    <div class="sk-theme-corner"><?= $this->element('theme_toggle') ?></div>
    <div class="login-card">
        <div class="login-header">
            <div class="login-logo"><i class="bi bi-exclamation-triangle"></i></div>
            <h1 class="h4 fw-bold mb-1"><?= h($this->fetch('title') ?: 'Something went wrong') ?></h1>
        </div>
        <div class="login-body text-center">
            <?= $this->Flash->render() ?>
            <div class="text-muted small mb-4">
                <?= $this->fetch('content') ?>
            </div>
            <div class="d-flex justify-content-center gap-2">
                <a href="javascript:history.back()" class="btn sk-btn-tonal">
                    <i class="bi bi-arrow-left me-1"></i>Go Back
                </a>
                <a href="<?= $this->Url->build('/') ?>" class="btn btn-primary">
                    <i class="bi bi-house me-1"></i>Dashboard
                </a>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
