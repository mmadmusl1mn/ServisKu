<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Table class for `users`: accounts: owners, workshop staff and admins.
 */
class UsersTable extends Table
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

        $this->setTable('users');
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

        $this->belongsTo('Workshops', [
            'foreignKey' => 'workshop_id',
        ]);
        $this->hasMany('Vehicles', [
            'foreignKey' => 'user_id',
        ]);
    }

    /**
     * Check the form input for one user before it reaches the database.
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
            ->notEmptyString('name', 'Full name is required.');

        $validator
            ->email('email', false, 'Enter a valid email address.')
            ->maxLength('email', 255)
            ->requirePresence('email', 'create')
            ->notEmptyString('email', 'Email address is required.');

        $validator
            ->scalar('password')
            ->minLength('password', 8, 'Password must be at least 8 characters.')
            ->requirePresence('password', 'create')
            ->notEmptyString('password', 'Password is required.', 'create')
            ->allowEmptyString('password', 'update');

        $validator
            ->inList('role', ['owner', 'workshop', 'admin'], 'Invalid role selected.')
            ->requirePresence('role', 'create')
            ->notEmptyString('role');

        $validator->allowEmptyString('workshop_id');
        $validator->boolean('is_owner')->allowEmptyString('is_owner');
        $validator->scalar('phone')->maxLength('phone', 20)->allowEmptyString('phone');

        return $validator;
    }

    /**
     * Find everyone who can own a vehicle: owners, plus staff and admins who are also an owner.
     *
     * @param \Cake\ORM\Query\SelectQuery $query The query to narrow.
     * @return \Cake\ORM\Query\SelectQuery
     */
    public function findVehicleOwners(SelectQuery $query): SelectQuery
    {
        return $query->where([
            'OR' => [
                $this->aliasField('role') => 'owner',
                $this->aliasField('is_owner') => true,
            ],
        ]);
    }

    /**
     * Check values against rows already in the database (unique values, existing parents).
     *
     * @param \Cake\ORM\RulesChecker $rules Empty rules from CakePHP.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['email'], 'This email address is already registered.'));
        $rules->add($rules->existsIn(['workshop_id'], 'Workshops', ['allowNullableNulls' => true]));

        return $rules;
    }
}
