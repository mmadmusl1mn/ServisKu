<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\User;
use App\Model\Entity\Vehicle;
use App\Model\Table\RemindersTable;
use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Response;
use Cake\I18n\Date;

/**
 * @property \App\Model\Table\VehiclesTable $Vehicles
 */
class VehiclesController extends AppController
{
    /**
     * List vehicles by plate, vehicle type and fuel.
     *
     * @return void
     */
    public function index(): void
    {
        $user = $this->requireUser();
        $search = $this->queryText('q');
        $types = ['car' => 'Car', 'motorcycle' => 'Motorcycle'];
        $fuels = ['petrol' => 'Petrol', 'hybrid' => 'Hybrid', 'ev' => 'EV'];
        $vehicleType = $this->queryText('vehicle_type');
        $fuelType = $this->queryText('fuel_type');

        $expiryLimit = Date::today()->addDays(30);
        $query = $this->Vehicles->find()
            ->contain(['Owners', 'VehicleModels']);

        if ($user->isOwner()) {
            $query->where(['Vehicles.user_id' => $user->id]);
        }
        if ($search !== '') {
            $query->where(['Vehicles.plate LIKE' => '%' . $search . '%']);
        }
        if (isset($types[$vehicleType])) {
            $query->where(['VehicleModels.vehicle_type' => $vehicleType]);
        }
        if (isset($fuels[$fuelType])) {
            $query->where(['VehicleModels.fuel_type' => $fuelType]);
        }

        $expiring = $this->queryText('expiring') === '1';
        if ($expiring) {
            $query->where([
                'OR' => [
                    'Vehicles.road_tax_expiry <' => $expiryLimit,
                    'Vehicles.insurance_expiry <' => $expiryLimit,
                ],
            ]);
        }

        // The user can sort by clicking a column title. Only the columns listed here are allowed.
        // "order" is used first when the page opens, and for rows with the same value.
        $pageSize = $this->listSize() ?: max(1, $query->count());
        $vehicles = $this->paginate($query, [
            'limit' => $pageSize,
            'maxLimit' => $pageSize,
            'allowedParameters' => ['sort', 'direction', 'page'],
            'order' => ['Vehicles.created_at' => 'DESC', 'Vehicles.id' => 'DESC'],
            'sortableFields' => [
                'plate',
                'VehicleModels.make',
                'Owners.name',
                'year',
                'current_mileage',
            ],
        ]);
        $this->set(compact('expiryLimit', 'expiring'));
        $this->set(compact('vehicles', 'search', 'types', 'fuels', 'vehicleType', 'fuelType'));
    }

    /**
     * Register a vehicle.
     *
     * @return \Cake\Http\Response|null
     */
    public function add(): ?Response
    {
        return $this->vehicleForm();
    }

    /**
     * Update a vehicle.
     *
     * @param int $id Vehicle ID.
     * @return \Cake\Http\Response|null
     */
    public function edit(int $id): ?Response
    {
        return $this->vehicleForm($id);
    }

