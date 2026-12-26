<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;
use Cake\Http\Response;

/**
 * Login, registration and logout, plus the admin module for accounts.
 *
 * @property \App\Model\Table\UsersTable $Users
 */
class UsersController extends AppController
{
    /**
     * Guests may open only the login and register pages.
     *
     * @param \Cake\Event\EventInterface<\Cake\Controller\Controller> $event The beforeFilter event.
     * @return void
     */
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        $this->Authentication->addUnauthenticatedActions(['login', 'register']);
    }

    /**
     * Sign in with email and password.
     *
     * @return \Cake\Http\Response|null
     */
    public function login(): ?Response
    {
        $this->request->allowMethod(['get', 'post']);
        $this->viewBuilder()->setLayout('auth');

        $result = $this->Authentication->getResult();
        if ($result && $result->isValid()) {
            $user = $this->currentUser();
            $this->Flash->success('Welcome back, ' . ($user->name ?? 'User') . '!');

            // Go back to the page the user wanted. getLoginRedirect() ignores addresses of other websites.
            $target = $this->Authentication->getLoginRedirect() ?? ['controller' => 'Dashboard', 'action' => 'index'];

            return $this->redirect($target);
        }

        if ($this->request->is('post')) {
            $this->Flash->error('Invalid email address or password.');
        }

        return null;
    }

    /**
     * Let a vehicle owner create their own account.
     *
     * The role is always 'owner': a visitor can never register as staff or admin.
     *
     * @return \Cake\Http\Response|null
     */
    public function register(): ?Response
    {
        $this->request->allowMethod(['get', 'post']);
        $this->viewBuilder()->setLayout('auth');

        if ($this->Authentication->getResult()?->isValid()) {
            return $this->redirect(['controller' => 'Dashboard', 'action' => 'index']);
        }

        $user = $this->Users->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            if (($data['password'] ?? '') !== ($data['password_confirmation'] ?? '')) {
                $user->setError('password_confirmation', ['Password confirmation does not match.']);
            } else {
                $user = $this->Users->patchEntity($user, [
                    'name' => trim((string)($data['name'] ?? '')),
                    'email' => trim((string)($data['email'] ?? '')),
                    'phone' => trim((string)($data['phone'] ?? '')) ?: null,
                    'password' => (string)($data['password'] ?? ''),
                    'role' => 'owner',
                    'workshop_id' => null,
                ]);

                if ($this->Users->save($user)) {
                    $this->Authentication->setIdentity($user);
                    $this->Flash->success('Owner account created! Welcome to ServisKu, ' . $user->name . '.');

                    return $this->redirect(['controller' => 'Dashboard', 'action' => 'index']);
                }
            }

            $this->Flash->error('Please correct the errors below.');
        }

        $this->set(compact('user'));

        return null;
    }

    /**
     * Sign out. POST only, so a link on another site cannot sign the user out.
     *
     * @return \Cake\Http\Response
     */
    public function logout(): Response
    {
        $this->request->allowMethod(['post']);
        $this->Authentication->logout();
        $this->Flash->info('You have been logged out safely.');

        return $this->redirect(['controller' => 'Users', 'action' => 'login']);
    }

  
}
