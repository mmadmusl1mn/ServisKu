<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class WorkshopsTable extends Table
{
    /**
     * @inheritDoc
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('workshops');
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

        $this->hasMany('Users', ['foreignKey' => 'workshop_id']);
        $this->hasMany('ServiceRecords', ['foreignKey' => 'workshop_id']);
    }

    /**
     * @inheritDoc
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name', 'create')
            ->notEmptyString('name', 'Workshop name is required.');

        $validator
            ->scalar('city')
            ->maxLength('city', 100)
            ->requirePresence('city', 'create')
            ->notEmptyString('city', 'City is required.');

        $validator->scalar('postcode')->maxLength('postcode', 5)->allowEmptyString('postcode');
        $validator->scalar('phone')->maxLength('phone', 20)->allowEmptyString('phone');
        $validator->email('email')->allowEmptyString('email');
        $validator->boolean('is_authorised')->allowEmptyString('is_authorised');

        return $validator;
    }
}
