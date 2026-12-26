<?php
declare(strict_types=1);

namespace App\Controller;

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

        $query = $this->Vehicles->find()
            ->contain(['Owners', 'VehicleModels'])
            ->orderBy(['Vehicles.created_at' => 'DESC', 'Vehicles.id' => 'DESC']);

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

        $vehicles = $this->paginate($query, ['limit' => 12, 'maxLimit' => 12]);
        $this->set(compact('vehicles', 'search', 'types', 'fuels', 'vehicleType', 'fuelType'));
    }
}
