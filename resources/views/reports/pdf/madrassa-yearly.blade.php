<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Madrassa Yearly Report — {{ $year }}</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size:11px; color:#1a1a1a; }
        .header { background:#4c1d95; color:white; padding:18px 24px; margin-bottom:20px; }
        .header h1 { font-size:18px; font-weight:bold; margin-bottom:2px; }
        .header p { font-size:11px; opacity:0.85; }
        .summary-grid { display:flex; gap:12px; margin-bottom:16px; }
        .summary-box { flex:1; border:1px solid #d1d5db; border-radius:6px; padding:10px 14px; background:#f9fafb; }
        .summary-box .label { font-size:9px; color:#666; text-transform:uppercase; margin-bottom:4px; }
        .summary-box .value { font-size:14px; font-weight:bold; color:#4c1d95; }
        .total-box { background:#4c1d95; color:white; border-radius:6px; padding:12px 18px; margin-bottom:20px; }
        .total-box .label { font-size:10px; opacity:0.85; }
        .total-box .value { font-size:20px; font-weight:bold; }
        table { width:100%; border-collapse:collapse; font-size:10px; }
        thead th { background:#f3f4f6; padding:7px 10px; text-align:left; font-weight:bold; border-bottom:2px solid #d1d5db; font-size:9px; text-transform:uppercase; }
        tbody td { padding:7px 10px; border-bottom:1px solid #f0f0f0; }
        tbody tr:nth-child(even) { background:#fafafa; }
        tfoot td { padding:8px 10px; background:#f3f4f6; font-weight:bold; border-top:2px solid #d1d5db; }
        .amount { font-family:'Courier New',monospace; }
        .bar { height:7px; background:#e5e7eb; border-radius:4px; overflow:hidden; }
        .bar-fill { height:100%; background:#4c1d95; border-radius:4px; }
        .footer { margin-top:24px; text-align:center; font-size:9px; color:#9ca3af; border-top:1px solid #e5e7eb; padding-top:10px; }
    </style>
</head>
<body>
    <div class="header">
        <div style="font-size:13px;font-weight:bold;letter-spacing:0.03em;margin-bottom:4px;">{{ org_name('madrassa') }}</div>
        <h1>Madrassa Yearly Report — {{ $year }}</h1>
        <p>Generated: {{ now()->format('d M Y, H:i') }}</p>
    </div>

    <div class="summary-grid">
        <div class="summary-box"><div class="label">Welfare Fund</div><div class="value">Rs. {{ number_format($report['welfare'], 0) }}</div></div>
        <div class="summary-box"><div class="label">Box Fund</div><div class="value">Rs. {{ number_format($report['box'], 0) }}</div></div>
        <div class="summary-box"><div class="label">Other Fund</div><div class="value">Rs. {{ number_format($report['other'], 0) }}</div></div>
        <div class="summary-box"><div class="label">Ramadan / Zakat</div><div class="value">Rs. {{ number_format($report['ramadan_zakat'], 0) }}</div></div>
    </div>

    <div class="total-box">
        <div class="label">Total Madrassa Other Funding — {{ $year }}</div>
        <div class="value">Rs. {{ number_format($report['total'], 0) }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Month</th>
                <th style="text-align:right">Amount</th>
                <th style="width:35%">Progress</th>
            </tr>
        </thead>
        <tbody>
            @php $maxAmount = max($report['monthly_breakdown']) ?: 1; @endphp
            @foreach($report['monthly_breakdown'] as $m => $amount)
            <tr>
                <td><strong>{{ month_name($m) }}</strong></td>
                <td class="amount" style="text-align:right;{{ $amount > 0 ? 'color:#4c1d95;font-weight:bold' : 'color:#9ca3af' }}">
                    Rs. {{ number_format($amount, 0) }}
                </td>
                <td>
                    <div class="bar">
                        <div class="bar-fill" style="width:{{ $maxAmount > 0 ? round(($amount/$maxAmount)*100) : 0 }}%"></div>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td><strong>Total</strong></td>
                <td class="amount" style="text-align:right;color:#4c1d95">Rs. {{ number_format($report['total'], 0) }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>
    <div class="footer">{{ org_name('madrassa') }} &nbsp;|&nbsp; {{ now()->format('d M Y') }}</div>
</body>
</html>
