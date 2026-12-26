<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\I18n\Date;
use Cake\I18n\DateTime;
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

        $this->addBehavior('Timestamp');

        $this->belongsTo('Vehicles', [
            'foreignKey' => 'vehicle_id',
            'joinType' => 'LEFT',
        ]);
        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'LEFT',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('vehicle_id')
            ->allowEmptyString('vehicle_id');

        $validator
            ->scalar('title')
            ->maxLength('title', 150)
            ->requirePresence('title', 'create')
            ->notEmptyString('title');

        $validator
            ->date('due_date')
            ->allowEmptyDate('due_date');

        $validator
            ->integer('due_mileage')
            ->allowEmptyString('due_mileage');

        $validator
            ->scalar('status')
            ->maxLength('status', 30)
            ->notEmptyString('status');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['vehicle_id'], 'Vehicles'), [
            'errorField' => 'vehicle_id',
            'message' => 'Selected vehicle does not exist.',
        ]);

        return $rules;
    }

    public function findOverdue(SelectQuery $query): SelectQuery
    {
        $today = (new Date(DateTime::now()->format('Y-m-d')))->format('Y-m-d');

        return $query->where([
            'Reminders.status NOT IN' => ['done', 'completed', 'dismissed'],
            'Reminders.due_date IS NOT NULL',
            'Reminders.due_date <' => $today,
        ]);
    }
}
