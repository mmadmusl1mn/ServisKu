<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Service Invoice <?= h($serviceRecord->invoice_no ?? '#' . $serviceRecord->id) ?></title>
    <style>
        @page { margin: 28px 32px; }
        body {
            font-family: DejaVu Sans, Helvetica, Arial, sans-serif;
            font-size: 10.5px;
            line-height: 1.45;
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
            padding-bottom: 16px;
            margin-bottom: 20px;
        }
        .header-table td { vertical-align: top; padding-bottom: 16px; }
        .brand-mark {
            font-size: 20px;
            font-weight: bold;
            color: #1d1d1f;
            letter-spacing: -0.5px;
            margin: 0;
        }
        .brand-sub {
            font-size: 8.5px;
            color: #86868b;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-top: 2px;
        }
        .doc-eyebrow {
            font-size: 8px;
            font-weight: bold;
            color: #0071e3;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .doc-number {
            font-size: 16px;
            font-weight: bold;
            color: #1d1d1f;
            margin: 2px 0;
        }
        .doc-meta {
            font-size: 9px;
            color: #6e6e73;
        }

        /* Info Cards */
        .meta-grid {
            margin-bottom: 20px;
            border-collapse: separate;
            border-spacing: 10px 0;
            margin-left: -10px;
            margin-right: -10px;
            width: 103%;
        }
        .meta-card {
            background: #f5f5f7;
            border: 1px solid #e5e5ea;
            border-radius: 10px;
            padding: 12px 14px;
            vertical-align: top;
            width: 50%;
        }
        .eyebrow {
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #86868b;
            margin-bottom: 5px;
        }
        .meta-strong {
            font-size: 11.5px;
            font-weight: bold;
            color: #1d1d1f;
            margin-bottom: 2px;
        }
        .meta-sub {
            font-size: 9.5px;
            color: #6e6e73;
            margin-top: 2px;
        }
        .plate-pill {
            display: inline-block;
            background: #1d1d1f;
            color: #ffffff;
            font-family: DejaVu Sans Mono, monospace;
            font-size: 9.5px;
            font-weight: bold;
            padding: 2px 7px;
            border-radius: 4px;
            letter-spacing: 0.6px;
            margin-right: 5px;
        }

        /* Summary Strip */
        .strip-table {
            border: 1px solid #e5e5ea;
            border-radius: 10px;
            margin-bottom: 22px;
            background: #fbfbfd;
        }
        .strip-table td {
            padding: 10px 14px;
            vertical-align: top;
            border-right: 1px solid #ececf0;
        }
        .strip-table td:last-child { border-right: none; }
        .pill {
            display: inline-block;
            font-size: 8.5px;
            font-weight: bold;
            padding: 2px 8px;
            border-radius: 99px;
            background: #f2f2f7;
            color: #1d1d1f;
        }
        .pill-success {
            background: #e6f7ec;
            color: #1d8348;
        }

        /* Section Title */
        .section-heading {
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.9px;
            color: #86868b;
            margin: 0 0 8px 0;
        }

        /* Line Items Table */
        .items {
            border: 1px solid #e5e5ea;
            margin-bottom: 18px;
        }
        .items thead th {
            background: #fbfbfd;
            color: #6e6e73;
            font-size: 8.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding: 9px 11px;
            text-align: left;
            border-bottom: 1px solid #d2d2d7;
        }
        .items tbody td {
            padding: 9px 11px;
            border-bottom: 1px solid #ececf0;
            color: #1d1d1f;
        }
        .code-chip {
            font-family: DejaVu Sans Mono, monospace;
            font-size: 9px;
            background: #f2f2f7;
            color: #1d1d1f;
            padding: 2px 5px;
            border-radius: 4px;
        }
        .labour-row td {
            background: #fbfbfd;
            color: #6e6e73;
        }
        .total-row td {
            background: #f5f5f7;
            font-weight: bold;
            font-size: 12px;
            padding: 12px 11px;
            border-top: 1px solid #d2d2d7;
            border-bottom: none;
            color: #1d1d1f;
        }
        .total-amount {
            color: #0071e3 !important;
            font-size: 13.5px !important;
        }

        /* Notes Box */
        .notes-box {
            background: #f5f5f7;
            border: 1px solid #e5e5ea;
            border-radius: 8px;
            padding: 10px 14px;
            margin-bottom: 18px;
            font-size: 9.5px;
            color: #6e6e73;
        }
        .notes-box strong { color: #1d1d1f; }

        /* Footer */
        .footer {
            margin-top: 24px;
            border-top: 1px solid #e5e5ea;
            padding-top: 10px;
            font-size: 8.5px;
            color: #86868b;
        }
    </style>
</head>
<body>

<table class="header-table">
    <tr>
        <td width="55%">
            <div class="brand-mark">ServisKu</div>
            <div class="brand-sub">Vehicle Care &amp; Maintenance Platform</div>
        </td>
        <td width="45%" class="text-right">
            <div class="doc-eyebrow">Official Service Invoice</div>
            <div class="doc-number"><?= h($serviceRecord->invoice_no ?? '#' . $serviceRecord->id) ?></div>
            <div class="doc-meta">
                Service Date: <?= h($serviceRecord->service_date->format('d M Y')) ?> &bull;
                Issued: <?= date('d M Y, h:i A') ?>
            </div>
        </td>
    </tr>
</table>

<table class="meta-grid">
    <tr>
        <td class="meta-card">
            <div class="eyebrow">Vehicle &amp; Owner</div>
            <div class="meta-strong">
                <span class="plate-pill"><?= h($serviceRecord->vehicle->plate) ?></span>
                <?= h($serviceRecord->vehicle->vehicle_model->full_name) ?> (<?= (int) $serviceRecord->vehicle->year ?>)
            </div>
            <div class="meta-sub">Owner: <strong style="color:#1d1d1f;"><?= h($serviceRecord->vehicle->owner->name) ?></strong></div>
            <div class="meta-sub">Contact: <?= h($serviceRecord->vehicle->owner->phone ?: $serviceRecord->vehicle->owner->email) ?></div>
            <div class="meta-sub">Chassis No.: <?= h($serviceRecord->vehicle->chassis_no ?: '—') ?></div>
        </td>
        <td class="meta-card">
            <div class="eyebrow">Workshop Details</div>
            <div class="meta-strong"><?= h($serviceRecord->workshop?->name ?? 'Independent Workshop') ?></div>
            <?php if ($serviceRecord->workshop): ?>
                <div class="meta-sub"><?= h($serviceRecord->workshop->address) ?></div>
                <div class="meta-sub"><?= h($serviceRecord->workshop->postcode) ?> <?= h($serviceRecord->workshop->city) ?><?= $serviceRecord->workshop->state ? ', ' . h($serviceRecord->workshop->state) : '' ?></div>
                <div class="meta-sub">Tel: <?= h($serviceRecord->workshop->phone ?: '—') ?></div>
            <?php endif; ?>
        </td>
    </tr>
</table>

<table class="strip-table">
    <tr>
        <td width="34%">
            <div class="eyebrow">Service Package</div>
            <div style="font-weight:bold;"><?= h($serviceRecord->service_type?->name ?? 'General Service') ?></div>
        </td>
        <td width="22%">
            <div class="eyebrow">Odometer</div>
            <div style="font-weight:bold;"><?= number_format((int) $serviceRecord->mileage) ?> km</div>
        </td>
        <td width="22%">
            <div class="eyebrow">Technician</div>
            <div style="font-weight:bold;"><?= h($serviceRecord->technician_name ?: '—') ?></div>
        </td>
        <td width="22%">
            <div class="eyebrow">Payment &amp; Warranty</div>
            <div>
                <span class="pill"><?= h(strtoupper($serviceRecord->payment_method ?? 'Pending')) ?></span>
                <?php if ($serviceRecord->under_warranty): ?>
                    <span class="pill pill-success">Warranty</span>
                <?php endif; ?>
            </div>
        </td>
    </tr>
</table>

<div class="section-heading">Itemised Parts &amp; Labour Breakdown</div>
<table class="items">
    <thead>
        <tr>
            <th width="18%">Part No.</th>
            <th width="42%">Part / Service Description</th>
            <th width="10%" class="text-center">Qty</th>
            <th width="15%" class="text-right">Unit Price (RM)</th>
            <th width="15%" class="text-right">Subtotal (RM)</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($serviceRecord->service_record_parts as $rp): ?>
        <tr>
            <td><span class="code-chip"><?= h($rp->part->part_no) ?></span></td>
            <td><?= h($rp->part->name) ?></td>
            <td class="text-center"><?= (int) $rp->quantity ?></td>
            <td class="text-right"><?= number_format((float) $rp->unit_price, 2) ?></td>
            <td class="text-right" style="font-weight:bold;"><?= number_format((float) $rp->subtotal, 2) ?></td>
        </tr>
    <?php endforeach; ?>
        <tr class="labour-row">
            <td><span class="code-chip">LABOUR</span></td>
            <td>Workshop Labour &amp; Inspection Charge</td>
            <td class="text-center">1</td>
            <td class="text-right"><?= number_format((float) $serviceRecord->labour_cost, 2) ?></td>
            <td class="text-right" style="font-weight:bold; color:#1d1d1f;"><?= number_format((float) $serviceRecord->labour_cost, 2) ?></td>
        </tr>
        <tr class="total-row">
            <td colspan="4" class="text-right">Total Invoiced Amount</td>
            <td class="text-right total-amount">RM <?= number_format((float) $serviceRecord->total_cost, 2) ?></td>
        </tr>
    </tbody>
</table>

<?php if ($serviceRecord->notes): ?>
    <div class="notes-box">
        <strong>Technician Notes:</strong> <?= h($serviceRecord->notes) ?>
    </div>
<?php endif; ?>

<table class="footer">
    <tr>
        <td>ServisKu &mdash; Car Service &amp; Maintenance Management System</td>
        <td class="text-right">Computer-generated official invoice &bull; No signature required</td>
    </tr>
</table>

</body>
</html>
