<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\I18n\Date;
use Cake\I18n\DateTime;
use Cake\ORM\Entity;

class Reminder extends Entity
{
	protected array $_accessible = [
		'vehicle_id' => true,
		'user_id' => true,
		'title' => true,
		'reminder_type' => true,
		'due_date' => true,
		'due_mileage' => true,
		'status' => true,
		'notified_at' => true,
		'completed_at' => true,
		'notes' => true,
		'created' => true,
		'modified' => true,
		'vehicle' => true,
		'user' => true,
	];

	public function isOverdue(?int $currentMileage = null): bool
	{
		if (in_array((string)$this->status, ['done', 'completed', 'dismissed'], true)) {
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
