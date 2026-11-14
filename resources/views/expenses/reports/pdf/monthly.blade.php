<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ ucfirst($orgType) }} Expense Report — {{ $monthName }}</title>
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
        .balance-box .value { font-size:15px; font-weight:bold; }
        .balance-box.green .value { color:#16a34a; }
        .balance-box.red .value   { color:#dc2626; }
        .section-title { font-size:11px; font-weight:bold; border-bottom:2px solid #7f1d1d; color:#7f1d1d; padding-bottom:4px; margin:16px 0 10px; text-transform:uppercase; letter-spacing:.05em; }
        .cat-grid { display:flex; flex-wrap:wrap; gap:8px; margin-bottom:16px; }
        .cat-box { border:1px solid #e5e7eb; border-radius:5px; padding:7px 12px; background:#fef2f2; min-width:110px; }
        .cat-box .label { font-size:8px; color:#666; text-transform:uppercase; margin-bottom:2px; }
        .cat-box .value { font-size:13px; font-weight:bold; color:#dc2626; }
        table { width:100%; border-collapse:collapse; font-size:10px; }
        thead th { background:#f3f4f6; padding:6px 8px; text-align:left; font-weight:bold; border-bottom:2px solid #d1d5db; font-size:9px; text-transform:uppercase; }
        tbody td { padding:5px 8px; border-bottom:1px solid #f0f0f0; }
        tbody tr:nth-child(even) { background:#fafafa; }
        tfoot td { padding:7px 8px; background:#f3f4f6; font-weight:bold; border-top:2px solid #d1d5db; }
        .amount { font-family:'Courier New',monospace; }
        .footer { margin-top:20px; text-align:center; font-size:9px; color:#9ca3af; border-top:1px solid #e5e7eb; padding-top:8px; }
    </style>
</head>
<body>
    <div class="header">
        <div style="font-size:13px;font-weight:bold;letter-spacing:0.03em;margin-bottom:4px;">{{ org_name($orgType) }}</div>
        <h1>{{ ucfirst($orgType) }} Expense Report</h1>
        <p>Period: {{ $monthName }} &nbsp;|&nbsp; Generated: {{ now()->format('d M Y, H:i') }} PKT</p>
    </div>

    <div class="balance-grid">
        <div class="balance-box green">
            <div class="label">Total Funding</div>
            <div class="value">Rs. {{ number_format($funding, 0) }}</div>
        </div>
        <div class="balance-box red">
            <div class="label">Total Expenses</div>
            <div class="value">Rs. {{ number_format($report['total'], 0) }}</div>
        </div>
        <div class="balance-box {{ $balance >= 0 ? 'green' : 'red' }}">
            <div class="label">Net Balance</div>
            <div class="value">Rs. {{ number_format(abs($balance), 0) }}{{ $balance < 0 ? ' (Deficit)' : '' }}</div>
        </div>
    </div>

    <div class="section-title">Expenses by Category</div>
    <div class="cat-grid">
        @foreach($categories as $key => $label)
        <div class="cat-box">
            <div class="label">{{ $label }}</div>
            <div class="value">Rs. {{ number_format($report['by_category'][$key] ?? 0, 0) }}</div>
        </div>
        @endforeach
    </div>

    <div class="section-title">Expense Transactions</div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Date</th>
                <th>Category</th>
                <th>Description</th>
                <th>Paid To</th>
                <th>Payment</th>
                <th style="text-align:right">Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse($report['transactions'] as $i => $t)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $t->expense_date->format('d M Y') }}</td>
                <td>{{ $t->category_label }}{{ $t->subcategory_label ? ' / '.$t->subcategory_label : '' }}</td>
                <td>{{ $t->custom_description ?? $t->full_description }}{{ $t->payee_name ? ' ('.$t->payee_name.')' : '' }}</td>
                <td>{{ $t->paid_to ?? '—' }}</td>
                <td>{{ payment_method_label($t->payment_method) }}</td>
                <td class="amount" style="text-align:right;color:#dc2626;font-weight:bold">Rs. {{ number_format($t->amount, 0) }}</td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;color:#9ca3af;padding:12px">No expenses for this period.</td></tr>
            @endforelse
        </tbody>
        @if($report['transactions']->count())
        <tfoot>
            <tr>
                <td colspan="6" style="text-align:right">Total Expenses</td>
                <td class="amount" style="text-align:right;color:#dc2626">Rs. {{ number_format($report['total'], 0) }}</td>
            </tr>
        </tfoot>
        @endif
    </table>

    <div class="footer">
        {{ org_name($orgType) }} &nbsp;|&nbsp; Confidential &nbsp;|&nbsp; {{ now()->format('d M Y') }}
    </div>
</body>
</html>
