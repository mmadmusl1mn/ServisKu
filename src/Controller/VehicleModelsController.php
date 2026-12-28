<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Database\Exception\QueryException;
use Cake\Event\EventInterface;
use Cake\Http\Response;

/**
 * @property \App\Model\Table\VehicleModelsTable $VehicleModels
 */
class VehicleModelsController extends AppController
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
     * List matching vehicle models.
     *
     * @return void
     */
    public function index(): void
    {
        $search = trim((string)$this->request->getQuery('q', ''));
        $vehicleType = trim((string)$this->request->getQuery('vehicle_type', ''));
        $fuelType = trim((string)$this->request->getQuery('fuel_type', ''));

        $query = $this->VehicleModels->find();

        if ($search !== '') {
            $query->where([
                'OR' => [
                    'make LIKE' => "%{$search}%",
                    'model LIKE' => "%{$search}%",
                    'variant LIKE' => "%{$search}%",
                ],
            ]);
        }
        if (in_array($vehicleType, ['car', 'motorcycle'], true)) {
            $query->where(['vehicle_type' => $vehicleType]);
        }
        if (in_array($fuelType, ['petrol', 'hybrid', 'ev'], true)) {
            $query->where(['fuel_type' => $fuelType]);
        }

        // Let the database count these too, so the count columns can be sorted.
        $query->selectAlso([
            'vehicle_count' => $this->fetchTable('Vehicles')->find()
                ->select(['total' => 'COUNT(*)'])
                ->where(['Vehicles.vehicle_model_id = VehicleModels.id']),
        ]);

        // The user can sort by clicking a column title. Only the columns listed here are allowed.
        // "order" is used first when the page opens, and for rows with the same value.
        $pageSize = $this->listSize() ?: max(1, $query->count());
        $vehicleModels = $this->paginate($query, [
            'limit' => $pageSize,
            'maxLimit' => $pageSize,
            'allowedParameters' => ['sort', 'direction', 'page'],
            'order' => ['VehicleModels.make' => 'ASC', 'VehicleModels.model' => 'ASC'],
            'sortableFields' => [
                'make',
                'variant',
                'vehicle_type',
                'engine_cc',
                'fuel_type',
                'transmission',
                'vehicle_count',
            ],
        ]);

        $vehicleCounts = [];
        $vTable = $this->fetchTable('Vehicles');
        foreach (
            $vTable->find()
                ->select(['vehicle_model_id', 'cnt' => $vTable->find()->func()->count('*')])
                ->groupBy(['vehicle_model_id'])->all() as $row
        ) {
            $vehicleCounts[(int)$row->vehicle_model_id] = (int)$row->cnt;
        }

        $this->set(compact('vehicleModels', 'vehicleCounts', 'search', 'vehicleType', 'fuelType'));
    }

    /**
     * Add a vehicle model.
     *
     * @return \Cake\Http\Response|null
     */
    public function add(): ?Response
    {
        $vehicleModel = $this->VehicleModels->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $data['engine_cc'] = isset($data['engine_cc']) && $data['engine_cc'] !== ''
                ? (int)$data['engine_cc']
                : null;
            $vehicleModel = $this->VehicleModels->patchEntity($vehicleModel, $data);

            if ($this->VehicleModels->save($vehicleModel)) {
                $this->Flash->success('Vehicle model added to catalogue.');

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('Could not save vehicle model.');
        }

        $this->set(compact('vehicleModel'));

        return null;
    }

    /**
     * Edit a vehicle model.
     *
     * @param int $id The vehicle model ID.
     * @return \Cake\Http\Response|null
     */
    public function edit(int $id): ?Response
    {
        $vehicleModel = $this->VehicleModels->get($id);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            $data['engine_cc'] = isset($data['engine_cc']) && $data['engine_cc'] !== ''
                ? (int)$data['engine_cc']
                : null;
            $vehicleModel = $this->VehicleModels->patchEntity($vehicleModel, $data);

            if ($this->VehicleModels->save($vehicleModel)) {
                $this->Flash->success('Vehicle model updated.');

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('Could not update vehicle model.');
        }

        $this->set(compact('vehicleModel'));

        return null;
    }

    /**
     * Delete a vehicle model.
     *
     * @param int $id The vehicle model ID.
     * @return \Cake\Http\Response
     */
    public function delete(int $id): Response
    {
        $this->request->allowMethod(['post', 'delete']);
        $vehicleModel = $this->VehicleModels->get($id);

        try {
            $this->VehicleModels->delete($vehicleModel);
            $this->Flash->success('Vehicle model deleted.');
        } catch (QueryException $e) {
            $this->Flash->error('Cannot delete this model because registered vehicles currently reference it.');
        }

        return $this->redirect(['action' => 'index']);
    }
}
