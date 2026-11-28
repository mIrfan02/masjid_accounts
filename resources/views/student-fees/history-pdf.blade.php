<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fee Record — {{ $student->student_name }}</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size:10px; color:#1a1a1a; }
        .header { background:#4c1d95; color:white; padding:16px 22px; margin-bottom:16px; }
        .header h1 { font-size:17px; font-weight:bold; margin-bottom:2px; }
        .header p { font-size:10px; opacity:0.85; }
        .totals { width:100%; margin-bottom:14px; border-collapse:collapse; }
        .totals td { border:1px solid #d1d5db; padding:8px 10px; background:#f9fafb; width:25%; }
        .totals .label { font-size:8px; color:#666; text-transform:uppercase; }
        .totals .value { font-size:13px; font-weight:bold; }
        h2 { font-size:12px; margin:14px 0 6px; color:#4c1d95; }
        table.list { width:100%; border-collapse:collapse; }
        table.list th { background:#f3f4f6; padding:5px 8px; text-align:left; font-size:8px; text-transform:uppercase; border-bottom:2px solid #d1d5db; }
        table.list td { padding:4px 8px; border-bottom:1px solid #eee; }
        .r { text-align:right; }
        .muted { color:#888; font-style:italic; }
        .red { color:#b91c1c; } .green { color:#15803d; }
        .footer { margin-top:20px; text-align:center; font-size:8px; color:#9ca3af; border-top:1px solid #e5e7eb; padding-top:8px; }
    </style>
</head>
<body>
    <div class="header">
        <div style="font-size:13px;font-weight:bold;letter-spacing:0.03em;margin-bottom:4px;">{{ org_name('madrassa') }}</div>
        <h1>Student Fee Record — {{ $student->student_name }}</h1>
        <p>Guardian: {{ $student->guardian_name ?? '—' }} &nbsp;|&nbsp; {{ $year ? "Year $year" : 'Complete record' }} &nbsp;|&nbsp; Generated: {{ now()->format('d M Y, H:i') }}</p>
    </div>

    <table class="totals"><tr>
        <td><div class="label">Total Fee</div><div class="value">Rs. {{ number_format($totals['due'], 0) }}</div></td>
        <td><div class="label">Discount</div><div class="value">Rs. {{ number_format($totals['discount'], 0) }}</div></td>
        <td><div class="label">Paid</div><div class="value green">Rs. {{ number_format($totals['paid'], 0) }}</div></td>
        <td><div class="label">Remaining</div><div class="value red">Rs. {{ number_format($totals['remaining'], 0) }}</div></td>
    </tr></table>

    @foreach($years as $y => $months)
        <h2>{{ $y }}</h2>
        <table class="list">
            <thead><tr><th>Month</th><th class="r">Fee</th><th class="r">Discount</th><th class="r">Paid</th><th class="r">Remaining</th><th>Paid On</th><th>Status</th></tr></thead>
            <tbody>
            @foreach($months as $row)
                @php $r = $row['record']; @endphp
                <tr>
                    <td>{{ month_name($row['month']) }}</td>
                    @if($r)
                        <td class="r">{{ number_format($r->amount_due, 0) }}</td>
                        <td class="r">{{ $r->discount > 0 ? number_format($r->discount, 0) : '—' }}</td>
                        <td class="r green">{{ number_format($r->amount_paid, 0) }}</td>
                        <td class="r {{ $r->remaining_amount > 0 ? 'red' : '' }}">{{ number_format($r->remaining_amount, 0) }}</td>
                        <td>{{ $r->payment_date?->format('d M Y') ?? '—' }}</td>
                        <td>{{ ucfirst($r->payment_status) }}</td>
                    @else
                        <td colspan="6" class="muted">Not recorded</td>
                    @endif
                </tr>
            @endforeach
            </tbody>
        </table>
    @endforeach

    <div class="footer">{{ org_name('madrassa') }} &nbsp;|&nbsp; Confidential &nbsp;|&nbsp; {{ now()->format('d M Y') }}</div>
</body>
</html>
