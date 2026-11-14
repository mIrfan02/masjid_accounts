<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ ucfirst($orgType) }} Yearly Expense Report — {{ $year }}</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size:11px; color:#1a1a1a; }
        .header { background:#7f1d1d; color:white; padding:18px 24px; margin-bottom:20px; }
        .header h1 { font-size:18px; font-weight:bold; margin-bottom:2px; }
        .header p { font-size:11px; opacity:0.85; }
        .balance-grid { display:flex; gap:12px; margin-bottom:18px; }
        .balance-box { flex:1; border:2px solid #d1d5db; border-radius:6px; padding:10px 14px; text-align:center; }
        .balance-box.green { border-color:#16a34a; }
        .balance-box.red   { border-color:#dc2626; }
        .balance-box .label { font-size:9px; color:#666; text-transform:uppercase; margin-bottom:4px; }
        .balance-box .value { font-size:14px; font-weight:bold; }
        .balance-box.green .value { color:#16a34a; }
        .balance-box.red .value   { color:#dc2626; }
        .cat-grid { display:flex; flex-wrap:wrap; gap:8px; margin-bottom:18px; }
        .cat-box { border:1px solid #e5e7eb; border-radius:5px; padding:7px 12px; background:#fef2f2; }
        .cat-box .label { font-size:8px; color:#666; text-transform:uppercase; margin-bottom:2px; }
        .cat-box .value { font-size:13px; font-weight:bold; color:#dc2626; }
        .section-title { font-size:11px; font-weight:bold; border-bottom:2px solid #7f1d1d; color:#7f1d1d; padding-bottom:4px; margin:14px 0 10px; text-transform:uppercase; letter-spacing:.05em; }
        table { width:100%; border-collapse:collapse; font-size:10px; }
        thead th { background:#f3f4f6; padding:6px 8px; text-align:left; font-weight:bold; border-bottom:2px solid #d1d5db; font-size:9px; text-transform:uppercase; }
        tbody td { padding:6px 8px; border-bottom:1px solid #f0f0f0; }
        tbody tr:nth-child(even) { background:#fafafa; }
        tfoot td { padding:7px 8px; background:#f3f4f6; font-weight:bold; border-top:2px solid #d1d5db; }
        .amount { font-family:'Courier New',monospace; }
        .bar { height:7px; background:#e5e7eb; border-radius:4px; overflow:hidden; }
        .bar-fill { height:100%; background:#dc2626; border-radius:4px; }
        .footer { margin-top:20px; text-align:center; font-size:9px; color:#9ca3af; border-top:1px solid #e5e7eb; padding-top:8px; }
    </style>
</head>
<body>
    <div class="header">
        <div style="font-size:13px;font-weight:bold;letter-spacing:0.03em;margin-bottom:4px;">{{ org_name($orgType) }}</div>
        <h1>{{ ucfirst($orgType) }} Yearly Expense Report — {{ $year }}</h1>
        <p>Generated: {{ now()->format('d M Y, H:i') }} PKT</p>
    </div>

    <div class="balance-grid">
        <div class="balance-box green">
            <div class="label">Total Funding {{ $year }}</div>
            <div class="value">Rs. {{ number_format($funding, 0) }}</div>
        </div>
        <div class="balance-box red">
            <div class="label">Total Expenses {{ $year }}</div>
            <div class="value">Rs. {{ number_format($report['total'], 0) }}</div>
        </div>
        <div class="balance-box {{ $balance >= 0 ? 'green' : 'red' }}">
            <div class="label">Net Balance</div>
            <div class="value">Rs. {{ number_format(abs($balance), 0) }}{{ $balance < 0 ? ' (Deficit)' : '' }}</div>
        </div>
    </div>

    <div class="section-title">Category Totals</div>
    <div class="cat-grid">
        @foreach($categories as $key => $label)
        <div class="cat-box">
            <div class="label">{{ $label }}</div>
            <div class="value">Rs. {{ number_format($report['by_category'][$key] ?? 0, 0) }}</div>
        </div>
        @endforeach
    </div>

    <div class="section-title">Month-by-Month Breakdown</div>
    <table>
        <thead>
            <tr>
                <th>Month</th>
                <th style="text-align:right">Expenses</th>
                <th style="width:35%">Progress</th>
            </tr>
        </thead>
        <tbody>
            @php $maxAmount = max($report['monthly_breakdown']) ?: 1; @endphp
            @foreach($report['monthly_breakdown'] as $m => $amount)
            <tr>
                <td><strong>{{ month_name($m) }}</strong></td>
                <td class="amount" style="text-align:right;{{ $amount > 0 ? 'color:#dc2626;font-weight:bold' : 'color:#9ca3af' }}">
                    Rs. {{ number_format($amount, 0) }}
                </td>
                <td>
                    <div class="bar">
                        <div class="bar-fill" style="width:{{ round(($amount/$maxAmount)*100) }}%"></div>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td><strong>Total</strong></td>
                <td class="amount" style="text-align:right;color:#dc2626">Rs. {{ number_format($report['total'], 0) }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        {{ org_name($orgType) }} &nbsp;|&nbsp; {{ now()->format('d M Y') }}
    </div>
</body>
</html>
