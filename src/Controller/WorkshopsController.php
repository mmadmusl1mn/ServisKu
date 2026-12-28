<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;
use Cake\Http\Response;

/**
 * @property \App\Model\Table\WorkshopsTable $Workshops
 */
class WorkshopsController extends AppController
{
    /**
     * @inheritDoc
     */
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);
        $this->requireRole(['admin']);
    }

    /**
     * List matching workshops.
     *
     * @return void
     */
    public function index(): void
    {
        $search = trim((string)$this->request->getQuery('q', ''));
        $authorised = trim((string)$this->request->getQuery('is_authorised', ''));

        $query = $this->Workshops->find();

        if ($search !== '') {
            $query->where([
                'OR' => [
                    'name LIKE' => "%{$search}%",
                    'city LIKE' => "%{$search}%",
                    'state LIKE' => "%{$search}%",
                ],
            ]);
        }

        if ($authorised === '1' || $authorised === '0') {
            $query->where(['is_authorised' => $authorised === '1']);
        }

        // Let the database count these too, so the count columns can be sorted.
        $query->selectAlso([
            'staff_count' => $this->fetchTable('Users')->find()
                ->select(['total' => 'COUNT(*)'])
                ->where(['Users.workshop_id = Workshops.id']),
            'service_count' => $this->fetchTable('ServiceRecords')->find()
                ->select(['total' => 'COUNT(*)'])
                ->where(['ServiceRecords.workshop_id = Workshops.id']),
        ]);

        // The user can sort by clicking a column title. Only the columns listed here are allowed.
        // "order" is used first when the page opens, and for rows with the same value.
        $pageSize = $this->listSize() ?: max(1, $query->count());
        $workshops = $this->paginate($query, [
            'limit' => $pageSize,
            'maxLimit' => $pageSize,
            'allowedParameters' => ['sort', 'direction', 'page'],
            'order' => ['Workshops.name' => 'ASC'],
            'sortableFields' => [
                'name',
                'city',
                'phone',
                'is_authorised',
                'staff_count',
                'service_count',
            ],
        ]);

        $staffCounts = [];
        foreach (
            $this->fetchTable('Users')->find()
                ->select([
                    'workshop_id',
                    'cnt' => $this->fetchTable('Users')->find()->func()->count('*'),
                ])
                ->where(['workshop_id IS NOT' => null])
                ->groupBy(['workshop_id'])
                ->all() as $row
        ) {
            $staffCounts[(int)$row->workshop_id] = (int)$row->cnt;
        }
        $serviceCounts = [];
        foreach (
            $this->fetchTable('ServiceRecords')->find()
                ->select([
                    'workshop_id',
                    'cnt' => $this->fetchTable('ServiceRecords')->find()->func()->count('*'),
                ])
                ->where(['workshop_id IS NOT' => null])
                ->groupBy(['workshop_id'])
                ->all() as $row
        ) {
            $serviceCounts[(int)$row->workshop_id] = (int)$row->cnt;
        }

        $this->set(compact('workshops', 'staffCounts', 'serviceCounts', 'search', 'authorised'));
    }

    /**
     * Show the workshop and its recent service records.
     *
     * @param int $id The workshop ID.
     * @return void
     */
    public function view(int $id): void
    {
        $workshop = $this->Workshops->get($id, contain: [
            'Users',
            'ServiceRecords' => fn($q) => $q->contain(['Vehicles', 'ServiceTypes'])
                ->orderBy(['ServiceRecords.service_date' => 'DESC'])
                ->limit(10),
        ]);

        $this->set(compact('workshop'));
    }

    /**
     * Add a workshop.
     *
     * @return \Cake\Http\Response|null
     */
    public function add(): ?Response
    {
        $workshop = $this->Workshops->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $data['is_authorised'] = !empty($data['is_authorised']);
            $workshop = $this->Workshops->patchEntity($workshop, $data);

            if ($this->Workshops->save($workshop)) {
                $this->Flash->success("Workshop \"{$workshop->name}\" created.");

                return $this->redirect(['action' => 'view', $workshop->id]);
            }
            $this->Flash->error('Could not save workshop.');
        }

        $this->set(compact('workshop'));

        return null;
    }

    /**
     * Edit a workshop.
     *
     * @param int $id The workshop ID.
     * @return \Cake\Http\Response|null
     */
    public function edit(int $id): ?Response
    {
        $workshop = $this->Workshops->get($id);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            $data['is_authorised'] = !empty($data['is_authorised']);
            $workshop = $this->Workshops->patchEntity($workshop, $data);

            if ($this->Workshops->save($workshop)) {
                $this->Flash->success("Workshop \"{$workshop->name}\" updated.");

                return $this->redirect(['action' => 'view', $workshop->id]);
            }
            $this->Flash->error('Could not update workshop.');
        }

        $this->set(compact('workshop'));

        return null;
    }

    /**
     * Delete a workshop.
     *
     * @param int $id The workshop ID.
     * @return \Cake\Http\Response
     */
    public function delete(int $id): Response
    {
        $this->request->allowMethod(['post', 'delete']);
        $workshop = $this->Workshops->get($id);
        $name = $workshop->name;

        // Old service cards and staff still need this workshop, so do not delete it.
        $hasStaff = $this->Workshops->Users->exists(['workshop_id' => $id]);
        $hasServiceCards = $this->Workshops->ServiceRecords->exists(['workshop_id' => $id]);
        if ($hasStaff || $hasServiceCards) {
            $this->Flash->error("Cannot delete \"{$name}\" because it has staff or service cards.");

            return $this->redirect(['action' => 'index']);
        }

        $this->Workshops->delete($workshop);
        $this->Flash->success("Workshop \"{$name}\" deleted.");

        return $this->redirect(['action' => 'index']);
    }
}
