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
     * Name shown for each view, in the order of the switch in the menu.
     *
     * @var array<string, string>
     */
    public const VIEWS = [
        'admin' => 'Admin',
        'workshop' => 'Workshop',
        'owner' => 'Owner',
    ];

    /**
     * The view chosen with the switch, or null to use the account's own role.
     */
    private ?string $chosenView = null;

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
        'is_owner' => true,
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
     * List the views this account can open. The highest role comes first.
     *
     * - Admins and owners get the Workshop view when the account has an assigned workshop.
     * - Admins and staff get the Owner view when "Also a vehicle owner" is ticked.
     * - Only an admin account has the Admin view.
     *
     * @return array<string>
     */
    public function availableViews(): array
    {
        $views = [];
        if ($this->role === 'admin') {
            $views[] = 'admin';
        }
        if ($this->role === 'workshop' || $this->workshop_id !== null) {
            $views[] = 'workshop';
        }
        if ($this->role === 'owner' || $this->is_owner) {
            $views[] = 'owner';
        }

        return $views;
    }

    /**
     * List the buttons of the view switch, including views that are not active yet (grey).
     *
     * Admins see all three. Staff never see Admin. Owners without a workshop have no switch.
     *
     * @return array<string>
     */
    public function switchViews(): array
    {
        return match ($this->role) {
            'admin' => ['admin', 'workshop', 'owner'],
            'workshop' => ['workshop', 'owner'],
            default => $this->workshop_id !== null ? ['workshop', 'owner'] : [],
        };
    }

    /**
     * Use another view for this page. A view the account cannot open is ignored.
     *
     * The role in the database never changes.
     *
     * @param string|null $view One of the keys of VIEWS.
     * @return void
     */
    public function useView(?string $view): void
    {
        $this->chosenView = in_array($view, $this->availableViews(), true) ? $view : null;
    }

    /**
     * Get the view in use now: 'admin', 'workshop' or 'owner'.
     *
     * @return string
     */
    public function currentView(): string
    {
        return $this->chosenView ?? (string)$this->role;
    }

    /**
     * Is the user working as a system admin now?
     *
     * @return bool
     */
    public function isAdmin(): bool
    {
        return $this->currentView() === 'admin';
    }

    /**
     * Is the user working as workshop staff now?
     *
     * @return bool
     */
    public function isWorkshop(): bool
    {
        return $this->currentView() === 'workshop';
    }

    /**
     * Is the user working as a vehicle owner now?
     *
     * @return bool
     */
    public function isOwner(): bool
    {
        return $this->currentView() === 'owner';
    }
}
