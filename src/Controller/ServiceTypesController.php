<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;
use Cake\Http\Response;

/**
 * Admin module: service packages and their recommended intervals.
 *
 * @property \App\Model\Table\ServiceTypesTable $ServiceTypes
 */
class ServiceTypesController extends AppController
{
    /**
     * Only admins may use this module.
     *
     * @param \Cake\Event\EventInterface<\Cake\Controller\Controller> $event The beforeFilter event.
     * @return void
     */
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);
        $this->requireRole(['admin']);
    }

    /**
     * List service types, with search, filters and page numbers.
     *
     * @return void
     */
    public function index(): void
    {
        $search = $this->queryText('q');
        $category = $this->queryText('category');

        $query = $this->ServiceTypes->find()->orderBy(['category' => 'ASC', 'name' => 'ASC']);

        if ($search !== '') {
            $query->where([
                'OR' => [
                    'name LIKE' => "%{$search}%",
                    'description LIKE' => "%{$search}%",
                ],
            ]);
        }
        if (in_array($category, ['periodic', 'repair', 'tyre', 'other'], true)) {
            $query->where(['category' => $category]);
        }

        $serviceTypes = $this->paginate($query, ['limit' => 12]);

        $usageCounts = $this->countRowsBy('ServiceRecords', 'service_type_id');

        $this->set(compact('serviceTypes', 'usageCounts', 'search', 'category'));
    }

    /**
     * Show the empty form (GET) or save a new service type (POST).
     *
     * @return \Cake\Http\Response|null
     */
    public function add(): ?Response
    {
        $serviceType = $this->ServiceTypes->newEmptyEntity();

        if ($this->request->is('post')) {
            $serviceType = $this->ServiceTypes->patchEntity($serviceType, $this->request->getData());

            if ($this->ServiceTypes->save($serviceType)) {
                $this->Flash->success('Service type created.');

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('Could not save service type.');
        }

        $this->set(compact('serviceType'));

        return null;
    }

    /**
     * Show the filled form (GET) or save the changes to a service type (POST).
     *
     * @param int $id Id from the URL.
     * @return \Cake\Http\Response|null
     */
    public function edit(int $id): ?Response
    {
        $serviceType = $this->ServiceTypes->get($id);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $serviceType = $this->ServiceTypes->patchEntity($serviceType, $this->request->getData());

            if ($this->ServiceTypes->save($serviceType)) {
                $this->Flash->success('Service type updated.');

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('Could not update service type.');
        }

        $this->set(compact('serviceType'));

        return null;
    }

    /**
     * Delete a service type that no service card is using.
     *
     * @param int $id Id from the URL.
     * @return \Cake\Http\Response
     */
    public function delete(int $id): Response
    {
        $this->request->allowMethod(['post', 'delete']);
        $serviceType = $this->ServiceTypes->get($id);

        if ($this->ServiceTypes->ServiceRecords->exists(['service_type_id' => $id])) {
            $this->Flash->error('Cannot delete this service type because service records use it.');
        } else {
            $this->ServiceTypes->deleteOrFail($serviceType);
            $this->Flash->success('Service type deleted.');
        }

        return $this->redirect(['action' => 'index']);
    }
}
