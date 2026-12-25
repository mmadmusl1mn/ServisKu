<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Table class for `service_types`: service packages and their recommended intervals.
 */
class ServiceTypesTable extends Table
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
     * Check the form input for one service type before it reaches the database.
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
     * Check values against rows already in the database (unique values, existing parents).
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
