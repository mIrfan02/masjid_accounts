<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $specialProject->title }}</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size:11px; color:#1a1a1a; }
        .header { background:#1a2744; color:white; padding:18px 24px; margin-bottom:20px; }
        .header h1 { font-size:17px; font-weight:bold; margin-bottom:3px; }
        .header p  { font-size:10px; opacity:.85; }
        .info-row { display:flex; gap:8px; flex-wrap:wrap; margin-bottom:16px; }
        .info-box { border:1px solid #e5e7eb; border-radius:5px; padding:7px 12px; background:#f9fafb; }
        .info-box .label { font-size:8px; color:#666; text-transform:uppercase; margin-bottom:2px; }
        .info-box .value { font-size:12px; font-weight:bold; }
        .summary { display:flex; gap:12px; margin-bottom:18px; }
        .sum-box { flex:1; border-radius:6px; padding:10px 14px; text-align:center; }
        .sum-box .label { font-size:9px; text-transform:uppercase; color:#666; margin-bottom:3px; }
        .sum-box .value { font-size:14px; font-weight:bold; }
        .green { border:2px solid #16a34a; } .green .value { color:#16a34a; }
        .red   { border:2px solid #dc2626; } .red .value   { color:#dc2626; }
        .blue  { border:2px solid #2563eb; } .blue .value  { color:#2563eb; }
        .progress-wrap { margin-bottom:18px; }
        .progress-bar-bg { background:#e5e7eb; border-radius:6px; height:12px; overflow:hidden; }
        .progress-bar-fill { background:#16a34a; height:100%; border-radius:6px; }
        .section { font-size:11px; font-weight:bold; border-bottom:2px solid #1a2744; color:#1a2744;
                   padding-bottom:4px; margin:16px 0 10px; text-transform:uppercase; letter-spacing:.05em; }
        table { width:100%; border-collapse:collapse; font-size:10px; }
        thead th { background:#f3f4f6; padding:6px 8px; font-weight:bold; border-bottom:2px solid #d1d5db;
                   font-size:9px; text-transform:uppercase; text-align:left; }
        tbody td { padding:5px 8px; border-bottom:1px solid #f0f0f0; }
        tbody tr:nth-child(even) { background:#fafafa; }
        tfoot td { padding:7px 8px; background:#f3f4f6; font-weight:bold; border-top:2px solid #d1d5db; }
        .amount { font-family:'Courier New',monospace; }
        .footer { margin-top:20px; text-align:center; font-size:9px; color:#9ca3af; border-top:1px solid #e5e7eb; padding-top:8px; }
    </style>
</head>
<body>
    <div class="header">
        <div style="font-size:13px;font-weight:bold;letter-spacing:0.03em;margin-bottom:4px;">{{ org_name() }}</div>
        <h1>Special Project Report: {{ $specialProject->title }}</h1>
        <p>
            Organization: {{ ucfirst($specialProject->organization_type) }}
            &nbsp;|&nbsp; Status: {{ ucfirst($specialProject->status) }}
            &nbsp;|&nbsp; Generated: {{ now()->format('d M Y, H:i') }} PKT
        </p>
    </div>

    <div class="info-row">
        @if($specialProject->start_date)
        <div class="info-box">
            <div class="label">Start Date</div>
            <div class="value">{{ $specialProject->start_date->format('d M Y') }}</div>
        </div>
        @endif
        @if($specialProject->end_date)
        <div class="info-box">
            <div class="label">End Date</div>
            <div class="value">{{ $specialProject->end_date->format('d M Y') }}</div>
        </div>
        @endif
        @if($specialProject->target_amount)
        <div class="info-box">
            <div class="label">Target Amount</div>
            <div class="value">Rs. {{ number_format($specialProject->target_amount, 0) }}</div>
        </div>
        @endif
    </div>

    @if($specialProject->description)
    <p style="margin-bottom:14px;color:#555;font-size:10px;">{{ $specialProject->description }}</p>
    @endif

    @if($specialProject->target_amount)
    <div class="progress-wrap">
        <div style="display:flex;justify-content:space-between;margin-bottom:4px;font-size:9px;color:#666">
            <span>Progress</span>
            <span>{{ $specialProject->progress_percent }}% funded</span>
        </div>
        <div class="progress-bar-bg">
            <div class="progress-bar-fill" style="width:{{ $specialProject->progress_percent }}%"></div>
        </div>
    </div>
    @endif

    <div class="summary">
        <div class="sum-box green">
            <div class="label">Total Funded</div>
            <div class="value">Rs. {{ number_format($specialProject->total_funded, 0) }}</div>
        </div>
        <div class="sum-box red">
            <div class="label">Total Spent</div>
            <div class="value">Rs. {{ number_format($specialProject->total_spent, 0) }}</div>
        </div>
        <div class="sum-box {{ $specialProject->balance >= 0 ? 'green':'red' }}">
            <div class="label">Net Balance</div>
            <div class="value">Rs. {{ number_format(abs($specialProject->balance), 0) }}{{ $specialProject->balance < 0 ? ' (Deficit)':'' }}</div>
        </div>
    </div>

    <div class="section">Funding Contributions ({{ $specialProject->fundings->count() }})</div>
    <table>
        <thead>
            <tr><th>#</th><th>Donor</th><th>Date</th><th>Method</th><th>Notes</th><th style="text-align:right">Amount</th></tr>
        </thead>
        <tbody>
            @forelse($specialProject->fundings as $i => $f)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $f->donor_display }}</td>
                <td>{{ $f->funding_date->format('d M Y') }}</td>
                <td>{{ payment_method_label($f->payment_method) }}</td>
                <td>{{ $f->notes ?? '—' }}</td>
                <td class="amount" style="text-align:right;color:#16a34a;font-weight:bold">Rs. {{ number_format($f->amount,0) }}</td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;color:#9ca3af;padding:10px">No funding recorded.</td></tr>
            @endforelse
        </tbody>
        @if($specialProject->fundings->count())
        <tfoot><tr>
            <td colspan="5" style="text-align:right"><strong>Total Funded</strong></td>
            <td class="amount" style="text-align:right;color:#16a34a">Rs. {{ number_format($specialProject->total_funded,0) }}</td>
        </tr></tfoot>
        @endif
    </table>

    <div class="section">Expenses ({{ $specialProject->expenses->count() }})</div>
    <table>
        <thead>
            <tr><th>#</th><th>Category / Item</th><th>Date</th><th>Paid To</th><th>Notes</th><th style="text-align:right">Amount</th></tr>
        </thead>
        <tbody>
            @forelse($specialProject->expenses as $i => $e)
            <tr>
                <td>{{ $i+1 }}</td>
                <td><strong>{{ $e->category }}</strong></td>
                <td>{{ $e->expense_date->format('d M Y') }}</td>
                <td>{{ $e->paid_to ?? '—' }}</td>
                <td>{{ $e->notes ?? '—' }}</td>
                <td class="amount" style="text-align:right;color:#dc2626;font-weight:bold">Rs. {{ number_format($e->amount,0) }}</td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;color:#9ca3af;padding:10px">No expenses recorded.</td></tr>
            @endforelse
        </tbody>
        @if($specialProject->expenses->count())
        <tfoot><tr>
            <td colspan="5" style="text-align:right"><strong>Total Spent</strong></td>
            <td class="amount" style="text-align:right;color:#dc2626">Rs. {{ number_format($specialProject->total_spent,0) }}</td>
        </tr></tfoot>
        @endif
    </table>

    <div class="footer">{{ org_name() }} &nbsp;|&nbsp; Confidential &nbsp;|&nbsp; {{ now()->format('d M Y') }}</div>
</body>
</html>
