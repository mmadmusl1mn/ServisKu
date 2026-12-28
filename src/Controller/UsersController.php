<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\User;
use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\Event\EventInterface;
use Cake\Http\Exception\ForbiddenException;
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
            // Always start in the account's own role.
            $this->request->getSession()->delete('ActiveView');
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
        $this->request->getSession()->delete('ActiveView');
        $this->Flash->info('You have been logged out safely.');

        return $this->redirect(['controller' => 'Users', 'action' => 'login']);
    }

    /**
     * Change between the Admin, Workshop and Owner views of the same account.
     *
     * @return \Cake\Http\Response
     */
    public function switchView(): Response
    {
        $this->request->allowMethod(['post']);
        $user = $this->requireUser();
        $view = $this->request->getData('view');

        // Check again here, because a grey button can still be sent by hand.
        if (!is_string($view) || !in_array($view, $user->availableViews(), true)) {
            throw new ForbiddenException('Your account is not set up for this view.');
        }

        $this->request->getSession()->write('ActiveView', $view);
        $this->Flash->success('You are now in ' . User::VIEWS[$view] . ' view.');

        return $this->redirect(['controller' => 'Dashboard', 'action' => 'index']);
    }

    /**
     * Let the signed-in user see their own details and change their phone number.
     *
     * Only the phone number is saved, so nobody can change their own role here.
     *
     * @return \Cake\Http\Response|null
     */
    public function profile(): ?Response
    {
        $user = $this->requireUser();

        if ($this->request->is('post')) {
            $phone = trim((string)$this->request->getData('phone'));
            $user = $this->Users->patchEntity($user, ['phone' => $phone ?: null]);

            if ($this->Users->save($user)) {
                $this->Flash->success('Your phone number has been updated.');

                return $this->redirect(['action' => 'profile']);
            }

            $this->Flash->error('Could not save your phone number. Please check the form.');
        }

        $this->set(compact('user'));

        return null;
    }

    /**
     * Change the signed-in user's own password. The current password must be correct.
     *
     * @return \Cake\Http\Response
     */
    public function changePassword(): Response
    {
        $this->request->allowMethod(['post']);
        $user = $this->requireUser();

        $current = (string)$this->request->getData('current_password');
        $new = (string)$this->request->getData('new_password');
        $repeat = (string)$this->request->getData('repeat_password');

        if (!(new DefaultPasswordHasher())->check($current, $user->password)) {
            $this->Flash->error('Your current password is wrong.');
        } elseif (strlen($new) < 8) {
            $this->Flash->error('The new password must be at least 8 characters.');
        } elseif ($new !== $repeat) {
            $this->Flash->error('The new passwords do not match.');
        } else {
            // The User entity hashes the password, so plain text is never saved.
            $user = $this->Users->patchEntity($user, ['password' => $new]);
            if ($this->Users->save($user)) {
                $this->Flash->success('Your password has been changed.');
            } else {
                $this->Flash->error('Could not change your password.');
            }
        }

        return $this->redirect(['action' => 'profile']);
    }

    /**
     * Admin: list accounts, with search, role filter and page numbers.
     *
     * @return void
     */
    public function index(): void
    {
        $this->requireRole(['admin']);

        $search = $this->queryText('q');
        $role = $this->queryText('role');

        $query = $this->Users->find()
            ->contain(['Workshops']);

        if ($search !== '') {
            $query->where([
                'OR' => [
                    'Users.name LIKE' => "%{$search}%",
                    'Users.email LIKE' => "%{$search}%",
                    'Users.phone LIKE' => "%{$search}%",
                ],
            ]);
        }

        if ($role === 'owner') {
            // Includes staff and admins who are also vehicle owners.
            $query->find('vehicleOwners');
        } elseif ($role === 'workshop') {
            // Includes owners and admins who also work at a workshop.
            $query->where([
                'OR' => [
                    'Users.role' => 'workshop',
                    'Users.workshop_id IS NOT' => null,
                ],
            ]);
        } elseif ($role === 'admin') {
            $query->where(['Users.role' => 'admin']);
        }

        // Let the database count these too, so the count columns can be sorted.
        $query->selectAlso([
            'vehicle_count' => $this->fetchTable('Vehicles')->find()
                ->select(['total' => 'COUNT(*)'])
                ->where(['Vehicles.user_id = Users.id']),
        ]);

        // The user can sort by clicking a column title. Only the columns listed here are allowed.
        // "order" is used first when the page opens, and for rows with the same value.
        $pageSize = $this->listSize() ?: max(1, $query->count());
        $users = $this->paginate($query, [
            'limit' => $pageSize,
            'maxLimit' => $pageSize,
            'allowedParameters' => ['sort', 'direction', 'page'],
            'order' => ['Users.role' => 'ASC', 'Users.name' => 'ASC'],
            'sortableFields' => [
                'name',
                'email',
                'phone',
                'role',
                'Workshops.name',
                'vehicle_count',
            ],
        ]);
        $vehicleCounts = $this->countRowsBy('Vehicles', 'user_id');

        $this->set(compact('users', 'vehicleCounts', 'search', 'role'));
    }

    /**
     * Show the empty form (GET) or save a new account (POST).
     *
     * @return \Cake\Http\Response|null
     */
    public function add(): ?Response
    {
        $this->requireRole(['admin']);

        $user = $this->Users->newEmptyEntity();
        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $role = (string)($data['role'] ?? 'owner');
            if ($role === 'workshop' && empty($data['workshop_id'])) {
                $user->setError('workshop_id', ['Assigned workshop is required for Workshop Staff.']);
            } else {
                $data = $this->cleanAccess($data, $role);
                $user = $this->Users->patchEntity($user, $data);
                if ($this->Users->save($user)) {
                    $this->Flash->success('User account created.');

                    return $this->redirect(['action' => 'index']);
                }
            }
            $this->Flash->error('Could not create user. Please check the form.');
        }

        $workshops = $this->Users->Workshops->find('list')->orderBy(['Workshops.name' => 'ASC'])->toArray();
        $this->set(compact('user', 'workshops'));

        return null;
    }

    /**
     * Show the filled form (GET) or save the changes to an account (POST).
     *
     * @param int $id Id from the URL.
     * @return \Cake\Http\Response|null
     */
    public function edit(int $id): ?Response
    {
        $authUser = $this->requireRole(['admin']);
        $user = $this->Users->get($id);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            $role = (string)($data['role'] ?? $user->role);
            $access = $this->cleanAccess($data, $role);
            $staysOwner = $role === 'owner' || $access['is_owner'];

            if ((int)$user->id === (int)$authUser->id && $role !== 'admin') {
                $this->Flash->error('You cannot demote your own active admin account.');
            } elseif ($role === 'workshop' && empty($data['workshop_id'])) {
                $user->setError('workshop_id', ['Assigned workshop is required for Workshop Staff.']);
                $this->Flash->error('Please select a workshop for Workshop Staff.');
            } elseif (!$staysOwner && $this->Users->Vehicles->exists(['user_id' => $id])) {
                $user->setError('is_owner', ['This user still has registered vehicles, so owner access must stay on.']);
                $this->Flash->error('Could not update user. Please check the form.');
            } else {
                $data = $access;
                if (empty($data['password'])) {
                    unset($data['password']);
                }
                $user = $this->Users->patchEntity($user, $data);
                if ($this->Users->save($user)) {
                    $this->Flash->success('User account updated.');

                    return $this->redirect(['action' => 'index']);
                }
                $this->Flash->error('Could not update user. Please check the form.');
            }
        }

        $workshops = $this->Users->Workshops->find('list')->orderBy(['Workshops.name' => 'ASC'])->toArray();
        $this->set(compact('user', 'workshops'));

        return null;
    }

    /**
     * Prepare the settings that give an account a second view.
     *
     * Staff must have a workshop. For owners and admins it is optional.
     *
     * @param array<string, mixed> $data Form data.
     * @param string $role Role chosen in the form.
     * @return array<string, mixed>
     */
    private function cleanAccess(array $data, string $role): array
    {
        $workshopId = (int)($data['workshop_id'] ?? 0);
        $data['workshop_id'] = $workshopId > 0 ? $workshopId : null;
        // The role "owner" already has the Owner view, so the tick is only for staff and admins.
        $data['is_owner'] = $role !== 'owner' && !empty($data['is_owner']);

        return $data;
    }

    /**
     * Admin: delete an account that has no vehicles.
     *
     * Deleting an owner would also delete their vehicles and service history, so it is refused.
     *
     * @param int $id Id from the URL.
     * @return \Cake\Http\Response
     */
    public function delete(int $id): Response
    {
        $this->request->allowMethod(['post', 'delete']);
        $authUser = $this->requireRole(['admin']);

        if ($id === (int)$authUser->id) {
            $this->Flash->error('You cannot delete your own account.');

            return $this->redirect(['action' => 'index']);
        }

        if ($this->Users->Vehicles->exists(['user_id' => $id])) {
            $this->Flash->error('Cannot delete this owner because they still have registered vehicles.');

            return $this->redirect(['action' => 'index']);
        }

        $this->Users->deleteOrFail($this->Users->get($id));
        $this->Flash->success('User account deleted.');

        return $this->redirect(['action' => 'index']);
    }
}
