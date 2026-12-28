<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\Reminder;
use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Response;
use Cake\I18n\DateTime;
use Cake\ORM\Query\SelectQuery;

/**
 * Service reminders. Owners only manage reminders of their own cars.
 *
 * @property \App\Model\Table\RemindersTable $Reminders
 */
class RemindersController extends AppController
{
    /**
     * List reminders, with search by title or plate and a filter for late or soon.
     *
     * @return void
     */
    public function index(): void
    {
        $user = $this->requireUser();

        // SEMENTARA: acak semula due date
        foreach ($this->Reminders->find()->where(['Reminders.id >' => 5])->all() as $r) {
            $past = $r->due_date->format('Y-m-d') < date('Y-m-d');
            if ($r->status === 'done') {
                $days = -random_int(10, 200);
            } elseif ($past) {
                $days = -random_int(3, 55);
            } else {
                $days = random_int(5, 180);
            }
            $time = strtotime("{$days} days");
            if (date('w', $time) === '0') { // elak hari Ahad
                $time = strtotime($days > 0 ? '+1 day' : '-1 day', $time);
            }
            $this->Reminders->updateAll(['due_date' => date('Y-m-d', $time)], ['id' => $r->id]);
        }

        $query = $this->Reminders->find()
            ->contain(['Vehicles']);

        $search = $this->queryText('q');
        $filter = $this->queryText('filter');

        if ($filter === 'overdue') {
            $query->find('overdue');
        } elseif ($filter === 'soon') {
            $query->find('dueSoon');
        }

        if ($search !== '') {
            $query->where(['OR' => [
                'Reminders.title LIKE' => "%{$search}%",
                'Vehicles.plate LIKE' => "%{$search}%",
            ]]);
        }

        if ($user->isOwner()) {
            $query->where(['Vehicles.user_id' => $user->id]);
        }

        // The user can sort by clicking a column title. Only the columns listed here are allowed.
        // "order" is used first when the page opens, and for rows with the same value.
        $pageSize = $this->listSize() ?: max(1, $query->count());
        $reminders = $this->paginate($query, [
            'limit' => $pageSize,
            'maxLimit' => $pageSize,
            'allowedParameters' => ['sort', 'direction', 'page'],
            'order' => ['Reminders.status' => 'ASC', 'Reminders.due_date' => 'ASC', 'Reminders.id' => 'ASC'],
            'sortableFields' => [
                'title',
                'Vehicles.plate',
                'due_date',
                'due_mileage',
                'status',
            ],
        ]);
        $this->set(compact('reminders', 'search', 'filter'));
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
     * Mark a reminder as done and save the time it was completed.
     *
     * @param string|null $id Reminder id from the URL.
     * @return \Cake\Http\Response
     */
    public function markDone(?string $id = null): Response
    {
        $this->request->allowMethod(['post']);
        $reminder = $this->Reminders->get($id);
        $this->checkOwner($reminder);

        $reminder->status = 'done';
        $reminder->completed_at = DateTime::now();
        $this->Reminders->saveOrFail($reminder);
        $this->Flash->success(__('The reminder is marked as done.'));

        return $this->redirect(['action' => 'index']);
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
