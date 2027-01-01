<?php
declare(strict_types=1);

namespace App\Model\Table;

use App\Model\Entity\ServiceType;
use Cake\ORM\Table;

/**
 * Default parts for new service cards. Invoice lines remain independent.
 */
class ServiceTypePartsTable extends Table
{
    /**
     * Link package rows to the catalogue.
     *
     * @param array<string, mixed> $config Table settings.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->belongsTo('ServiceTypes');
        $this->belongsTo('Parts');
    }

    /**
     * Save the package and its complete set of defaults together.
     *
     * @param \App\Model\Entity\ServiceType $type Package being edited.
     * @param array<mixed> $lines Submitted rows.
     * @return bool
     */
    public function savePackage(ServiceType $type, array $lines): bool
    {
        $items = [];
        foreach ($lines as $line) {
            $id = filter_var($line['part_id'] ?? null, FILTER_VALIDATE_INT);
            $qty = filter_var($line['quantity'] ?? null, FILTER_VALIDATE_INT);
            if ($id < 1 || isset($items[$id]) || $qty < 1 || $qty > 65535) {
                $type->setError('package', 'Choose each part once and enter a quantity from 1 to 65535.');

                return false;
            }
            $items[$id] = $qty;
        }
        if ($items && $this->Parts->find()->where(['id IN' => array_keys($items)])->count() !== count($items)) {
            $type->setError('package', 'Choose parts from the current catalogue.');

            return false;
        }

        return $this->getConnection()->transactional(function () use ($type, $items): bool {
            if (!$this->ServiceTypes->save($type)) {
                return false;
            }
            $this->deleteAll(['service_type_id' => $type->id]);
            foreach ($items as $id => $qty) {
                $this->getConnection()->insert($this->getTable(), [
                    'service_type_id' => $type->id,
                    'part_id' => $id,
                    'quantity' => $qty,
                ]);
            }

            return true;
        });
    }
}
