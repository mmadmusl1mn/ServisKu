<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Lets workshop staff also be vehicle owners, with one account.
 */
class AddIsOwnerToUsers extends BaseMigration
{
    public function change(): void
    {
        $this->table('users')
            ->addColumn('is_owner', 'boolean', [
                'null' => false,
                'default' => false,
                'after' => 'role',
                'comment' => 'Staff who is also a vehicle owner',
            ])
            ->update();
    }
}
