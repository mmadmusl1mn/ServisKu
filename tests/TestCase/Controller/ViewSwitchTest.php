<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use Cake\Datasource\ConnectionManager;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use Migrations\Migrations;

/**
 * Checks who can change between the Admin, Workshop and Owner views.
 */
class ViewSwitchTest extends TestCase
{
    use IntegrationTestTrait;

    /**
     * Load the sample data again before every test. Only the test database is used.
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();

        $connection = ConnectionManager::get('test');
        $connection->execute('SET FOREIGN_KEY_CHECKS = 0');
        foreach ($connection->getSchemaCollection()->listTablesWithoutViews() as $table) {
            if (!in_array($table, ['cake_migrations', 'phinxlog'], true)) {
                $connection->execute("TRUNCATE TABLE `{$table}`");
            }
        }
        $connection->execute('SET FOREIGN_KEY_CHECKS = 1');

        (new Migrations(['connection' => 'test']))->seed(['seed' => 'ServisKuSeed']);
        $this->enableCsrfToken();
    }

    /**
     * Sign in as one of the sample accounts, in the given view.
     *
     * @param int $id Id of the account: 2 admin, 3 staff and owner, 4 staff, 5 owner.
     * @param string|null $view View chosen with the switch.
     * @return void
     */
    private function loginAs(int $id, ?string $view = null): void
    {
        $this->session(['Auth' => $this->fetchTable('Users')->get($id), 'ActiveView' => $view]);
    }

    /**
     * Plain owners have no switch, staff never see Admin, and views not active yet are grey.
     *
     * @return void
     */
    public function testWhoSeesTheSwitch(): void
    {
        // Account id => [buttons, how many of them are grey].
        $expected = [
            2 => [['admin', 'workshop', 'owner'], 2],
            3 => [['workshop', 'owner'], 0],
            4 => [['workshop', 'owner'], 1],
            5 => [[], 0],
        ];
        foreach ($expected as $id => [$buttons, $grey]) {
            $this->loginAs($id);
            $this->get('/dashboard');
            $this->assertResponseOk();
            $body = (string)$this->_response->getBody();
            preg_match_all('/name="view" value="(\w+)"/', $body, $found);
            $this->assertSame($buttons, $found[1]);
            $this->assertSame($grey, substr_count($body, 'disabled data-hint='));
        }
    }

    /**
     * Staff in Owner view lose the staff pages and see only their own vehicles.
     *
     * @return void
     */
    public function testStaffInOwnerView(): void
    {
        $this->loginAs(3);
        $this->post('/users/switch-view', ['view' => 'owner']);
        $this->assertRedirectContains('/');
        $this->assertSession('owner', 'ActiveView');

        $this->loginAs(3, 'owner');
        $this->get('/vehicles');
        $this->assertResponseNotContains('VKB 8821');
        $this->get('/vehicles/view/1');
        $this->assertResponseCode(403);
        $this->get('/service-records/add');
        $this->assertResponseCode(403);
        // The account itself is still workshop staff.
        $this->assertSame('workshop', $this->fetchTable('Users')->get(3)->role);
    }

    /**
     * An owner who is given a workshop can open Workshop view, but never Admin view.
     *
     * @return void
     */
    public function testOwnerWithWorkshop(): void
    {
        $this->loginAs(2);
        $this->post('/users/edit/5', [
            'name' => 'Adila', 'email' => 'adila@example.test', 'role' => 'owner', 'workshop_id' => '1',
        ]);
        $this->assertRedirectContains('/users');

        $this->loginAs(5);
        $this->post('/users/switch-view', ['view' => 'admin']);
        $this->assertResponseCode(403);

        $this->loginAs(5, 'workshop');
        $this->get('/service-records/add');
        $this->assertResponseOk();
        $this->get('/users');
        $this->assertResponseCode(403);
    }

    /**
     * A view that is not set up is refused, also when it is already in the session.
     *
     * @return void
     */
    public function testViewNotSetUpIsRefused(): void
    {
        $this->loginAs(4);
        $this->post('/users/switch-view', ['view' => 'owner']);
        $this->assertResponseCode(403);

        $this->loginAs(5, 'admin');
        $this->get('/users');
        $this->assertResponseCode(403);
    }

    /**
     * An admin opens Workshop and Owner view only after activating them for the own account.
     *
     * @return void
     */
    public function testAdminActivatesViews(): void
    {
        foreach (['workshop', 'owner'] as $view) {
            $this->loginAs(2);
            $this->post('/users/switch-view', ['view' => $view]);
            $this->assertResponseCode(403);
        }

        $this->post('/users/edit/2', [
            'name' => 'Admin', 'email' => 'admin@servisku.my', 'role' => 'admin', 'workshop_id' => '1', 'is_owner' => '1',
        ]);
        $this->assertRedirectContains('/users');

        foreach (['workshop', 'owner'] as $view) {
            $this->loginAs(2);
            $this->post('/users/switch-view', ['view' => $view]);
            $this->assertSession($view, 'ActiveView');
        }
    }

    /**
     * Staff still work with the cards of their own workshop only.
     *
     * @return void
     */
    public function testStaffStayInTheirWorkshop(): void
    {
        $this->loginAs(4);
        $this->get('/service-records');
        $this->assertResponseContains('INV-2026-11-0519');
        $this->assertResponseNotContains('INV-2026-10-0412');
        $this->get('/service-records/edit/1');
        $this->assertResponseCode(403);
    }

    /**
     * Owner access cannot be removed from staff who still have vehicles.
     *
     * @return void
     */
    public function testOwnerAccessStaysWithVehicles(): void
    {
        $this->fetchTable('Vehicles')->updateAll(['user_id' => 3], ['id' => 1]);
        $form = ['name' => 'Faizal', 'email' => 'faizal@servisku.my', 'role' => 'workshop', 'workshop_id' => '1'];

        $this->loginAs(2);
        $this->post('/users/edit/3', $form);
        $this->assertResponseContains('still has registered vehicles');
        $this->assertTrue($this->fetchTable('Users')->get(3)->is_owner);
    }
}
