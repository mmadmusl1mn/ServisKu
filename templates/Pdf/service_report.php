<?php
/**
 * Service report PDF. A PDF does not use the app layout, so this is a full HTML page.
 *
 * @var \App\View\AppView $this
 * @var array<string, string> $filters
 * @var array<\App\Model\Entity\ServiceRecord> $records
 * @var array<string, float|int> $summary
 * @var array<int, string> $workshops
 */
$date = fn(string $value): string => $value === '' ? 'any date' : date('d M Y', (int)strtotime($value));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ServisKu Service Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1d1d1f; }
        h1 { font-size: 18px; margin: 0; }
        p { color: #6e6e73; margin: 4px 0 14px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f5f5f7; text-align: left; }
        th, td { border-bottom: 1px solid #e5e5ea; padding: 6px; }
        .number { text-align: right; }
        .total td { font-weight: bold; }
    </style>
</head>
<body>
    <h1>ServisKu Service Report</h1>
    <p>
        From <?= h($date($filters['date_from'])) ?> to <?= h($date($filters['date_to'])) ?>.
        Workshop: <?= h($workshops[(int)$filters['workshop_id']] ?? 'All') ?>.
        Printed on <?= date('d M Y') ?>.
    </p>
    <table>
        <thead>
            <tr><th>Date</th><th>Invoice</th><th>Vehicle</th><th>Workshop</th><th>Service</th><th class="number">Labour (RM)</th><th class="number">Total (RM)</th></tr>
        </thead>
        <tbody>
        <?php foreach ($records as $record): ?>
            <tr>
                <td><?= h($record->service_date->format('d M Y')) ?></td>
                <td><?= h($record->invoice_no ?? '—') ?></td>
                <td><?= h($record->vehicle->plate ?? '—') ?></td>
                <td><?= h($record->workshop->name ?? '—') ?></td>
                <td><?= h($record->service_type->name ?? '—') ?></td>
                <td class="number"><?= number_format((float)$record->labour_cost, 2) ?></td>
                <td class="number"><?= number_format((float)$record->total_cost, 2) ?></td>
            </tr>
        <?php endforeach; ?>
            <tr class="total">
                <td colspan="5"><?= $summary['count'] ?> service cards</td>
                <td class="number"><?= number_format($summary['labour'], 2) ?></td>
                <td class="number"><?= number_format($summary['total'], 2) ?></td>
            </tr>
        </tbody>
    </table>
</body>
</html>
