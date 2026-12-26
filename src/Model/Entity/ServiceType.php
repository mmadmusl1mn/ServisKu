<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * One kind of service the workshop offers, like an oil change.
 */
class ServiceType extends Entity
{
    /**
     * The boxes that the service type form is allowed to save.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'name' => true,
        'category' => true,
        'interval_km' => true,
        'interval_months' => true,
        'description' => true,
        'created_at' => true,
        'updated_at' => true,
        'service_records' => true,
    ];
}
