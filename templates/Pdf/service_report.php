<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ServisKu Summary Report</title>
    <style>
        @page { margin: 22px 26px; }
        body {
            font-family: DejaVu Sans, Helvetica, Arial, sans-serif;
            font-size: 9.5px;
            line-height: 1.4;
            color: #1d1d1f;
            margin: 0;
            padding: 0;
        }
        table { width: 100%; border-collapse: collapse; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }

        /* Header */
        .header-table {
            border-bottom: 1px solid #e5e5ea;
            margin-bottom: 16px;
        }
        .header-table td { vertical-align: top; padding-bottom: 12px; }
        .brand-mark {
            font-size: 18px;
            font-weight: bold;
            color: #1d1d1f;
            letter-spacing: -0.4px;
        }
        .brand-sub {
            font-size: 8px;
            color: #86868b;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-top: 2px;
        }
        .doc-eyebrow {
            font-size: 7.5px;
            font-weight: bold;
            color: #0071e3;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .doc-title {
            font-size: 14px;
            font-weight: bold;
            color: #1d1d1f;
            margin: 2px 0;
        }
        .doc-meta {
            font-size: 8.5px;
            color: #6e6e73;
        }

        /* Bento KPI Row */
        .kpi-grid {
            border-collapse: separate;
            border-spacing: 8px 0;
            margin-left: -8px;
            margin-right: -8px;
            width: 102%;
            margin-bottom: 16px;
        }
        .kpi-tile {
            background: #f5f5f7;
            border: 1px solid #e5e5ea;
            border-radius: 8px;
            padding: 10px 12px;
            width: 25%;
            vertical-align: top;
        }
        .kpi-lbl {
            font-size: 7.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            color: #86868b;
        }
        .kpi-val {
            font-size: 14px;
            font-weight: bold;
            color: #1d1d1f;
            margin-top: 4px;
        }
        .kpi-val-accent {
            color: #0071e3;
        }

        /* Data Table */
        .data {
            border: 1px solid #e5e5ea;
            margin-bottom: 14px;
        }
        .data thead th {
            background: #fbfbfd;
            color: #6e6e73;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 8px 7px;
            text-align: left;
            border-bottom: 1px solid #d2d2d7;
        }
        .data tbody td {
            padding: 7px 7px;
            border-bottom: 1px solid #ececf0;
            vertical-align: middle;
        }
        .code-chip {
            font-family: DejaVu Sans Mono, monospace;
            font-size: 8.5px;
            background: #f2f2f7;
            color: #1d1d1f;
            padding: 1px 4px;
            border-radius: 3px;
        }
        .plate-pill {
            display: inline-block;
            background: #1d1d1f;
            color: #ffffff;
            font-family: DejaVu Sans Mono, monospace;
            font-size: 8.5px;
            font-weight: bold;
            padding: 2px 6px;
            border-radius: 4px;
            letter-spacing: 0.4px;
        }
        .pill {
            display: inline-block;
            font-size: 7.5px;
            font-weight: bold;
            padding: 2px 6px;
            border-radius: 99px;
            background: #f2f2f7;
            color: #1d1d1f;
        }
        .pill-success {
            background: #e6f7ec;
            color: #1d8348;
        }
        .total-row td {
            background: #f5f5f7;
            font-weight: bold;
            padding: 9px 7px;
            border-top: 1px solid #d2d2d7;
            border-bottom: none;
            color: #1d1d1f;
        }
        .total-accent {
            color: #0071e3 !important;
        }

        /* Footer */
        .footer {
            font-size: 8px;
            color: #86868b;
            border-top: 1px solid #e5e5ea;
            padding-top: 8px;
            margin-top: 12px;
        }
    </style>
</head>
<body>

<table class="header-table">
    <tr>
        <td width="50%">
            <div class="brand-mark">ServisKu</div>
            <div class="brand-sub">Vehicle Care &amp; Maintenance Platform</div>
        </td>
        <td width="50%" class="text-right">
            <div class="doc-eyebrow">Analytics Export</div>
            <div class="doc-title">Service &amp; Cost Summary Report</div>
            <div class="doc-meta">Generated: <?= date('d M Y, h:i A') ?> &bull; <?= (int) $summary['count'] ?> service record(s)</div>
            <div class="doc-meta">Filters: <?= h($filterText) ?></div>
        </td>
    </tr>
