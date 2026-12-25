<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * One service package.
 */
class ServiceType extends Entity
{
    /**
     * Fields that a form is allowed to fill in.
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
