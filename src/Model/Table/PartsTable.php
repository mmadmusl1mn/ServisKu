<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Table class for `parts`: spare parts catalogue.
 */
class PartsTable extends Table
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

        $this->setTable('parts');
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

        $this->hasMany('ServiceRecordParts', ['foreignKey' => 'part_id']);
        $this->belongsToMany('ServiceRecords', [
            'through' => 'ServiceRecordParts',
        ]);
    }

    /**
     * Check the form input for one part before it reaches the database.
     *
     * @param \Cake\Validation\Validator $validator Empty validator from CakePHP.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('part_no')
            ->maxLength('part_no', 50)
            ->requirePresence('part_no', 'create')
            ->notEmptyString('part_no', 'Part number is required.');

        $validator
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name', 'create')
            ->notEmptyString('name', 'Part name is required.');

        $validator
            ->numeric('unit_price', 'Unit price must be a number.')
            ->range('unit_price', [0, 99999999.99], 'Unit price must be RM 0.00 or more.')
            ->requirePresence('unit_price', 'create')
            ->notEmptyString('unit_price', 'Unit price is required.');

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
        $rules->add($rules->isUnique(['part_no'], 'This part number is already in the catalogue.'));

        return $rules;
    }
}