    /**
     * Prepare the owner and model choices and save validated form fields.
     *
     * @param int|null $id Existing vehicle ID, or null for registration.
     * @return \Cake\Http\Response|null
     */
    private function vehicleForm(?int $id = null): ?Response
    {
        $user = $this->requireUser();
        $vehicle = $id === null ? $this->Vehicles->newEmptyEntity() : $this->Vehicles->get($id);
        if ($id !== null) {
            $this->authorizeOwnerAccess($user, $vehicle);
        }

        $owners = [];
        if (!$user->isOwner()) {
            $owners = $this->Vehicles->Owners->find('list', keyField: 'id', valueField: 'name')
                ->find('vehicleOwners')->orderBy(['name' => 'ASC'])->toArray();
        }
        $models = $this->Vehicles->VehicleModels->find('list', keyField: 'id', valueField: 'full_name')
            ->orderBy(['make' => 'ASC', 'model' => 'ASC'])->toArray();

        if ($this->request->is($id === null ? 'post' : ['post', 'put', 'patch'])) {
            $fields = [
                'vehicle_model_id', 'plate', 'chassis_no', 'year', 'colour',
                'current_mileage', 'road_tax_expiry', 'insurance_expiry',
            ];
            $data = [];
            foreach ($fields as $field) {
                $value = $this->request->getData($field);
                $data[$field] = is_scalar($value) ? trim((string)$value) : '';
            }
            $data['plate'] = strtoupper($data['plate']);
            $data['chassis_no'] = $data['chassis_no'] === '' ? null : strtoupper($data['chassis_no']);
            $ownerId = $user->isOwner() ? $user->id : $this->request->getData('user_id');
            $data['user_id'] = is_scalar($ownerId) ? (string)$ownerId : '';
            $vehicle = $this->Vehicles->patchEntity($vehicle, $data, ['associated' => []]);
            if (!$user->isOwner() && !isset($owners[$data['user_id']])) {
                $vehicle->setError('user_id', 'Choose a registered owner.');
            }
            if (!isset($models[$data['vehicle_model_id']])) {
                $vehicle->setError('vehicle_model_id', 'Choose an existing vehicle model.');
            }
            if (mb_strlen($data['colour']) > 60) {
                $vehicle->setError('colour', 'Colour cannot exceed 60 characters.');
            }
            if (!$vehicle->hasErrors() && $this->Vehicles->save($vehicle)) {
                $this->Flash->success($id === null ? 'Vehicle registered.' : 'Vehicle updated.');

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error('Please check the vehicle details.');
        }

        $chooseOwner = !$user->isOwner();
        $this->set(compact('vehicle', 'owners', 'models', 'chooseOwner'));

        return null;
    }

    /**
     * Delete a vehicle after checking the request method and ownership.
     *
     * @param int $id Vehicle ID.
     * @return \Cake\Http\Response
     */
    public function delete(int $id): Response
    {
        $this->request->allowMethod(['post', 'delete']);
        $user = $this->requireUser();
        $vehicle = $this->Vehicles->get($id);
        $this->authorizeOwnerAccess($user, $vehicle);

        if (!class_exists(RemindersTable::class)) {
            $this->Flash->error('Deletion is unavailable until the reminders module is installed.');
        } elseif ($this->Vehicles->ServiceRecords->exists(['vehicle_id' => $id])) {
            // Keep the vehicle, because its service cards and invoices would be deleted too.
            $this->Flash->error('Cannot delete this vehicle because it has service records.');
        } elseif ($this->Vehicles->delete($vehicle)) {
            $this->Flash->success('Vehicle deleted.');
        } else {
            $this->Flash->error('Could not delete this vehicle.');
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Show a vehicle with its recent services and reminders.
     *
     * @param int $id Vehicle ID.
     * @return void
     */
    public function view(int $id): void
    {
        $user = $this->requireUser();
        $vehicle = $this->Vehicles->get($id, contain: ['Owners', 'VehicleModels']);
        $this->authorizeOwnerAccess($user, $vehicle);

        $this->Vehicles->loadInto($vehicle, [
            'ServiceRecords' => fn($query) => $query
                ->contain(['Workshops', 'ServiceTypes'])
                ->orderBy(['ServiceRecords.service_date' => 'DESC', 'ServiceRecords.id' => 'DESC']),
            'Reminders' => fn($query) => $query
                ->orderBy(['Reminders.created_at' => 'DESC', 'Reminders.id' => 'DESC']),
        ]);
        $this->set(compact('vehicle'));
    }

    /**
     * Restrict owners to their own vehicles.
     *
     * @param \App\Model\Entity\User $user Signed-in user.
     * @param \App\Model\Entity\Vehicle $vehicle Requested vehicle.
     * @return void
     */
    private function authorizeOwnerAccess(User $user, Vehicle $vehicle): void
    {
        if ($user->isOwner() && (int)$vehicle->user_id !== (int)$user->id) {
            throw new ForbiddenException('You can only access your own vehicles.');
        }
    }
}
