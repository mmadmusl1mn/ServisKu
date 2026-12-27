<?php
/**
 * View switch: lets one account change between Admin, Workshop and Owner view.
 *
 * Usage: $this->element('view_switch')
 * The click is handled by UsersController::switchView().
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User|null $authUser
 */
use App\Model\Entity\User;

if (!$authUser || !$authUser->switchViews()) {
    return;
}

$icons = ['admin' => 'bi-shield-lock', 'workshop' => 'bi-wrench', 'owner' => 'bi-car-front'];
$available = $authUser->availableViews();
// Only admins can open the Users page, so staff are told to ask one.
$hint = $authUser->role === 'admin' ? 'Not active. Activate in Users > Edit.' : 'Not active. Ask an admin to activate it.';
?>
<form method="post" action="<?= $this->Url->build(['controller' => 'Users', 'action' => 'switchView']) ?>" class="sk-view-switch">
    <input type="hidden" name="_csrfToken" value="<?= h((string)$this->request->getAttribute('csrfToken')) ?>">
    <div class="sk-view-options" role="group" aria-label="Change view">
        <?php foreach ($authUser->switchViews() as $view): ?>
            <?php
            $isCurrent = $authUser->currentView() === $view;
            $isLocked = !in_array($view, $available, true);
            ?>
            <button type="submit" name="view" value="<?= h($view) ?>"
                    class="sk-view-btn <?= $isCurrent ? 'active' : '' ?>"
                    aria-pressed="<?= $isCurrent ? 'true' : 'false' ?>"
                    <?= $isLocked ? 'disabled data-hint="' . h($hint) . '"' : '' ?>>
                <i class="bi <?= $icons[$view] ?>" aria-hidden="true"></i><?= h(User::VIEWS[$view]) ?>
            </button>
        <?php endforeach; ?>
    </div>
</form>
