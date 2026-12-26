<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * One record is one visit to the workshop, like one paper invoice.
 */
class ServiceRecord extends Entity
{
    /**
     * The boxes that a form is allowed to save.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'vehicle_id' => true,
        'workshop_id' => true,
        'service_type_id' => true,
        'invoice_no' => true,
        'service_date' => true,
        'mileage' => true,
        'technician_name' => true,
        'labour_cost' => true,
        'total_cost' => true,
        'payment_method' => true,
        'under_warranty' => true,
        'notes' => true,
        'created_at' => true,
        'updated_at' => true,
        'vehicle' => true,
        'workshop' => true,
        'service_type' => true,
        'service_record_parts' => true,
        'parts' => true,
        'reminders' => true,
    ];

    /**
     *  Parts cost is the total minus labour. It is never below zero.
     *
     * @return float
     */
    protected function _getPartsCost(): float
    {
        return max(0.0, round((float)$this->total_cost - (float)$this->labour_cost, 2));
    }
}
