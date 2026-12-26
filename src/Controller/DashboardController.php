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
        $user = $this->requireUser();

        // Start with three base queries, then narrow them for the user's role.
        $vehicleQuery = $this->fetchTable('Vehicles')->find();
        $serviceQuery = $this->fetchTable('ServiceRecords')->find()
            ->contain(['Vehicles.VehicleModels', 'Vehicles.Owners', 'Workshops', 'ServiceTypes']);
        $reminderQuery = $this->fetchTable('Reminders')->find()
            ->contain(['Vehicles.VehicleModels', 'Vehicles.Owners']);

        if ($user->isOwner()) {
            $vehicleQuery->where(['Vehicles.user_id' => $user->id]);
            $serviceQuery->where(['Vehicles.user_id' => $user->id]);
            $reminderQuery->where(['Vehicles.user_id' => $user->id]);
        } elseif ($user->isWorkshop()) {
            $serviceQuery->where(['ServiceRecords.workshop_id' => $user->workshop_id ?? 0]);
        }

        // Numbers for the four cards at the top.
        $totalVehicles = (clone $vehicleQuery)->count();
        $totalOwners = $user->isOwner()
            ? 1
            : $this->fetchTable('Users')->find()->where(['role' => 'owner'])->count();
        $openRemindersCount = (clone $reminderQuery)->where(['Reminders.status' => 'open'])->count();
        $overdueRemindersCount = (clone $reminderQuery)->find('overdue')->count();

        $limitDate = Date::today()->addDays(60);
        $expiringVehiclesCount = (clone $vehicleQuery)
            ->where([
                'OR' => [
                    'Vehicles.road_tax_expiry <=' => $limitDate,
                    'Vehicles.insurance_expiry <=' => $limitDate,
                ],
            ])
            ->count();

        // Add up each month and each category for the two charts.
        $allServices = (clone $serviceQuery)
            ->orderBy(['ServiceRecords.service_date' => 'ASC'])
            ->all()
            ->toList();
        $totalServiceRecords = count($allServices);
        $totalRevenue = 0.0;
        $monthlyTotals = [];
        $categoryTotals = [];
        foreach ($allServices as $record) {
            $cost = (float)$record->total_cost;
            $month = $record->service_date->format('M Y');
            $category = ucfirst($record->service_type->category ?? 'other');

            $totalRevenue += $cost;
            $monthlyTotals[$month] = ($monthlyTotals[$month] ?? 0.0) + $cost;
            $categoryTotals[$category] = ($categoryTotals[$category] ?? 0) + 1;
        }
        $monthLabels = array_keys($monthlyTotals);
        $monthTotals = array_map(fn(float $total): float => round($total, 2), array_values($monthlyTotals));
        $categoryLabels = array_keys($categoryTotals);
        $categoryCounts = array_values($categoryTotals);

        // Short lists at the bottom of the page.
        $recentServices = (clone $serviceQuery)
            ->orderBy(['ServiceRecords.service_date' => 'DESC', 'ServiceRecords.id' => 'DESC'])
            ->limit(6)
            ->all()
            ->toList();
        $upcomingReminders = (clone $reminderQuery)
            ->where(['Reminders.status' => 'open'])
            ->orderBy(['Reminders.due_date' => 'ASC'])
            ->limit(6)
            ->all()
            ->toList();

        $this->set(compact(
            'totalVehicles',
            'totalOwners',
            'totalServiceRecords',
            'totalRevenue',
            'openRemindersCount',
            'overdueRemindersCount',
            'expiringVehiclesCount',
            'recentServices',
            'upcomingReminders',
            'monthLabels',
            'monthTotals',
            'categoryLabels',
            'categoryCounts',
        ));
    }
}
