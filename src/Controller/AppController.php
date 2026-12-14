<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\User;
use Cake\Controller\Controller;
use Cake\Event\EventInterface;
use Cake\Http\Exception\ForbiddenException;

class AppController extends Controller
{
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('Flash');
        $this->loadComponent('Authentication.Authentication');
    }

    public function beforeRender(EventInterface $event): void
    {
        parent::beforeRender($event);

        $this->set('authUser', $this->currentUser());
    }

    protected function currentUser(): ?User
    {
        $identity = $this->request->getAttribute('identity');
        if (!$identity) {
            return null;
        }

        $data = $identity->getOriginalData();
        if ($data instanceof User) {
            return $data;
        }

        $id = (int) $identity->getIdentifier();
        if ($id <= 0) {
            return null;
        }

        /** @var \App\Model\Table\UsersTable $usersTable */
        $usersTable = $this->fetchTable('Users');

        return $usersTable->find()
            ->contain(['Workshops'])
            ->where(['Users.id' => $id])
            ->first();
    }

    protected function requireRole(array $allowedRoles): User
    {
        $user = $this->currentUser();
        if (!$user || !in_array($user->role, $allowedRoles, true)) {
            throw new ForbiddenException('Access denied. Your role does not have permission to access this module.');
        }

        return $user;
    }
}
