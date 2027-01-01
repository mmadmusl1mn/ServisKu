<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;
use Cake\Http\Response;

/**
 * Admin pages for managing the types of service.
 *
 * @property \App\Model\Table\ServiceTypesTable $ServiceTypes
 */
class ServiceTypesController extends AppController
{
    /**
     * Only admin can open these pages.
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
     * Shows the list, with search and category filter.
     *
     * @return void
     */
    public function index(): void
    {
        $search = $this->queryText('q');
        $category = $this->queryText('category');

        $query = $this->ServiceTypes->find();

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

        // Let the database count these too, so the count columns can be sorted.
        $query->selectAlso([
            'used_count' => $this->fetchTable('ServiceRecords')->find()
                ->select(['total' => 'COUNT(*)'])
                ->where(['ServiceRecords.service_type_id = ServiceTypes.id']),
        ]);

        // The user can sort by clicking a column title. Only the columns listed here are allowed.
        // "order" is used first when the page opens, and for rows with the same value.
        $pageSize = $this->listSize() ?: max(1, $query->count());
        $serviceTypes = $this->paginate($query, [
            'limit' => $pageSize,
            'maxLimit' => $pageSize,
            'allowedParameters' => ['sort', 'direction', 'page'],
            'order' => ['ServiceTypes.category' => 'ASC', 'ServiceTypes.name' => 'ASC'],
            'sortableFields' => [
                'name',
                'category',
                'interval_km',
                'interval_months',
                'used_count',
            ],
        ]);

        $usageCounts = $this->countRowsBy('ServiceRecords', 'service_type_id');

        $this->set(compact('serviceTypes', 'usageCounts', 'search', 'category'));
    }

    /**
     * Shows a blank form and saves a new service type.
     *
     * @return \Cake\Http\Response|null
     */
    public function add(): ?Response
    {
        $serviceType = $this->ServiceTypes->newEmptyEntity();
        $defaults = $this->fetchTable('ServiceTypeParts');
        $lines = [];

        if ($this->request->is('post')) {
            $serviceType = $this->ServiceTypes->patchEntity($serviceType, $this->request->getData());

            $lines = (array)$this->request->getData('package_parts', []);
            if ($this->request->getData('package_complete') === '1' && $defaults->savePackage($serviceType, $lines)) {
                $this->Flash->success('Service type created.');

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('Could not save service type.');
        }

        $catalogue = $this->fetchTable('Parts')->find()->orderBy(['name' => 'ASC'])->all();
        $this->set(compact('serviceType', 'catalogue', 'lines'));

        return null;
    }

    /**
     * Loads one service type and saves the changes.
     *
     * @param int $id Id from the URL.
     * @return \Cake\Http\Response|null
     */
    public function edit(int $id): ?Response
    {
        $serviceType = $this->ServiceTypes->get($id);
        $defaults = $this->fetchTable('ServiceTypeParts');
        $lines = $defaults->find()->where(['service_type_id' => $id])->disableHydration()->toArray();

        if ($this->request->is(['patch', 'post', 'put'])) {
            $serviceType = $this->ServiceTypes->patchEntity($serviceType, $this->request->getData());

            $lines = (array)$this->request->getData('package_parts', []);
            if ($this->request->getData('package_complete') === '1' && $defaults->savePackage($serviceType, $lines)) {
                $this->Flash->success('Service type updated.');

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('Could not update service type.');
        }

        $catalogue = $this->fetchTable('Parts')->find()->orderBy(['name' => 'ASC'])->all();
        $this->set(compact('serviceType', 'catalogue', 'lines'));

        return null;
    }

    /**
     * Deletes a service type only if no service card uses it.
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
