<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateServiceTypeParts extends BaseMigration
{
    public function change(): void
    {
        $this->table('service_type_parts')
            ->addColumn('service_type_id', 'biginteger', ['signed' => false, 'null' => false])
            ->addColumn('part_id', 'biginteger', ['signed' => false, 'null' => false])
            ->addColumn('quantity', 'smallinteger', ['signed' => false, 'null' => false, 'default' => 1])
            ->addIndex(['service_type_id', 'part_id'], ['unique' => true])
            ->addForeignKey('service_type_id', 'service_types', 'id', ['delete' => 'CASCADE'])
            ->addForeignKey('part_id', 'parts', 'id', ['delete' => 'RESTRICT'])
            ->create();
    }
}
