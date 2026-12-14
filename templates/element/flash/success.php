<?php
if (!isset($params['escape']) || $params['escape'] !== false) {
    $message = h($message);
}
?>
<div class="sk-flash sk-flash-success alert alert-dismissible fade show" role="alert">
    <span class="sk-flash-icon"><i class="bi bi-check-lg"></i></span>
    <span class="flex-grow-1"><?= $message ?></span>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
