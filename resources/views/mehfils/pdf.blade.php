<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $mehfil->title }}</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size:11px; color:#1a1a1a; }
        .header { background:#1a2744; color:white; padding:18px 24px; margin-bottom:20px; }
        .header h1 { font-size:17px; font-weight:bold; margin-bottom:2px; }
        .header p  { font-size:10px; opacity:.85; }
        .summary { display:flex; gap:12px; margin-bottom:18px; }
        .sum-box { flex:1; border-radius:6px; padding:10px 14px; text-align:center; }
        .sum-box .label { font-size:9px; text-transform:uppercase; color:#666; margin-bottom:3px; }
        .sum-box .value { font-size:14px; font-weight:bold; }
        .green { border:2px solid #16a34a; } .green .value { color:#16a34a; }
        .red   { border:2px solid #dc2626; } .red .value   { color:#dc2626; }
        .blue  { border:2px solid #2563eb; } .blue .value  { color:#2563eb; }
        .section { font-size:11px; font-weight:bold; border-bottom:2px solid #1a2744; color:#1a2744;
                   padding-bottom:4px; margin:16px 0 10px; text-transform:uppercase; letter-spacing:.05em; }
        table { width:100%; border-collapse:collapse; font-size:10px; }
        thead th { background:#f3f4f6; padding:6px 8px; font-weight:bold; border-bottom:2px solid #d1d5db;
                   font-size:9px; text-transform:uppercase; text-align:left; }
        tbody td { padding:5px 8px; border-bottom:1px solid #f0f0f0; }
        tbody tr:nth-child(even) { background:#fafafa; }
        tfoot td { padding:7px 8px; background:#f3f4f6; font-weight:bold; border-top:2px solid #d1d5db; }
        .amount { font-family:'Courier New',monospace; }
        .footer { margin-top:20px; text-align:center; font-size:9px; color:#9ca3af;
                  border-top:1px solid #e5e7eb; padding-top:8px; }
    </style>
</head>
<body>
    <div class="header">
        <div style="font-size:13px;font-weight:bold;letter-spacing:0.03em;margin-bottom:4px;">{{ org_name() }}</div>
        <h1>{{ $mehfil->title }}</h1>
        <p>Date: {{ $mehfil->event_date->format('d M Y') }}
           @if($mehfil->location) &nbsp;|&nbsp; {{ $mehfil->location }} @endif
           &nbsp;|&nbsp; Generated: {{ now()->format('d M Y, H:i') }} PKT
        </p>
    </div>

    <div class="summary">
        <div class="sum-box green">
            <div class="label">Total Donations</div>
            <div class="value">Rs. {{ number_format($mehfil->total_donations, 0) }}</div>
        </div>
        <div class="sum-box red">
            <div class="label">Total Expenses</div>
            <div class="value">Rs. {{ number_format($mehfil->total_expenses, 0) }}</div>
        </div>
        <div class="sum-box {{ $mehfil->balance >= 0 ? 'green' : 'red' }}">
            <div class="label">Net Balance</div>
            <div class="value">Rs. {{ number_format(abs($mehfil->balance), 0) }}{{ $mehfil->balance < 0 ? ' (Deficit)' : '' }}</div>
        </div>
    </div>

    <div class="section">Donations ({{ $mehfil->donations->count() }})</div>
    <table>
        <thead><tr><th>#</th><th>Donor</th><th>Date</th><th>Method</th><th>Notes</th><th style="text-align:right">Amount</th></tr></thead>
        <tbody>
            @forelse($mehfil->donations as $i => $d)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $d->donor_display }}</td>
                <td>{{ $d->donation_date->format('d M Y') }}</td>
                <td>{{ payment_method_label($d->payment_method) }}</td>
                <td>{{ $d->notes ?? '—' }}</td>
                <td class="amount" style="text-align:right;color:#16a34a;font-weight:bold">Rs. {{ number_format($d->amount,0) }}</td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;color:#9ca3af;padding:10px">No donations recorded.</td></tr>
            @endforelse
        </tbody>
        @if($mehfil->donations->count())
        <tfoot><tr>
            <td colspan="5" style="text-align:right">Total Donations</td>
            <td class="amount" style="text-align:right;color:#16a34a">Rs. {{ number_format($mehfil->total_donations,0) }}</td>
        </tr></tfoot>
        @endif
    </table>

    <div class="section">Expenses ({{ $mehfil->expenses->count() }})</div>
    <table>
        <thead><tr><th>#</th><th>Category</th><th>Date</th><th>Paid To</th><th>Notes</th><th style="text-align:right">Amount</th></tr></thead>
        <tbody>
            @forelse($mehfil->expenses as $i => $e)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $e->category_label }}</td>
                <td>{{ $e->expense_date->format('d M Y') }}</td>
                <td>{{ $e->paid_to ?? '—' }}</td>
                <td>{{ $e->notes ?? '—' }}</td>
                <td class="amount" style="text-align:right;color:#dc2626;font-weight:bold">Rs. {{ number_format($e->amount,0) }}</td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;color:#9ca3af;padding:10px">No expenses recorded.</td></tr>
            @endforelse
        </tbody>
        @if($mehfil->expenses->count())
        <tfoot><tr>
            <td colspan="5" style="text-align:right">Total Expenses</td>
            <td class="amount" style="text-align:right;color:#dc2626">Rs. {{ number_format($mehfil->total_expenses,0) }}</td>
        </tr></tfoot>
        @endif
    </table>

    <div class="footer">{{ org_name() }} &nbsp;|&nbsp; {{ now()->format('d M Y') }}</div>
</body>
</html>
