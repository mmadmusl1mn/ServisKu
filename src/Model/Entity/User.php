<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\ORM\Entity;

/**
 * One account.
 */
class User extends Entity
{
    /**
     * Fields that a form is allowed to fill in.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'workshop_id' => true,
        'name' => true,
        'email' => true,
        'phone' => true,
        'password' => true,
        'role' => true,
        'remember_token' => true,
        'created_at' => true,
        'updated_at' => true,
        'workshop' => true,
        'vehicles' => true,
    ];

    /**
     * Fields left out when the entity is turned into an array or JSON.
     *
     * @var array<string>
     */
    protected array $_hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Hash the password automatically, so plain text is never stored.
     *
     * @param string $password Password typed by the user.
     * @return string|null
     */
    protected function _setPassword(string $password): ?string
    {
        if (strlen($password) > 0) {
            return (new DefaultPasswordHasher())->hash($password);
        }

        return null;
    }

    /**
     * Is this a system admin?
     *
     * @return bool
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Is this a workshop staff member?
     *
     * @return bool
     */
    public function isWorkshop(): bool
    {
        return $this->role === 'workshop';
    }

    /**
     * Is this a vehicle owner?
     *
     * @return bool
     */
    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }
}
