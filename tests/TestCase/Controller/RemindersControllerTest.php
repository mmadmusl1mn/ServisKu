<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use App\Model\Entity\User;
use Cake\Datasource\ConnectionManager;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use Migrations\Migrations;

/**
 * Opens the reminder pages and checks what each user can see and do.
 */
class RemindersControllerTest extends TestCase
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
     * Sign in as one of the sample accounts.
     *
     * @param string $email Email of the account.
     * @return \App\Model\Entity\User
     */
    private function loginAs(string $email): User
    {
        /** @var \App\Model\Entity\User $user */
        $user = $this->fetchTable('Users')->find()->where(['email' => $email])->firstOrFail();
        $this->session(['Auth' => $user]);

        return $user;
    }

    /**
     * A guest must sign in first.
     *
     * @return void
     */
    public function testGuestIsSentToLogin(): void
    {
        $this->get('/reminders');
        $this->assertRedirectContains('/login');
    }

    /**
     * The admin can open the list and the form.
     *
     * @return void
     */
    public function testAdminOpensReminderPages(): void
    {
        $this->loginAs('admin@servisku.my');

        $this->get('/reminders');
        $this->assertResponseOk();
        $this->get('/reminders/add');
        $this->assertResponseOk();
    }

    /**
     * An owner cannot open a reminder of another owner's car.
     *
     * @return void
     */
    public function testOwnerCannotOpenOtherReminder(): void
    {
        $this->loginAs('2023672986@student.uitm.edu.my');

        $this->get('/reminders/edit/1');
        $this->assertResponseCode(403);
    }

    /**
     * The button changes the status to done and saves the time.
     *
     * @return void
     */
    public function testMarkDone(): void
    {
        $this->loginAs('admin@servisku.my');

        $this->post('/reminders/mark-done/1');

        $reminder = $this->fetchTable('Reminders')->get(1);
        $this->assertSame('done', $reminder->status);
        $this->assertNotNull($reminder->completed_at);
    }

    /**
     * The filter shows a reminder due in 5 days, but not one due in 10 days.
     *
     * @return void
     */
    public function testDueInSevenDaysFilter(): void
    {
        $this->loginAs('admin@servisku.my');

        $reminders = $this->fetchTable('Reminders');
        foreach (['Due in five' => '+5 days', 'Due in ten' => '+10 days'] as $title => $when) {
            $reminders->saveOrFail($reminders->newEntity([
                'vehicle_id' => 1,
                'title' => $title,
                'reminder_type' => 'date',
                'due_date' => date('Y-m-d', strtotime($when)),
                'status' => 'open',
            ]));
        }

        $this->get('/reminders?filter=soon');
        $this->assertResponseContains('Due in five');
        $this->assertResponseNotContains('Due in ten');
    }
}
