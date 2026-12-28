<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\User;
use Authentication\Authenticator\UnauthenticatedException;
use Cake\Controller\Controller;
use Cake\Event\EventInterface;
use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Response;
use Dompdf\Dompdf;
use Dompdf\Options;

/**
 * Parent of every ServisKu controller.
 *
 * Code that all modules need (who is signed in, which role may enter)
 * lives here once, so the other controllers stay short.
 *
 * @property \Authentication\Controller\Component\AuthenticationComponent $Authentication
 */
class AppController extends Controller
{
    /**
     * The signed-in user, loaded from the database once per request.
     */
    private ?User $signedInUser = null;

    /**
     * Load the components used by every controller.
     *
     * The Authentication component also sends guests to the login page.
     *
     * @return void
     */
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('Flash');
        $this->loadComponent('Authentication.Authentication');
    }

    /**
     * Sign out a session whose account was deleted by an admin.
     *
     * @param \Cake\Event\EventInterface<\Cake\Controller\Controller> $event The beforeFilter event.
     * @return void
     */
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        if ($this->request->getAttribute('identity') && $this->currentUser() === null) {
            $this->Authentication->logout();
        }
    }

    /**
     * Make the signed-in user available in every template as $authUser.
     *
     * @param \Cake\Event\EventInterface<\Cake\Controller\Controller> $event The beforeRender event.
     * @return void
     */
    public function beforeRender(EventInterface $event): void
    {
        parent::beforeRender($event);

        $this->set('authUser', $this->currentUser());
    }

    /**
     * Get the signed-in user, or null for a guest.
     *
     * The row is read from the database instead of the session, so a role or
     * workshop changed by an admin takes effect on the very next page.
     *
     * @return \App\Model\Entity\User|null
     */
    protected function currentUser(): ?User
    {
        $identity = $this->request->getAttribute('identity');
        if (!$identity) {
            return null;
        }

        if ($this->signedInUser === null) {
            /** @var \App\Model\Entity\User|null $user */
            $user = $this->fetchTable('Users')->find()
                ->contain(['Workshops'])
                ->where(['Users.id' => $identity->getIdentifier()])
                ->first();
            // The switch in the menu saves the chosen view in the session.
            $user?->useView($this->request->getSession()->read('ActiveView'));
            $this->signedInUser = $user;
        }

        return $this->signedInUser;
    }

    /**
     * Get the signed-in user, or stop the request if nobody is signed in.
     *
     * @return \App\Model\Entity\User
     * @throws \Authentication\Authenticator\UnauthenticatedException Guests are redirected to the login page.
     */
    protected function requireUser(): User
    {
        $user = $this->currentUser();
        if ($user === null) {
            throw new UnauthenticatedException('Please sign in to continue.');
        }

        return $user;
    }

    /**
     * Allow only the given roles into a page.
     *
     * The view in use now is checked, so staff in Owner view are treated as an owner.
     *
     * @param array<string> $allowedRoles Any of 'owner', 'workshop' and 'admin'.
     * @return \App\Model\Entity\User
     * @throws \Cake\Http\Exception\ForbiddenException When the role is not allowed (error 403).
     */
    protected function requireRole(array $allowedRoles): User
    {
        $user = $this->requireUser();
        if (!in_array($user->currentView(), $allowedRoles, true)) {
            throw new ForbiddenException('Access denied. Your role does not have permission to open this page.');
        }

        return $user;
    }

    /**
     * Read one search or filter value from the URL, for example ?q=VKB.
     *
     * @param string $name Name of the query parameter.
     * @return string The trimmed value, or an empty string when it is missing.
     */
    protected function queryText(string $name): string
    {
        $value = $this->request->getQuery($name, '');

        return is_string($value) ? trim($value) : '';
    }

    /**
     * Count the rows of a table for each parent id, for example service cards per vehicle.
     *
     * @param string $table Table to count, for example 'ServiceRecords'.
     * @param string $column Foreign key to group by, for example 'vehicle_id'.
     * @return array<int, int> Parent id => number of rows.
     */
    protected function countRowsBy(string $table, string $column): array
    {
        $query = $this->fetchTable($table)->find();
        $rows = $query
            ->select(['parent_id' => $column, 'total' => $query->func()->count('*')])
            ->where([$column . ' IS NOT' => null])
            ->groupBy([$column])
            ->disableHydration()
            ->all();

        $counts = [];
        foreach ($rows as $row) {
            $counts[(int)$row['parent_id']] = (int)$row['total'];
        }

        return $counts;
    }

    /**
     * Turn a template into a PDF with Dompdf.
     *
     * Set the template variables with $this->set() before calling this.
     *
     * @param string $template Template path, for example '/Pdf/service_invoice'.
     * @param string $filename Name of the PDF file.
     * @param string $orientation 'portrait' or 'landscape'.
     * @param bool $download True to download the file, false to open it in the browser.
     * @return \Cake\Http\Response
     */
    protected function pdfResponse(
        string $template,
        string $filename,
        string $orientation,
        bool $download = false,
    ): Response {
        // The PDF templates are complete HTML pages, so the normal layout is switched off.
        $this->viewBuilder()->disableAutoLayout();
        $html = (string)$this->render($template)->getBody();

        $dompdf = new Dompdf(new Options(['defaultFont' => 'DejaVu Sans']));
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', $orientation);
        $dompdf->render();

        $disposition = $download ? 'attachment' : 'inline';

        return $this->response
            ->withType('pdf')
            ->withHeader('Content-Disposition', $disposition . '; filename="' . $filename . '"')
            ->withStringBody((string)$dompdf->output());
    }

    /**
     * Read the list size. Zero means all matching records.
     *
     * @return int
     */
    protected function listSize(): int
    {
        $size = $this->queryText('per_page');

        return match ($size) {
            'all' => 0,
            '25', '50', '100' => (int)$size,
            default => 10,
        };
    }
}
