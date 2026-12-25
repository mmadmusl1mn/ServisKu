<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Vehicle extends Entity
{
    protected array $_accessible = [
        'user_id' => true,
        'vehicle_model_id' => true,
        'plate' => true,
        'chassis_no' => true,
        'year' => true,
        'colour' => true,
        'current_mileage' => true,
        'road_tax_expiry' => true,
        'insurance_expiry' => true,
        'created_at' => true,
        'updated_at' => true,
        'owner' => true,
        'vehicle_model' => true,
        'service_records' => true,
        'reminders' => true,
    ];
}
