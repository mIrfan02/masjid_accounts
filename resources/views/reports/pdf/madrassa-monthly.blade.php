<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Madrassa Monthly Report — {{ $monthName }}</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size:11px; color:#1a1a1a; }
        .header { background:#4c1d95; color:white; padding:18px 24px; margin-bottom:20px; }
        .header h1 { font-size:18px; font-weight:bold; margin-bottom:2px; }
        .header p { font-size:11px; opacity:0.85; }
        .section-title { font-size:12px; font-weight:bold; color:#4c1d95; border-bottom:2px solid #4c1d95; padding-bottom:4px; margin-bottom:12px; margin-top:20px; }
        .summary-grid { display:flex; gap:10px; margin-bottom:16px; }
        .summary-box { flex:1; border:1px solid #d1d5db; border-radius:6px; padding:8px 12px; background:#f9fafb; }
        .summary-box .label { font-size:9px; color:#666; text-transform:uppercase; margin-bottom:3px; }
        .summary-box .value { font-size:13px; font-weight:bold; color:#4c1d95; }
        .summary-box .value.green { color:#1a472a; }
        .total-box { background:#4c1d95; color:white; border-radius:6px; padding:12px 18px; margin-bottom:18px; }
        .total-box .label { font-size:10px; opacity:0.85; }
        .total-box .value { font-size:18px; font-weight:bold; }
        table { width:100%; border-collapse:collapse; font-size:10px; }
        thead th { background:#f3f4f6; padding:7px 10px; text-align:left; font-weight:bold; border-bottom:2px solid #d1d5db; font-size:9px; text-transform:uppercase; }
        tbody td { padding:6px 10px; border-bottom:1px solid #f0f0f0; }
        tbody tr:nth-child(even) { background:#fafafa; }
        tfoot td { padding:8px 10px; background:#f3f4f6; font-weight:bold; border-top:2px solid #d1d5db; }
        .badge { display:inline-block; padding:2px 6px; border-radius:10px; font-size:9px; font-weight:bold; }
        .badge-paid { background:#dcfce7; color:#166534; }
        .badge-partial { background:#fef3c7; color:#92400e; }
        .badge-unpaid { background:#fee2e2; color:#991b1b; }
        .amount { font-family:'Courier New',monospace; }
        .footer { margin-top:24px; text-align:center; font-size:9px; color:#9ca3af; border-top:1px solid #e5e7eb; padding-top:10px; }
    </style>
</head>
<body>
    <div class="header">
        <div style="font-size:13px;font-weight:bold;letter-spacing:0.03em;margin-bottom:4px;">{{ org_name('madrassa') }}</div>
        <h1>Madrassa Monthly Report</h1>
        <p>Period: {{ $monthName }} &nbsp;|&nbsp; Generated: {{ now()->format('d M Y, H:i') }}</p>
    </div>

    <div class="section-title">Student Fees — {{ $monthName }}</div>
    <div class="summary-grid">
        <div class="summary-box"><div class="label">Total Students</div><div class="value">{{ $feeReport['total_students'] }}</div></div>
        <div class="summary-box"><div class="label">Paid</div><div class="value green">{{ $feeReport['paid_count'] }}</div></div>
        <div class="summary-box"><div class="label">Partial</div><div class="value" style="color:#92400e">{{ $feeReport['partial_count'] }}</div></div>
        <div class="summary-box"><div class="label">Unpaid</div><div class="value" style="color:#991b1b">{{ $feeReport['unpaid_count'] }}</div></div>
        <div class="summary-box"><div class="label">Expected</div><div class="value">Rs. {{ number_format($feeReport['total_expected'], 0) }}</div></div>
        <div class="summary-box"><div class="label">Collected</div><div class="value green">Rs. {{ number_format($feeReport['total_collected'], 0) }}</div></div>
        <div class="summary-box"><div class="label">Outstanding</div><div class="value" style="color:#991b1b">Rs. {{ number_format($feeReport['outstanding'], 0) }}</div></div>
    </div>

    @if($feeReport['records']->count())
    <table>
        <thead>
            <tr><th>#</th><th>Student</th><th>Due</th><th>Paid</th><th>Remaining</th><th>Status</th></tr>
        </thead>
        <tbody>
            @foreach($feeReport['records'] as $i => $fee)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ optional($fee->student)->student_name }}</td>
                <td class="amount">Rs. {{ number_format($fee->amount_due, 0) }}</td>
                <td class="amount">Rs. {{ number_format($fee->amount_paid, 0) }}</td>
                <td class="amount">Rs. {{ number_format($fee->remaining_amount, 0) }}</td>
                <td>
                    <span class="badge badge-{{ $fee->payment_status }}">{{ ucfirst($fee->payment_status) }}</span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <div class="section-title">Other Fund Collections — {{ $monthName }}</div>
    <div class="summary-grid">
        <div class="summary-box"><div class="label">Welfare Fund</div><div class="value">Rs. {{ number_format($report['welfare'], 0) }}</div></div>
        <div class="summary-box"><div class="label">Box Fund</div><div class="value">Rs. {{ number_format($report['box'], 0) }}</div></div>
        <div class="summary-box"><div class="label">Other Fund</div><div class="value">Rs. {{ number_format($report['other'], 0) }}</div></div>
        <div class="summary-box"><div class="label">Ramadan / Zakat</div><div class="value">Rs. {{ number_format($report['ramadan_zakat'], 0) }}</div></div>
    </div>

    <div class="total-box">
        <div class="label">Total Madrassa Other Funding — {{ $monthName }}</div>
        <div class="value">Rs. {{ number_format($report['total'] + $feeReport['total_collected'], 0) }}</div>
    </div>

    @if($report['transactions']->count())
    <table>
        <thead>
            <tr><th>#</th><th>Date</th><th>Fund Type</th><th>Person/Student</th><th>Notes</th><th style="text-align:right">Amount</th></tr>
        </thead>
        <tbody>
            @foreach($report['transactions'] as $i => $t)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $t->transaction_date->format('d M Y') }}</td>
                <td>{{ $t->fund_type_label }}</td>
                <td>{{ $t->donor_name }}</td>
                <td>{{ $t->notes ?? '—' }}</td>
                <td class="amount" style="text-align:right">Rs. {{ number_format($t->amount, 0) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    <div class="footer">{{ org_name('madrassa') }} &nbsp;|&nbsp; {{ now()->format('d M Y') }}</div>
</body>
</html>
