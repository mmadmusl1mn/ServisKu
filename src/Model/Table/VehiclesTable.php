<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class VehiclesTable extends Table
{
    /**
     * @inheritDoc
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('vehicles');
        $this->setDisplayField('plate');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp', [
            'events' => [
                'Model.beforeSave' => [
                    'created_at' => 'new',
                    'updated_at' => 'always',
                ],
            ],
        ]);

        $this->belongsTo('Owners', [
            'className' => 'Users',
            'foreignKey' => 'user_id',
            'propertyName' => 'owner',
        ]);
        $this->belongsTo('VehicleModels', [
            'foreignKey' => 'vehicle_model_id',
        ]);
        $this->hasMany('ServiceRecords', [
            'foreignKey' => 'vehicle_id',
            'dependent' => true,
        ]);
        $this->hasMany('Reminders', [
            'foreignKey' => 'vehicle_id',
            'dependent' => true,
        ]);
    }

    /**
     * @inheritDoc
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator->notEmptyString('user_id', 'Owner is required.');
        $validator->notEmptyString('vehicle_model_id', 'Vehicle model is required.');
        $validator->scalar('plate')
            ->maxLength('plate', 15)
            ->requirePresence('plate', 'create')
            ->notEmptyString('plate', 'Plate number is required.');
        $validator->scalar('chassis_no')->maxLength('chassis_no', 17)->allowEmptyString('chassis_no');
        $validator->integer('year')
            ->range('year', [1970, (int)date('Y') + 1], 'Enter a valid manufacturing year.')
            ->notEmptyString('year');
        $validator->nonNegativeInteger('current_mileage')->notEmptyString('current_mileage');
        $validator->date('road_tax_expiry')->allowEmptyDate('road_tax_expiry');
        $validator->date('insurance_expiry')->allowEmptyDate('insurance_expiry');

        return $validator;
    }

    /**
     * @inheritDoc
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['plate'], 'This registration plate is already registered.'));
        $rules->add($rules->isUnique(['chassis_no'], [
            'allowMultipleNulls' => true,
            'message' => 'This chassis number is already registered.',
        ]));
        $rules->add($rules->existsIn(['user_id'], 'Owners'));
        $rules->add($rules->existsIn(['vehicle_model_id'], 'VehicleModels'));

        return $rules;
    }
}
