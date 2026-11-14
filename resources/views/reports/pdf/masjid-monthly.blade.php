<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Masjid Monthly Report — {{ $monthName }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color: #1a1a1a; }
        .header { background: #1a472a; color: white; padding: 18px 24px; margin-bottom: 20px; }
        .header h1 { font-size: 18px; font-weight: bold; margin-bottom: 2px; }
        .header p { font-size: 11px; opacity: 0.85; }
        .meta { display: flex; justify-content: space-between; padding: 0 4px; margin-bottom: 18px; font-size: 10px; color: #555; }
        .summary-grid { display: flex; gap: 12px; margin-bottom: 20px; }
        .summary-box { flex: 1; border: 1px solid #d1d5db; border-radius: 6px; padding: 10px 14px; background: #f9fafb; }
        .summary-box .label { font-size: 9px; color: #666; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 4px; }
        .summary-box .value { font-size: 14px; font-weight: bold; color: #1a472a; }
        .total-box { background: #1a472a; color: white; border-radius: 6px; padding: 12px 18px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        .total-box .label { font-size: 10px; opacity: 0.85; }
        .total-box .value { font-size: 20px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; font-size: 10px; }
        thead th { background: #f3f4f6; padding: 7px 10px; text-align: left; font-weight: bold; border-bottom: 2px solid #d1d5db; font-size: 9px; text-transform: uppercase; letter-spacing: 0.04em; color: #374151; }
        tbody td { padding: 6px 10px; border-bottom: 1px solid #f0f0f0; }
        tbody tr:nth-child(even) { background: #fafafa; }
        tfoot td { padding: 8px 10px; background: #f3f4f6; font-weight: bold; border-top: 2px solid #d1d5db; }
        .amount { font-family: 'Courier New', monospace; }
        .badge { display: inline-block; padding: 2px 7px; border-radius: 10px; font-size: 9px; font-weight: bold; }
        .badge-masjid { background: #dbeafe; color: #1e40af; }
        .footer { margin-top: 24px; text-align: center; font-size: 9px; color: #9ca3af; border-top: 1px solid #e5e7eb; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <div style="font-size:13px;font-weight:bold;letter-spacing:0.03em;margin-bottom:4px;">{{ org_name('masjid') }}</div>
        <h1>Masjid Monthly Report</h1>
        <p>Period: {{ $monthName }} &nbsp;|&nbsp; Generated: {{ now()->format('d M Y, H:i') }}</p>
    </div>

    <div class="meta">
        <span>Organization: <strong>{{ org_name('masjid') }}</strong></span>
        <span>Report Type: Monthly</span>
        <span>Period: <strong>{{ $monthName }}</strong></span>
    </div>

    <div class="summary-grid">
        <div class="summary-box">
            <div class="label">Friday Fund</div>
            <div class="value">Rs. {{ number_format($report['friday'], 0) }}</div>
        </div>
        <div class="summary-box">
            <div class="label">Welfare Fund</div>
            <div class="value">Rs. {{ number_format($report['welfare'], 0) }}</div>
        </div>
        <div class="summary-box">
            <div class="label">Box Fund</div>
            <div class="value">Rs. {{ number_format($report['box'], 0) }}</div>
        </div>
        <div class="summary-box">
            <div class="label">Other Fund</div>
            <div class="value">Rs. {{ number_format($report['other'], 0) }}</div>
        </div>
    </div>

    <div class="total-box">
        <div>
            <div class="label">Total Masjid Funding — {{ $monthName }}</div>
            <div class="value">Rs. {{ number_format($report['total'], 0) }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Date</th>
                <th>Fund Type</th>
                <th>Person / Source</th>
                <th>Notes</th>
                <th style="text-align:right">Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse($report['transactions'] as $i => $t)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $t->transaction_date->format('d M Y') }}</td>
                <td><span class="badge badge-masjid">{{ $t->fund_type_label }}</span></td>
                <td>{{ $t->donor_name }}</td>
                <td>{{ $t->notes ?? '—' }}</td>
                <td class="amount" style="text-align:right">Rs. {{ number_format($t->amount, 0) }}</td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;color:#9ca3af;padding:16px">No transactions for this period.</td></tr>
            @endforelse
        </tbody>
        @if($report['transactions']->count())
        <tfoot>
            <tr>
                <td colspan="5" style="text-align:right">Total</td>
                <td class="amount" style="text-align:right;color:#1a472a">Rs. {{ number_format($report['total'], 0) }}</td>
            </tr>
        </tfoot>
        @endif
    </table>

    <div class="footer">
        {{ org_name('masjid') }} &nbsp;|&nbsp; Confidential &nbsp;|&nbsp; {{ now()->format('d M Y') }}
    </div>
</body>
</html>
