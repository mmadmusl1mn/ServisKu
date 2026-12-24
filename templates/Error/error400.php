<?php
/**
 * Page for errors caused by the request: 403 (not allowed) and 404 (not found).
 *
 * @var \App\View\AppView $this
 * @var string $message
 * @var string $url
 * @var int $code
 */
use Cake\Core\Configure;

$this->setLayout('error');
$this->assign('title', $code === 403 ? 'Access Denied' : 'Page Not Found');

// Developers get the detailed CakePHP page, except for 403, which is normal behaviour.
if (Configure::read('debug') && $code !== 403) {
    $this->setLayout('dev_error');
    $this->assign('title', $message);
    $this->assign('templateName', 'error400.php');
    $this->start('file');
    echo $this->element('auto_table_warning');
    $this->end();
}
?>
<?php if ($code === 403): ?>
    <p class="error mb-0"><?= h($message) ?></p>
<?php else: ?>
    <p class="error mb-0">The page <strong><?= h($url) ?></strong> was not found.</p>
<?php endif; ?>
