<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Settings and rules for the service_types table.
 */
class ServiceTypesTable extends Table
{
    /**
     * Sets the table name, save times and link to service records.
     *
     * @param array<string, mixed> $config Table settings from CakePHP.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('service_types');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp', [
            'events' => [
                'Model.beforeSave' => [
                    'created_at' => 'new',
                    'updated_at' => 'always',
                ],
            ],
        ]);

        $this->hasMany('ServiceRecords', ['foreignKey' => 'service_type_id']);
    }

    /**
     * Checks the form: name, category and how often to repeat.
     *
     * @param \Cake\Validation\Validator $validator Empty validator from CakePHP.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name', 'create')
            ->notEmptyString('name', 'Service name is required.');

        $validator
            ->inList('category', ['periodic', 'repair', 'tyre', 'other'], 'Choose a category.')
            ->notEmptyString('category');

        // Empty intervals are fine: a repair does not repeat every few months.
        $validator
            ->nonNegativeInteger('interval_km', 'Interval (km) must be a whole number.')
            ->lessThanOrEqual('interval_km', 999999, 'Interval (km) is too large.')
            ->allowEmptyString('interval_km');
        $validator
            ->nonNegativeInteger('interval_months', 'Interval (months) must be a whole number.')
            ->lessThanOrEqual('interval_months', 120, 'Interval (months) is too large.')
            ->allowEmptyString('interval_months');

        return $validator;
    }

    /**
     * Stops two service types from having the same name.
     *
     * @param \Cake\ORM\RulesChecker $rules Empty rules from CakePHP.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['name'], 'This service type name already exists.'));

        return $rules;
    }
}
