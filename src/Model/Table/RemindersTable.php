<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class RemindersTable extends Table
{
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

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('title')
            ->maxLength('title', 255)
            ->requirePresence('title', 'create')
            ->notEmptyString('title');

        $validator
            ->scalar('reminder_type')
            ->maxLength('reminder_type', 50)
            ->allowEmptyString('reminder_type');

        $validator
            ->date('due_date')
            ->allowEmptyDate('due_date');

        $validator
            ->integer('due_mileage')
            ->allowEmptyString('due_mileage');

        $validator
            ->scalar('status')
            ->maxLength('status', 50)
            ->allowEmptyString('status');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['vehicle_id'], 'Vehicles'), ['errorField' => 'vehicle_id']);

        return $rules;
    }

    public function findOverdue(SelectQuery $query): SelectQuery
    {
        return $query
            ->where(function ($exp) {
                return $exp->or([
                    'Reminders.status' => 'overdue',
                    $exp->and([
                        'Reminders.due_date IS NOT' => null,
                        'Reminders.due_date <' => date('Y-m-d'),
                        'Reminders.status !=' => 'completed',
                    ]),
                ]);
            });
    }
}
