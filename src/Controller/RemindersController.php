<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\Reminder;
use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Response;
use Cake\ORM\Query\SelectQuery;

/**
 * Service reminders. Owners only manage reminders of their own cars.
 *
 * @property \App\Model\Table\RemindersTable $Reminders
 */
class RemindersController extends AppController
{
    /**
     * List reminders. The overdue filter shows only late ones.
     *
     * @return void
     */
    public function index(): void
    {
        $user = $this->requireUser();
        $query = $this->Reminders->find()
            ->contain(['Vehicles']);

        if ($this->request->getQuery('filter') === 'overdue') {
            $query = $this->Reminders->find('overdue');
            $query->contain(['Vehicles']);
        }

        if ($user->isOwner()) {
            $query->where(['Vehicles.user_id' => $user->id]);
        }

        $reminders = $this->paginate($query, ['limit' => 12]);
        $this->set(compact('reminders'));
    }

    /**
     * Show the empty form or save a new reminder.
     *
     * @return \Cake\Http\Response|null
     */
    public function add(): ?Response
    {
        $reminder = $this->Reminders->newEmptyEntity();

        if ($this->request->is('post')) {
            $reminder = $this->Reminders->patchEntity($reminder, $this->request->getData());
            $this->checkOwner($reminder);
            if ($this->Reminders->save($reminder)) {
                $this->Flash->success(__('The reminder has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The reminder could not be saved. Please, try again.'));
        }

        $vehicles = $this->vehicleList();

        $this->set(compact('reminder', 'vehicles'));

        return null;
    }

    /**
     * Show the filled form or save the changes.
     *
     * @param string|null $id Reminder id from the URL.
     * @return \Cake\Http\Response|null
     */
    public function edit(?string $id = null): ?Response
    {
        $reminder = $this->Reminders->get($id, contain: []);
        $this->checkOwner($reminder);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $reminder = $this->Reminders->patchEntity($reminder, $this->request->getData());
            $this->checkOwner($reminder);
            if ($this->Reminders->save($reminder)) {
                $this->Flash->success(__('The reminder has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The reminder could not be saved. Please, try again.'));
        }

        $vehicles = $this->vehicleList();

        $this->set(compact('reminder', 'vehicles'));

        return null;
    }

    /**
     * Delete a reminder.
     *
     * @param string|null $id Reminder id from the URL.
     * @return \Cake\Http\Response
     */
    public function delete(?string $id = null): Response
    {
        $this->request->allowMethod(['post', 'delete']);
        $reminder = $this->Reminders->get($id);
        $this->checkOwner($reminder);

        if ($this->Reminders->delete($reminder)) {
            $this->Flash->success(__('The reminder has been deleted.'));
        } else {
            $this->Flash->error(__('The reminder could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Cars for the dropdown list. Owners see only their own cars.
     *
     * @return \Cake\ORM\Query\SelectQuery
     */
    private function vehicleList(): SelectQuery
    {
        $user = $this->requireUser();
        $vehicles = $this->Reminders->Vehicles->find('list', keyField: 'id', valueField: 'plate')
            ->orderBy(['plate' => 'ASC']);

        if ($user->isOwner()) {
            $vehicles->where(['user_id' => $user->id]);
        }

        return $vehicles;
    }

    /**
     * Stop an owner from using a car that belongs to someone else.
     *
     * @param \App\Model\Entity\Reminder $reminder The reminder to check.
     * @return void
     */
    private function checkOwner(Reminder $reminder): void
    {
        $user = $this->requireUser();
        if (!$user->isOwner() || !$reminder->vehicle_id) {
            return;
        }

        if (!$this->Reminders->Vehicles->exists(['id' => $reminder->vehicle_id, 'user_id' => $user->id])) {
            throw new ForbiddenException('You can only manage reminders for your own vehicles.');
        }
    }
}
