<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class VehicleModel extends Entity
{
    protected array $_accessible = [
        'make' => true,
        'model' => true,
        'variant' => true,
        'vehicle_type' => true,
        'engine_cc' => true,
        'fuel_type' => true,
        'transmission' => true,
        'vehicles' => true,
    ];

    /**
     * Return the make, model and optional variant for display.
     *
     * @return string
     */
    protected function _getFullName(): string
    {
        return trim("{$this->make} {$this->model} " . ($this->variant ?? ''));
    }
}
