<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * One line on a service card: which part, how many, and the price.
 */
class ServiceRecordPart extends Entity
{
    /**
     * The boxes that a form is allowed to save for one part line.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'service_record_id' => true,
        'part_id' => true,
        'quantity' => true,
        'unit_price' => true,
        'created_at' => true,
        'updated_at' => true,
        'service_record' => true,
        'part' => true,
    ];

    /**
     * Cost of this line: quantity times the price of one.
     *
     * @return float
     */
    protected function _getSubtotal(): float
    {
        return round(((int)$this->quantity) * ((float)$this->unit_price), 2);
    }
}
