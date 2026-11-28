<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Overall Report</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size:10px; color:#1a1a1a; }
        .header { background:#1e3a5f; color:white; padding:16px 22px; margin-bottom:18px; }
        .header h1 { font-size:17px; font-weight:bold; margin-bottom:2px; }
        .header p { font-size:10px; opacity:0.85; }
        .summary-grid { display:flex; gap:14px; margin-bottom:18px; }
        .summary-box { flex:1; border:1px solid #d1d5db; border-radius:6px; padding:10px 14px; background:#f9fafb; text-align:center; }
        .summary-box .label { font-size:9px; color:#666; text-transform:uppercase; margin-bottom:4px; }
        .summary-box .value { font-size:15px; font-weight:bold; }
        .filters-box { background:#f9fafb; border:1px solid #e5e7eb; border-radius:6px; padding:10px 14px; margin-bottom:18px; font-size:9px; color:#555; }
        table { width:100%; border-collapse:collapse; font-size:9px; }
        thead th { background:#f3f4f6; padding:6px 8px; text-align:left; font-weight:bold; border-bottom:2px solid #d1d5db; font-size:8px; text-transform:uppercase; }
        tbody td { padding:5px 8px; border-bottom:1px solid #f0f0f0; }
        tbody tr:nth-child(even) { background:#fafafa; }
        tfoot td { padding:7px 8px; background:#f3f4f6; font-weight:bold; border-top:2px solid #d1d5db; }
        .badge { display:inline-block; padding:1px 5px; border-radius:8px; font-size:8px; font-weight:bold; }
        .badge-masjid { background:#dbeafe; color:#1e40af; }
        .badge-madrassa { background:#f3e8ff; color:#6b21a8; }
        .amount { font-family:'Courier New',monospace; }
        .footer { margin-top:18px; text-align:center; font-size:9px; color:#9ca3af; border-top:1px solid #e5e7eb; padding-top:8px; }
    </style>
</head>
<body>
    <div class="header">
        <div style="font-size:13px;font-weight:bold;letter-spacing:0.03em;margin-bottom:4px;">{{ org_name() }}</div>
        <h1>Overall Funding Report</h1>
        <p>Generated: {{ now()->format('d M Y, H:i') }}</p>
    </div>

    @if(array_filter($filters))
    <div class="filters-box">
        <strong>Filters Applied:</strong>
        @if(!empty($filters['start_date'])) &nbsp; From: <strong>{{ $filters['start_date'] }}</strong> @endif
        @if(!empty($filters['end_date'])) &nbsp; To: <strong>{{ $filters['end_date'] }}</strong> @endif
        @if(!empty($filters['month'])) &nbsp; Month: <strong>{{ month_name($filters['month']) }}</strong> @endif
        @if(!empty($filters['year'])) &nbsp; Year: <strong>{{ $filters['year'] }}</strong> @endif
        @if(!empty($filters['organization_type'])) &nbsp; Org: <strong>{{ ucfirst($filters['organization_type']) }}</strong> @endif
        @if(!empty($filters['fund_type'])) &nbsp; Type: <strong>{{ $filters['fund_type'] }}</strong> @endif
    </div>
    @endif

    <div class="summary-grid">
        <div class="summary-box">
            <div class="label">Masjid Total</div>
            <div class="value" style="color:#1e40af">Rs. {{ number_format($report['masjid_total'], 0) }}</div>
        </div>
        <div class="summary-box">
            <div class="label">Madrassa Total</div>
            <div class="value" style="color:#6b21a8">Rs. {{ number_format($report['madrassa_total'], 0) }}</div>
        </div>
        <div class="summary-box">
            <div class="label">Combined Total</div>
            <div class="value" style="color:#1a472a">Rs. {{ number_format($report['combined_total'], 0) }}</div>
        </div>
    </div>

    {{-- Income vs expenses per organization --}}
    @php $fundNames = ['friday' => 'Friday Fund', 'welfare' => 'Welfare Fund', 'box' => 'Box Fund', 'other' => 'Other Fund', 'ramadan_zakat' => 'Ramadan / Zakat', 'monthly_fee' => 'Monthly Fee']; @endphp
    <table style="margin-bottom:18px">
        <thead><tr><th>Organization</th><th>Income</th><th style="text-align:right">Total Income</th>@unless($summary['donation_only'])<th>Expenses</th><th style="text-align:right">Total Expenses</th><th style="text-align:right">Net Balance</th>@endunless</tr></thead>
        <tbody>
        @foreach($summary['orgs'] as $org => $s)
            <tr>
                <td><strong>{{ org_name($org) }}</strong></td>
                <td style="font-size:9px">
                    @foreach($s['by_fund'] as $type => $amt){{ $fundNames[$type] ?? ucfirst($type) }}: Rs. {{ number_format($amt, 0) }}<br>@endforeach
                    @if($org === 'madrassa' && !$summary['donation_only'])Student Fees: Rs. {{ number_format($s['fees'], 0) }}@endif
                </td>
                <td style="text-align:right"><strong>Rs. {{ number_format($s['income'], 0) }}</strong></td>
                @unless($summary['donation_only'])
                <td style="font-size:9px">@forelse($s['expenses'] as $cat => $amt){{ $cat }}: Rs. {{ number_format($amt, 0) }}<br>@empty — @endforelse</td>
                <td style="text-align:right"><strong>Rs. {{ number_format($s['spent'], 0) }}</strong></td>
                <td style="text-align:right;color:{{ $s['balance'] >= 0 ? '#15803d' : '#b91c1c' }}"><strong>{{ $s['balance'] < 0 ? '-' : '' }}Rs. {{ number_format(abs($s['balance']), 0) }}</strong></td>
                @endunless
            </tr>
        @endforeach
        </tbody>
    </table>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Date</th>
                <th>Org</th>
                <th>Fund Type</th>
                <th>Person / Source</th>
                <th>Month / Year</th>
                <th>Recorded By</th>
                <th style="text-align:right">Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse($report['transactions'] as $i => $t)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $t->transaction_date->format('d M Y') }}</td>
                <td><span class="badge badge-{{ $t->organization_type }}">{{ ucfirst($t->organization_type) }}</span></td>
                <td>{{ $t->fund_type_label }}</td>
                <td>{{ $t->donor_name }}</td>
                <td>{{ $t->month ? month_name($t->month, 'M').' '.$t->year : '—' }}</td>
                <td>{{ optional($t->createdBy)->name ?? '—' }}</td>
                <td class="amount" style="text-align:right">Rs. {{ number_format($t->amount, 0) }}</td>
            </tr>
            @empty
            <tr><td colspan="8" style="text-align:center;color:#9ca3af;padding:14px">No transactions found.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="7" style="text-align:right"><strong>Combined Total</strong></td>
                <td class="amount" style="text-align:right;color:#1a472a">Rs. {{ number_format($report['combined_total'], 0) }}</td>
            </tr>
        </tfoot>
    </table>
    <div class="footer">{{ org_name() }} &nbsp;|&nbsp; Confidential &nbsp;|&nbsp; {{ now()->format('d M Y') }}</div>
</body>
</html>
