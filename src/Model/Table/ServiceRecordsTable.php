<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Sets up the service_records table. A card belongs to a vehicle, workshop and service type, and has many part lines.
 */
class ServiceRecordsTable extends Table
{
    /**
     * Name the table, its timestamps and its relationships (the lines in the ERD).
     *
     * @param array<string, mixed> $config Table settings from CakePHP.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('service_records');
        $this->setDisplayField('invoice_no');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp', [
            'events' => [
                'Model.beforeSave' => [
                    'created_at' => 'new',
                    'updated_at' => 'always',
                ],
            ],
        ]);

        $this->belongsTo('Vehicles', ['foreignKey' => 'vehicle_id']);
        $this->belongsTo('Workshops', ['foreignKey' => 'workshop_id']);
        $this->belongsTo('ServiceTypes', ['foreignKey' => 'service_type_id']);
        $this->hasMany('ServiceRecordParts', [
            'foreignKey' => 'service_record_id',
            // Editing a card replaces its old part lines with the submitted ones.
            'saveStrategy' => 'replace',
            'dependent' => true,
        ]);
        $this->belongsToMany('Parts', [
            'through' => 'ServiceRecordParts',
        ]);
        $this->hasMany('Reminders', [
            'foreignKey' => 'service_record_id',
        ]);
    }

    /**
     * Check the form input for one service card before it reaches the database.
     *
     * @param \Cake\Validation\Validator $validator Empty validator from CakePHP.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator->notEmptyString('vehicle_id', 'Vehicle is required.');
        $validator->scalar('invoice_no')->maxLength('invoice_no', 50)->allowEmptyString('invoice_no');
        $validator->scalar('technician_name')->maxLength('technician_name', 100)->allowEmptyString('technician_name');

        // The card records work already done, so the date cannot be in the future.
        $validator
            ->date('service_date', ['ymd'], 'Enter a valid service date.')
            ->requirePresence('service_date', 'create')
            ->notEmptyDate('service_date', 'Service date is required.')
            ->add('service_date', 'notFuture', [
                'rule' => fn(mixed $value): bool => (string)$value <= date('Y-m-d'),
                'message' => 'Service date cannot be in the future.',
            ]);

        $validator
            ->nonNegativeInteger('mileage', 'Mileage must be a whole number.')
            ->lessThanOrEqual('mileage', 9999999, 'Mileage is too large.')
            ->requirePresence('mileage', 'create')
            ->notEmptyString('mileage', 'Mileage is required.');

        $validator
            ->numeric('labour_cost', 'Labour cost must be a number.')
            ->range('labour_cost', [0, 99999999.99], 'Labour cost must be RM 0.00 or more.')
            ->notEmptyString('labour_cost', 'Labour cost is required.');

        $validator->numeric('total_cost')->range('total_cost', [0, 99999999.99], 'Total cost is too large.');
        $validator->inList('payment_method', ['cash', 'card', 'ewallet'])->allowEmptyString('payment_method');
        $validator->boolean('under_warranty')->allowEmptyString('under_warranty');

        return $validator;
    }

    /**
     * Check values against rows already in the database (unique values, existing parents).
     *
     * @param \Cake\ORM\RulesChecker $rules Empty rules from CakePHP.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['invoice_no'], [
            'allowMultipleNulls' => true,
            'message' => 'This invoice number already exists.',
        ]));
        $rules->add($rules->existsIn(['vehicle_id'], 'Vehicles', 'Choose a registered vehicle.'));
        $rules->add($rules->existsIn(['workshop_id'], 'Workshops', ['allowNullableNulls' => true]));
        $rules->add($rules->existsIn(['service_type_id'], 'ServiceTypes', ['allowNullableNulls' => true]));

        return $rules;
    }
}
