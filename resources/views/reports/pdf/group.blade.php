<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Group Report — {{ $group->name }} {{ $year }}</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size:11px; color:#1a1a1a; }
        .header { background:#1e3a5f; color:white; padding:18px 24px; margin-bottom:20px; }
        .header h1 { font-size:18px; font-weight:bold; margin-bottom:2px; }
        .header p { font-size:11px; opacity:0.85; }
        .summary-grid { display:flex; gap:12px; margin-bottom:18px; }
        .summary-box { flex:1; border:1px solid #d1d5db; border-radius:6px; padding:10px 14px; background:#f9fafb; text-align:center; }
        .summary-box .label { font-size:9px; color:#666; text-transform:uppercase; margin-bottom:4px; }
        .summary-box .value { font-size:14px; font-weight:bold; }
        table { width:100%; border-collapse:collapse; font-size:10px; }
        thead th { background:#f3f4f6; padding:7px 10px; text-align:left; font-weight:bold; border-bottom:2px solid #d1d5db; font-size:9px; text-transform:uppercase; }
        tbody td { padding:6px 10px; border-bottom:1px solid #f0f0f0; }
        tbody tr:nth-child(even) { background:#fafafa; }
        tfoot td { padding:8px 10px; background:#f3f4f6; font-weight:bold; border-top:2px solid #d1d5db; }
        .amount { font-family:'Courier New',monospace; }
        .footer { margin-top:24px; text-align:center; font-size:9px; color:#9ca3af; border-top:1px solid #e5e7eb; padding-top:10px; }
    </style>
</head>
<body>
    <div class="header">
        <div style="font-size:13px;font-weight:bold;letter-spacing:0.03em;margin-bottom:4px;">{{ org_name() }}</div>
        <h1>Group Report — {{ $group->name }}</h1>
        <p>Year: {{ $year }} &nbsp;|&nbsp; Generated: {{ now()->format('d M Y, H:i') }}</p>
    </div>

    <div class="summary-grid">
        <div class="summary-box">
            <div class="label">Active Members</div>
            <div class="value">{{ $members->count() }}</div>
        </div>
        <div class="summary-box">
            <div class="label">Masjid Funding</div>
            <div class="value" style="color:#1e40af">Rs. {{ number_format($masjidTotal, 0) }}</div>
        </div>
        <div class="summary-box">
            <div class="label">Madrassa Funding</div>
            <div class="value" style="color:#6b21a8">Rs. {{ number_format($madrassaTotal, 0) }}</div>
        </div>
        <div class="summary-box">
            <div class="label">Total Funding</div>
            <div class="value" style="color:#1a472a">Rs. {{ number_format($masjidTotal + $madrassaTotal, 0) }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Member Name</th>
                <th>Phone</th>
                <th>Joined Date</th>
                <th style="text-align:right">Masjid</th>
                <th style="text-align:right">Madrassa</th>
                <th style="text-align:right">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($memberContributions as $i => $mc)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td><strong>{{ $mc['membership']->person->display_name }}</strong></td>
                <td>{{ $mc['membership']->person->phone_number ?? '—' }}</td>
                <td>{{ optional($mc['membership']->joined_date)->format('d M Y') }}</td>
                <td class="amount" style="text-align:right">Rs. {{ number_format($mc['masjid'], 0) }}</td>
                <td class="amount" style="text-align:right">Rs. {{ number_format($mc['madrassa'], 0) }}</td>
                <td class="amount" style="text-align:right;font-weight:bold;color:#1a472a">Rs. {{ number_format($mc['total'], 0) }}</td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;color:#9ca3af;padding:14px">No members found.</td></tr>
            @endforelse
        </tbody>
        @if(count($memberContributions))
        <tfoot>
            <tr>
                <td colspan="4" style="text-align:right"><strong>Total</strong></td>
                <td class="amount" style="text-align:right;color:#1e40af">Rs. {{ number_format($masjidTotal, 0) }}</td>
                <td class="amount" style="text-align:right;color:#6b21a8">Rs. {{ number_format($madrassaTotal, 0) }}</td>
                <td class="amount" style="text-align:right;color:#1a472a">Rs. {{ number_format($masjidTotal + $madrassaTotal, 0) }}</td>
            </tr>
        </tfoot>
        @endif
    </table>
    <div class="footer">{{ org_name() }} &nbsp;|&nbsp; {{ now()->format('d M Y') }}</div>
</body>
</html>
