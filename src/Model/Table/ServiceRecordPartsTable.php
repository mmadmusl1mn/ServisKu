<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Table class for `service_record_parts`: parts used on each service card (joins service_records and parts).
 */
class ServiceRecordPartsTable extends Table
{
    /**
     *  Sets up the service_record_parts table. Each row is one part used on one service card.
     *
     * @param array<string, mixed> $config Table settings from CakePHP.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('service_record_parts');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp', [
            'events' => [
                'Model.beforeSave' => [
                    'created_at' => 'new',
                    'updated_at' => 'always',
                ],
            ],
        ]);

        $this->belongsTo('ServiceRecords', ['foreignKey' => 'service_record_id']);
        $this->belongsTo('Parts', ['foreignKey' => 'part_id']);
    }

    /**
     * Check the form input for one line item before it reaches the database.
     *
     * @param \Cake\Validation\Validator $validator Empty validator from CakePHP.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator->notEmptyString('part_id', 'Choose a part.');

        $validator
            ->integer('quantity')
            ->range('quantity', [1, 999], 'Quantity must be between 1 and 999.');

        $validator
            ->numeric('unit_price')
            ->range('unit_price', [0, 99999999.99], 'Unit price must be RM 0.00 or more.');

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
        $rules->add($rules->existsIn(['service_record_id'], 'ServiceRecords'));
        $rules->add($rules->existsIn(['part_id'], 'Parts', 'Choose a part from the catalogue.'));

        return $rules;
    }
}
