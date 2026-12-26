<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Setup, form checks and searches for the `reminders` table.
 */
class RemindersTable extends Table
{
    /**
     * Set the table name, the date fields and the links to other tables.
     *
     * @param array<string, mixed> $config Table settings from CakePHP.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('reminders');
        $this->setDisplayField('title');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp', [
            'events' => [
                'Model.beforeSave' => [
                    'created_at' => 'new',
                    'updated_at' => 'always',
                ],
            ],
        ]);

        $this->belongsTo('Vehicles', [
            'foreignKey' => 'vehicle_id',
            'joinType' => 'LEFT',
        ]);

        $this->belongsTo('ServiceRecords', [
            'foreignKey' => 'service_record_id',
            'joinType' => 'LEFT',
        ]);
    }

    /**
     * Check what the user typed in the form.
     *
     * @param \Cake\Validation\Validator $validator Empty validator from CakePHP.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('vehicle_id')
            ->requirePresence('vehicle_id', 'create')
            ->notEmptyString('vehicle_id', 'Please choose a vehicle.');

        $validator
            ->scalar('title')
            ->maxLength('title', 255)
            ->requirePresence('title', 'create')
            ->notEmptyString('title');

        $validator
            ->inList('reminder_type', ['date', 'mileage'])
            ->notEmptyString('reminder_type');

        $validator
            ->date('due_date')
            ->notEmptyDate(
                'due_date',
                'Please enter the due date.',
                fn($context) => ($context['data']['reminder_type'] ?? '') === 'date',
            );

        $validator
            ->nonNegativeInteger('due_mileage')
            ->notEmptyString(
                'due_mileage',
                'Please enter the due mileage.',
                fn($context) => ($context['data']['reminder_type'] ?? '') === 'mileage',
            );

        $validator
            ->inList('status', ['open', 'done'])
            ->notEmptyString('status');

        return $validator;
    }

    /**
     * Make sure the chosen car exists in the database.
     *
     * @param \Cake\ORM\RulesChecker $rules Empty rules from CakePHP.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['vehicle_id'], 'Vehicles'), ['errorField' => 'vehicle_id']);

        return $rules;
    }

    /**
     * Find open reminders that are late, by date or by mileage. Same rule as isOverdue().
     *
     * @param \Cake\ORM\Query\SelectQuery $query Query to narrow down.
     * @return \Cake\ORM\Query\SelectQuery
     */
    public function findOverdue(SelectQuery $query): SelectQuery
    {
        return $query
            ->contain(['Vehicles'])
            ->where([
                'Reminders.status' => 'open',
                'OR' => [
                    'Reminders.due_date <' => date('Y-m-d'),
                    'Reminders.due_mileage <= Vehicles.current_mileage',
                ],
            ]);
    }

    /**
     * Find open reminders with a due date from today until 7 days from now.
     *
     * @param \Cake\ORM\Query\SelectQuery $query Query to narrow down.
     * @return \Cake\ORM\Query\SelectQuery
     */
    public function findDueSoon(SelectQuery $query): SelectQuery
    {
        return $query->where([
            'Reminders.status' => 'open',
            'Reminders.due_date >=' => date('Y-m-d'),
            'Reminders.due_date <=' => date('Y-m-d', strtotime('+7 days')),
        ]);
    }
}