</table>

<table class="kpi-grid">
    <tr>
        <td class="kpi-tile">
            <div class="kpi-lbl">Total Service Visits</div>
            <div class="kpi-val"><?= (int) $summary['count'] ?></div>
        </td>
        <td class="kpi-tile">
            <div class="kpi-lbl">Parts Total</div>
            <div class="kpi-val">RM <?= number_format((float) $summary['total_parts'], 2) ?></div>
        </td>
        <td class="kpi-tile">
            <div class="kpi-lbl">Labour Total</div>
            <div class="kpi-val">RM <?= number_format((float) $summary['total_labour'], 2) ?></div>
        </td>
        <td class="kpi-tile">
            <div class="kpi-lbl">Grand Total Invoiced</div>
            <div class="kpi-val kpi-val-accent">RM <?= number_format((float) $summary['grand_total'], 2) ?></div>
        </td>
    </tr>
</table>

<table class="data">
    <thead>
        <tr>
            <th>Invoice No.</th>
            <th>Date</th>
            <th>Plate</th>
            <th>Vehicle Model</th>
            <th>Owner</th>
            <th>Workshop</th>
            <th>Service Type</th>
            <th class="text-right">Parts (RM)</th>
            <th class="text-right">Labour (RM)</th>
            <th class="text-right">Total (RM)</th>
            <th>Pay / War</th>
        </tr>
    </thead>
    <tbody>
    <?php if (empty($records)): ?>
        <tr><td colspan="11" class="text-center" style="padding: 18px; color: #86868b;">No records match the selected filters.</td></tr>
    <?php else: ?>
        <?php foreach ($records as $sr): ?>
            <tr>
                <td><span class="code-chip"><?= h($sr->invoice_no ?? '#' . $sr->id) ?></span></td>
                <td style="white-space:nowrap; color:#6e6e73;"><?= h($sr->service_date->format('d M Y')) ?></td>
                <td><span class="plate-pill"><?= h($sr->vehicle->plate) ?></span></td>
                <td><?= h($sr->vehicle->vehicle_model->full_name) ?></td>
                <td><?= h($sr->vehicle->owner->name) ?></td>
                <td style="color:#6e6e73;"><?= h($sr->workshop?->name ?? '—') ?></td>
                <td><?= h($sr->service_type?->name ?? 'General') ?></td>
                <td class="text-right"><?= number_format((float) $sr->parts_cost, 2) ?></td>
                <td class="text-right"><?= number_format((float) $sr->labour_cost, 2) ?></td>
                <td class="text-right" style="font-weight:bold;"><?= number_format((float) $sr->total_cost, 2) ?></td>
                <td style="white-space:nowrap;">
                    <span class="pill"><?= h(strtoupper($sr->payment_method ?? '-')) ?></span>
                    <?php if ($sr->under_warranty): ?><span class="pill pill-success">W</span><?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        <tr class="total-row">
            <td colspan="7" class="text-right" style="color:#6e6e73; text-transform:uppercase; font-size:8.5px; letter-spacing:0.5px;">Grand Total (<?= (int) $summary['count'] ?> visits)</td>
            <td class="text-right">RM <?= number_format((float) $summary['total_parts'], 2) ?></td>
            <td class="text-right">RM <?= number_format((float) $summary['total_labour'], 2) ?></td>
            <td class="text-right total-accent">RM <?= number_format((float) $summary['grand_total'], 2) ?></td>
            <td></td>
        </tr>
    <?php endif; ?>
    </tbody>
</table>

<table class="footer">
    <tr>
        <td>ServisKu &mdash; Car Service &amp; Maintenance Management System</td>
        <td class="text-right">IMS566 Group Project &bull; CakePHP 5 (PHP <?= PHP_VERSION ?>)</td>
    </tr>
</table>

</body>
</html>
