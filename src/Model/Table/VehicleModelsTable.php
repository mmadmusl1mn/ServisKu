<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class VehicleModelsTable extends Table
{
    /**
     * @inheritDoc
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('vehicle_models');
        $this->setDisplayField('model');
        $this->setPrimaryKey('id');

        // Matches ERD: vehicle_models has no timestamps
        $this->hasMany('Vehicles', ['foreignKey' => 'vehicle_model_id']);
    }

    /**
     * @inheritDoc
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator->scalar('make')->maxLength('make', 100)->requirePresence('make', 'create')->notEmptyString('make');
        $validator->scalar('model')
            ->maxLength('model', 100)
            ->requirePresence('model', 'create')
            ->notEmptyString('model');
        $validator->scalar('variant')->maxLength('variant', 100)->allowEmptyString('variant');
        $validator->inList('vehicle_type', ['car', 'motorcycle'])->notEmptyString('vehicle_type');
        $validator
            ->nonNegativeInteger('engine_cc')
            ->lessThanOrEqual('engine_cc', 20000, 'Engine size cannot be more than 20000 cc.')
            ->allowEmptyString('engine_cc');
        $validator->inList('fuel_type', ['petrol', 'hybrid', 'ev'])->notEmptyString('fuel_type');
        $validator->inList('transmission', ['manual', 'auto', 'cvt'])->notEmptyString('transmission');

        return $validator;
    }
}
