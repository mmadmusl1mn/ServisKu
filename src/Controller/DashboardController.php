<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Home page after login.
 */
class DashboardController extends AppController
{
    /**
     * Show the dashboard to logged-in users.
     *
     * @return void
     */
    public function index(): void
    {
        $this->requireUser();
    }
}
