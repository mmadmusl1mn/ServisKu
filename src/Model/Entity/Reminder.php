<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\I18n\Date;
use Cake\I18n\DateTime;
use Cake\ORM\Entity;

/**
 * One reminder that tells the owner when a car needs its next service.
 */
class Reminder extends Entity
{
    /**
     * Fields that a form is allowed to save.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'vehicle_id' => true,
        'service_record_id' => true,
        'title' => true,
        'reminder_type' => true,
        'due_date' => true,
        'due_mileage' => true,
        'status' => true,
        'notified_at' => true,
        'completed_at' => true,
        'created_at' => true,
        'updated_at' => true,
        'vehicle' => true,
        'service_record' => true,
    ];

    /**
     * Check if an open reminder is late, by date or by mileage.
     *
     * @param \App\Model\Entity\Vehicle|null $vehicle The car, if it is not loaded with the reminder.
     * @return bool
     */
    public function isOverdue(?Vehicle $vehicle = null): bool
    {
        $currentMileage = ($vehicle ?? $this->vehicle)?->current_mileage;

        if ($this->status === 'done') {
            return false;
        }

        $today = new Date(DateTime::now()->format('Y-m-d'));
        if ($this->due_date !== null && $this->due_date < $today) {
            return true;
        }

        if ($currentMileage !== null && $this->due_mileage !== null && $currentMileage >= (int)$this->due_mileage) {
            return true;
        }

        return false;
    }
}
