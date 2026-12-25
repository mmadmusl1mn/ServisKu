<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Workshop extends Entity
{
    protected array $_accessible = [
        'name' => true,
        'address' => true,
        'postcode' => true,
        'city' => true,
        'state' => true,
        'phone' => true,
        'email' => true,
        'is_authorised' => true,
        'operating_hours' => true,
        'created_at' => true,
        'updated_at' => true,
        'users' => true,
        'service_records' => true,
    ];
}
