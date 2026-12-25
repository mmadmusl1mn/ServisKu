<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\I18n\Date;

/**
 * Home page after login: totals, two charts, recent service cards and reminders.
 */
class DashboardController extends AppController
{
    /**
     * Collect the numbers for the cards and charts.
     *
     * Each role sees different data:
     * owners see their own vehicles, staff see their workshop, admins see everything.
     *
     * @return void
     */
    public function index(): void
    {
       

    
    }
}
