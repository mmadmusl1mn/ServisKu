<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * One part line on a service card.
 */
class ServiceRecordPart extends Entity
{
    /**
     * Fields that a form is allowed to fill in.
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
     * Virtual field `subtotal`: quantity x unit price.
     *
     * @return float
     */
    protected function _getSubtotal(): float
    {
        return round(((int)$this->quantity) * ((float)$this->unit_price), 2);
    }
}
