<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Response;

class RemindersController extends AppController
{
    public function index(): void
    {
        $query = $this->Reminders->find()
            ->contain(['Vehicles']);

        if ($this->request->getQuery('filter') === 'overdue') {
            $query = $this->Reminders->find('overdue');
            $query->contain(['Vehicles']);
        }

        $reminders = $this->paginate($query);
        $this->set(compact('reminders'));
    }

    public function add(): ?Response
    {
        $reminder = $this->Reminders->newEmptyEntity();

        if ($this->request->is('post')) {
            $reminder = $this->Reminders->patchEntity($reminder, $this->request->getData());
            if ($this->Reminders->save($reminder)) {
                $this->Flash->success(__('The reminder has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The reminder could not be saved. Please, try again.'));
        }

        $vehicles = $this->Reminders->Vehicles->find('list', [
            'keyField' => 'id',
            'valueField' => 'plate',
            'limit' => 200,
        ]);

        $this->set(compact('reminder', 'vehicles'));

        return null;
    }

    public function edit(?string $id = null): ?Response
    {
        $reminder = $this->Reminders->get($id, contain: []);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $reminder = $this->Reminders->patchEntity($reminder, $this->request->getData());
            if ($this->Reminders->save($reminder)) {
                $this->Flash->success(__('The reminder has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The reminder could not be saved. Please, try again.'));
        }

        $vehicles = $this->Reminders->Vehicles->find('list', [
            'keyField' => 'id',
            'valueField' => 'plate',
            'limit' => 200,
        ]);

        $this->set(compact('reminder', 'vehicles'));

        return null;
    }

    public function delete(?string $id = null): Response
    {
        $this->request->allowMethod(['post', 'delete']);
        $reminder = $this->Reminders->get($id);

        if ($this->Reminders->delete($reminder)) {
            $this->Flash->success(__('The reminder has been deleted.'));
        } else {
            $this->Flash->error(__('The reminder could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
