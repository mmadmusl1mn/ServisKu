<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $authUser
 */
$this->assign('title', 'Dashboard');
$this->assign('page_title', 'Dashboard');
?>
<div class="sk-hero">
    <div>
        <div class="sk-eyebrow">Overview</div>
        <h2 class="sk-hero-title">Welcome back, <?= h(explode(' ', trim($authUser->name))[0]) ?>.</h2>
        <p class="sk-hero-subtitle">
            <?= $authUser->isOwner()
                ? 'Track your vehicles, maintenance history, and upcoming service reminders at a glance.'
                : 'Monitor workshop service cards, fleet health, revenue, and upcoming customer reminders.' ?>
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?php if ($authUser->isOwner()): ?>
            <a href="<?= $this->Url->build(['controller' => 'Vehicles', 'action' => 'add']) ?>" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Register Vehicle
            </a>
        <?php else: ?>
            <a href="<?= $this->Url->build(['controller' => 'ServiceRecords', 'action' => 'add']) ?>" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>New Service Card
            </a>
            <a href="<?= $this->Url->build(['controller' => 'Reports', 'action' => 'index']) ?>" class="btn sk-btn-tonal">
                <i class="bi bi-bar-chart-line me-1"></i>Reports
            </a>
        <?php endif; ?>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card h-100">
            <div class="card-body d-flex align-items-start justify-content-between gap-3">
                <div>
                    <div class="kpi-label"><?= $authUser->isOwner() ? 'My Vehicles' : 'Registered Vehicles' ?></div>
                    <div class="kpi-value mt-2"><?= (int) $totalVehicles ?></div>
                    <div class="kpi-sub"><?= (int) $expiringVehiclesCount ?> road tax / ins due &le;60d</div>
                </div>
                <div class="kpi-icon kpi-icon-blue"><i class="bi bi-car-front-fill"></i></div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card h-100">
            <div class="card-body d-flex align-items-start justify-content-between gap-3">
                <div>
                    <div class="kpi-label"><?= $authUser->isOwner() ? 'Total Maintenance Spend' : 'Service Revenue' ?></div>
                    <div class="kpi-value mt-2 text-nowrap"><span class="fs-6"></span> <?= number_format((float) $totalRevenue, 2) ?></div>
                    <div class="kpi-sub"><?= (int) $totalServiceRecords ?> service cards recorded</div>
                </div>
                <div class="kpi-icon kpi-icon-green"><i class="bi bi-cash-stack"></i></div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card h-100">
            <div class="card-body d-flex align-items-start justify-content-between gap-3">
                <div>
                    <div class="kpi-label">Open Reminders</div>
                    <div class="kpi-value mt-2"><?= (int) $openRemindersCount ?></div>
                    <div class="kpi-sub <?= $overdueRemindersCount > 0 ? 'text-danger fw-semibold' : '' ?>">
                        <?= (int) $overdueRemindersCount ?> overdue now
                    </div>
                </div>
                <div class="kpi-icon kpi-icon-red"><i class="bi bi-bell-fill"></i></div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card h-100">
            <div class="card-body d-flex align-items-start justify-content-between gap-3">
                <div>
                    <div class="kpi-label"><?= $authUser->isOwner() ? 'Quick Action' : 'Vehicle Owners' ?></div>
                    <?php if ($authUser->isOwner()): ?>
                        <div class="mt-3">
                            <a href="<?= $this->Url->build(['controller' => 'Reminders', 'action' => 'add']) ?>" class="btn btn-sm sk-btn-tonal">
                                <i class="bi bi-bell me-1"></i>Add Reminder
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="kpi-value mt-2"><?= (int) $totalOwners ?></div>
                        <div class="kpi-sub">Active customer accounts</div>
                    <?php endif; ?>
                </div>
                <div class="kpi-icon kpi-icon-amber"><i class="bi bi-people-fill"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Monthly Service <?= $authUser->isOwner() ? 'Spend' : 'Revenue' ?> (RM)</span>
                <a href="<?= $this->Url->build(['controller' => 'Reports', 'action' => 'index']) ?>" class="btn btn-sm sk-btn-tonal">Open Reports</a>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="125"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header">Services by Category</div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="categoryChart" height="180"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Recent Service Cards</span>
                <a href="<?= $this->Url->build(['controller' => 'ServiceRecords', 'action' => 'index']) ?>" class="btn btn-sm sk-btn-tonal">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th><button type="button" class="sk-sort">Invoice</button></th>
                            <th><button type="button" class="sk-sort">Vehicle</button></th>
                            <th><button type="button" class="sk-sort">Service Type</button></th>
                            <th class="text-end"><button type="button" class="sk-sort">Total (RM)</button></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($recentServices)): ?>
                        <tr>
                            <td colspan="4">
                                <div class="sk-empty-state">
                                    <div class="sk-empty-icon"><i class="bi bi-clipboard2"></i></div>
                                    <div class="fw-medium">No service records yet</div>
                                    <div class="small text-muted mt-1">Completed service cards will appear here.</div>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($recentServices as $sr): ?>
                            <tr>
                                <td>
                                    <a href="<?= $this->Url->build(['controller' => 'ServiceRecords', 'action' => 'view', $sr->id]) ?>" class="fw-semibold text-decoration-none">
                                        <code><?= h($sr->invoice_no ?? '#' . $sr->id) ?></code>
                                    </a>
                                    <div class="small text-muted mt-1"><?= h($sr->service_date->format('d M Y')) ?></div>
                                </td>
                                <td>
                                    <span class="plate-badge"><?= h($sr->vehicle->plate) ?></span>
                                    <div class="small text-muted mt-1"><?= h($sr->vehicle->vehicle_model->full_name) ?></div>
                                </td>
                                <td class="small">
                                    <div class="fw-medium"><?= h($sr->service_type?->name ?? 'General Service') ?></div>
                                    <div class="text-muted"><?= h($sr->workshop?->name ?? '—') ?></div>
                                </td>
                                <td class="text-end fw-semibold tabular-nums"><?= number_format((float) $sr->total_cost, 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Open Maintenance Reminders</span>
                <a href="<?= $this->Url->build(['controller' => 'Reminders', 'action' => 'index']) ?>" class="btn btn-sm sk-btn-tonal">View All</a>
            </div>
            <div class="list-group list-group-flush">
                <?php if (empty($upcomingReminders)): ?>
                    <div class="sk-empty-state">
                        <div class="sk-empty-icon"><i class="bi bi-bell-slash"></i></div>
                        <div class="fw-medium">All caught up</div>
                        <div class="small text-muted mt-1">No open maintenance reminders right now.</div>
                    </div>
                <?php else: ?>
                    <?php foreach ($upcomingReminders as $rem): ?>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <span class="plate-badge"><?= h($rem->vehicle->plate) ?></span>
                                    <span class="small fw-semibold ms-1"><?= h($rem->title) ?></span>
                                    <div class="text-muted mt-1" style="font-size: 0.78rem;">
                                        <?= h(ucfirst($rem->reminder_type)) ?>
                                        <?php if ($rem->due_date): ?> &bull; Due <?= h($rem->due_date->format('d M Y')) ?><?php endif; ?>
                                        <?php if ($rem->due_mileage): ?> &bull; <?= number_format((int) $rem->due_mileage) ?> km<?php endif; ?>
                                    </div>
                                </div>
                                <span class="badge <?= $rem->isOverdue() ? 'text-bg-danger' : 'text-bg-primary' ?>">
                                    <?= $rem->isOverdue() ? 'Overdue' : 'Open' ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php $this->append('scriptBottom'); ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    Chart.defaults.font.family = '-apple-system, BlinkMacSystemFont, "SF Pro Text", "Inter", sans-serif';

    // Read the chart colours from the CSS variables, so the charts follow light and dark mode.
    const css = (name) => getComputedStyle(document.documentElement).getPropertyValue(name).trim();
    const categoryColors = () => [css('--sk-chart-1'), '#34c759', '#ff9f0a', '#af52de', css('--sk-chart-5')];
    Chart.defaults.color = css('--sk-text-secondary');
    let revenueChart = null;
    let categoryChart = null;

    const revCtx = document.getElementById('revenueChart');
    if (revCtx) {
        revenueChart = new Chart(revCtx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($monthLabels) ?>,
                datasets: [{
                    label: 'Total Cost (RM)',
                    data: <?= json_encode($monthTotals) ?>,
                    backgroundColor: css('--sk-chart-1'),
                    hoverBackgroundColor: css('--sk-accent-hover'),
                    borderRadius: 8,
                    borderSkipped: false,
                    maxBarThickness: 38
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(29, 29, 31, 0.92)',
                        padding: 10,
                        cornerRadius: 10,
                        displayColors: false
                    }
                },
                scales: {
                    x: { grid: { display: false }, border: { display: false } },
                    y: {
                        beginAtZero: true,
                        grid: { color: css('--sk-chart-grid') },
                        border: { display: false }
                    }
                }
            }
        });
    }

    const catCtx = document.getElementById('categoryChart');
    if (catCtx) {
        categoryChart = new Chart(catCtx, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode($categoryLabels) ?>,
                datasets: [{
                    data: <?= json_encode($categoryCounts) ?>,
                    backgroundColor: categoryColors(),
                    borderWidth: 2,
                    borderColor: css('--sk-bg-secondary'),
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                cutout: '66%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { usePointStyle: true, pointStyle: 'circle', padding: 16 }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(29, 29, 31, 0.92)',
                        padding: 10,
                        cornerRadius: 10
                    }
                }
            }
        });
    }

    // Recolour the charts when the dark mode switch is used (event sent by theme.js).
    document.addEventListener('sk:theme', () => {
        const text = css('--sk-text-secondary');
        if (revenueChart) {
            const bars = revenueChart.data.datasets[0];
            bars.backgroundColor = css('--sk-chart-1');
            bars.hoverBackgroundColor = css('--sk-accent-hover');
            revenueChart.options.color = text;
            revenueChart.options.scales.x.ticks.color = text;
            revenueChart.options.scales.y.ticks.color = text;
            revenueChart.options.scales.y.grid.color = css('--sk-chart-grid');
            revenueChart.update();
        }
        if (categoryChart) {
            const slices = categoryChart.data.datasets[0];
            slices.backgroundColor = categoryColors();
            slices.borderColor = css('--sk-bg-secondary');
            categoryChart.options.plugins.legend.labels.color = text;
            categoryChart.update();
        }
    });
});
</script>
<?php $this->end(); ?>
