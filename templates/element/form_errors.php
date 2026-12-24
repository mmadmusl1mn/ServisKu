<?php
/**
 * Red box listing every validation error of a form.
 *
 * Usage: $this->element('form_errors', ['errors' => $entity->getErrors()])
 *
 * @var \App\View\AppView $this
 * @var array<string, mixed> $errors
 */

// Errors of related rows (such as part lines) are nested, so collect them into one flat list.
$messages = [];
array_walk_recursive($errors, function (string $message) use (&$messages): void {
    $messages[$message] = $message;
});
if ($messages === []) {
    return;
}
?>
<div class="sk-flash sk-flash-danger small mb-4" role="alert">
    <span class="sk-flash-icon"><i class="bi bi-exclamation-lg"></i></span>
    <ul class="mb-0 ps-3 flex-grow-1">
        <?php foreach ($messages as $message): ?>
            <li><?= h($message) ?></li>
        <?php endforeach; ?>
    </ul>
</div>
