<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contribution Report — {{ $person->display_name }}</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size:11px; color:#1a1a1a; }
        .header { background:#1e3a5f; color:white; padding:18px 24px; margin-bottom:20px; }
        .header h1 { font-size:18px; font-weight:bold; margin-bottom:2px; }
        .header p { font-size:11px; opacity:0.85; }
        .person-info { background:#f9fafb; border:1px solid #e5e7eb; border-radius:6px; padding:12px 16px; margin-bottom:18px; display:flex; gap:32px; }
        .info-item .label { font-size:9px; color:#666; text-transform:uppercase; margin-bottom:2px; }
        .info-item .value { font-size:12px; font-weight:bold; }
        .summary-grid { display:flex; gap:12px; margin-bottom:18px; }
        .summary-box { flex:1; border:1px solid #d1d5db; border-radius:6px; padding:10px 14px; background:#f9fafb; text-align:center; }
        .summary-box .label { font-size:9px; color:#666; text-transform:uppercase; margin-bottom:4px; }
        .summary-box .value { font-size:14px; font-weight:bold; }
        table { width:100%; border-collapse:collapse; font-size:10px; }
        thead th { background:#f3f4f6; padding:7px 10px; text-align:left; font-weight:bold; border-bottom:2px solid #d1d5db; font-size:9px; text-transform:uppercase; }
        tbody td { padding:6px 10px; border-bottom:1px solid #f0f0f0; }
        tbody tr:nth-child(even) { background:#fafafa; }
        tfoot td { padding:8px 10px; background:#f3f4f6; font-weight:bold; border-top:2px solid #d1d5db; }
        .badge { display:inline-block; padding:2px 6px; border-radius:10px; font-size:9px; font-weight:bold; }
        .badge-masjid { background:#dbeafe; color:#1e40af; }
        .badge-madrassa { background:#f3e8ff; color:#6b21a8; }
        .amount { font-family:'Courier New',monospace; }
        .footer { margin-top:24px; text-align:center; font-size:9px; color:#9ca3af; border-top:1px solid #e5e7eb; padding-top:10px; }
    </style>
</head>
<body>
    <div class="header">
        <div style="font-size:13px;font-weight:bold;letter-spacing:0.03em;margin-bottom:4px;">{{ org_name() }}</div>
        <h1>Contribution Report</h1>
        <p>{{ $person->display_name }} &nbsp;|&nbsp; Period: {{ $periodLabel }} &nbsp;|&nbsp; Generated: {{ now()->format('d M Y, H:i') }}</p>
    </div>

    <div class="person-info">
        <div class="info-item"><div class="label">Full Name</div><div class="value">{{ $person->display_name }}</div></div>
        <div class="info-item"><div class="label">Phone</div><div class="value">{{ $person->phone_number ?? '—' }}</div></div>
        <div class="info-item"><div class="label">Groups</div><div class="value">{{ $person->activeGroups->pluck('name')->join(', ') ?: '—' }}</div></div>
        <div class="info-item"><div class="label">Status</div><div class="value">{{ $person->is_active ? 'Active' : 'Inactive' }}</div></div>
    </div>

    <div class="summary-grid">
        <div class="summary-box">
            <div class="label">Masjid Contributions</div>
            <div class="value" style="color:#1e40af">Rs. {{ number_format($masjidTotal, 0) }}</div>
        </div>
        <div class="summary-box">
            <div class="label">Madrassa Contributions</div>
            <div class="value" style="color:#6b21a8">Rs. {{ number_format($madrassaTotal, 0) }}</div>
        </div>
        <div class="summary-box">
            <div class="label">Events &amp; Projects</div>
            <div class="value" style="color:#b45309">Rs. {{ number_format($eventsTotal + $projectsTotal, 0) }}</div>
        </div>
        <div class="summary-box">
            <div class="label">Grand Total</div>
            <div class="value" style="color:#1a472a">Rs. {{ number_format($grandTotal, 0) }}</div>
        </div>
        <div class="summary-box">
            <div class="label">Total Transactions</div>
            <div class="value">{{ $transactions->count() }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Date</th>
                <th>Organization</th>
                <th>Fund Type</th>
                <th>Month/Year</th>
                <th>Via</th>
                <th>Notes</th>
                <th style="text-align:right">Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $i => $t)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $t->transaction_date->format('d M Y') }}</td>
                <td><span class="badge badge-{{ $t->organization_type }}">{{ ucfirst($t->organization_type) }}</span></td>
                <td>{{ $t->fund_type_label }}</td>
                <td>{{ $t->month ? month_name($t->month, 'M').' '.$t->year : '—' }}</td>
                <td>{{ payment_method_label($t->payment_method) }}</td>
                <td>{{ $t->notes ?? '—' }}</td>
                <td class="amount" style="text-align:right">Rs. {{ number_format($t->amount, 0) }}</td>
            </tr>
            @empty
            <tr><td colspan="8" style="text-align:center;color:#9ca3af;padding:14px">No transactions found.</td></tr>
            @endforelse
        </tbody>
        @if($transactions->count())
        <tfoot>
            <tr>
                <td colspan="7" style="text-align:right">Total</td>
                <td class="amount" style="text-align:right;color:#1a472a">Rs. {{ number_format($total, 0) }}</td>
            </tr>
        </tfoot>
        @endif
    </table>

    @foreach([
        ['Event / Mehfil Donations', $eventDonations, $eventsTotal, 'donation_date', fn($r) => optional($r->mehfil)->title],
        ['Special Project Donations', $projectFundings, $projectsTotal, 'funding_date', fn($r) => optional($r->project)->title],
    ] as [$title, $rows, $sectionTotal, $dateCol, $for])
        @if($rows->count())
        <h3 style="font-size:12px;margin:16px 0 6px;color:#1e3a5f">{{ $title }}</h3>
        <table>
            <thead><tr><th>#</th><th>Date</th><th>For</th><th>Via</th><th>Notes</th><th style="text-align:right">Amount</th></tr></thead>
            <tbody>
                @foreach($rows as $i => $r)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $r->{$dateCol}->format('d M Y') }}</td>
                    <td>{{ $for($r) ?? '—' }}</td>
                    <td>{{ payment_method_label($r->payment_method) }}</td>
                    <td>{{ $r->notes ?? '—' }}</td>
                    <td class="amount" style="text-align:right">Rs. {{ number_format($r->amount, 0) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot><tr><td colspan="5" style="text-align:right">Total</td><td class="amount" style="text-align:right;color:#1a472a">Rs. {{ number_format($sectionTotal, 0) }}</td></tr></tfoot>
        </table>
        @endif
    @endforeach
    <div class="footer">{{ org_name() }} &nbsp;|&nbsp; Confidential &nbsp;|&nbsp; {{ now()->format('d M Y') }}</div>
</body>
</html>
