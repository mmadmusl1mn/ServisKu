<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * One spare part in the catalogue.
 */
class Part extends Entity
{
    /**
     * Fields that a form is allowed to fill in.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'part_no' => true,
        'name' => true,
        'unit_price' => true,
        'created_at' => true,
        'updated_at' => true,
        'service_record_parts' => true,
    ];
}
