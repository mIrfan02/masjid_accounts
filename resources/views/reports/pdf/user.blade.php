<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Collection Report</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size:10px; color:#1a1a1a; }
        .header { background:#1e3a5f; color:white; padding:16px 22px; margin-bottom:18px; }
        .header h1 { font-size:17px; font-weight:bold; margin-bottom:2px; }
        .header p { font-size:10px; opacity:0.85; }
        .summary { width:100%; border-collapse:separate; border-spacing:8px 0; margin-bottom:18px; }
        .summary td { border:1px solid #d1d5db; border-radius:6px; padding:10px; background:#f9fafb; text-align:center; width:25%; }
        .summary .label { font-size:9px; color:#666; text-transform:uppercase; margin-bottom:4px; }
        .summary .value { font-size:14px; font-weight:bold; }
        h2 { font-size:12px; margin:14px 0 6px; color:#1e3a5f; }
        table.list { width:100%; border-collapse:collapse; font-size:9px; }
        table.list thead th { background:#f3f4f6; padding:6px 8px; text-align:left; font-weight:bold; border-bottom:2px solid #d1d5db; font-size:8px; text-transform:uppercase; }
        table.list tbody td { padding:5px 8px; border-bottom:1px solid #f0f0f0; }
        table.list tfoot td { padding:7px 8px; background:#f3f4f6; font-weight:bold; border-top:2px solid #d1d5db; }
        .text-end { text-align:right; }
        .amount { font-family:'Courier New',monospace; }
        .muted { color:#888; }
        .footer { margin-top:18px; text-align:center; font-size:9px; color:#9ca3af; border-top:1px solid #e5e7eb; padding-top:8px; }
    </style>
</head>
<body>
    <div class="header">
        <div style="font-size:13px;font-weight:bold;letter-spacing:0.03em;margin-bottom:4px;">{{ org_name() }}</div>
        <h1>User Collection Report</h1>
        <p>{{ $user ? $user->name : 'All users' }} &nbsp;|&nbsp; Period: {{ $periodLabel }} &nbsp;|&nbsp; Generated: {{ now()->format('d M Y, H:i') }}</p>
    </div>

    @if(!$user)
        <table class="list">
            <thead><tr><th>User</th><th class="text-end">Masjid</th><th class="text-end">Madrassa</th><th class="text-end">Student Fees</th><th class="text-end">Total Collected</th><th class="text-end">Expenses</th></tr></thead>
            <tbody>
                @forelse($summary as $row)
                <tr>
                    <td>{{ $row['user']->name }} <span class="muted">({{ $row['count'] }})</span></td>
                    <td class="text-end amount">Rs. {{ number_format($row['masjid'], 0) }}</td>
                    <td class="text-end amount">Rs. {{ number_format($row['madrassa'], 0) }}</td>
                    <td class="text-end amount">Rs. {{ number_format($row['fees'], 0) }}</td>
                    <td class="text-end amount"><strong>Rs. {{ number_format($row['masjid'] + $row['madrassa'] + $row['fees'], 0) }}</strong></td>
                    <td class="text-end amount">Rs. {{ number_format($row['expenses'], 0) }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="muted" style="text-align:center;padding:14px">Nothing was recorded in this period.</td></tr>
                @endforelse
            </tbody>
            @if($summary->isNotEmpty())
            <tfoot><tr>
                <td>Total</td>
                <td class="text-end amount">Rs. {{ number_format($summary->sum('masjid'), 0) }}</td>
                <td class="text-end amount">Rs. {{ number_format($summary->sum('madrassa'), 0) }}</td>
                <td class="text-end amount">Rs. {{ number_format($summary->sum('fees'), 0) }}</td>
                <td class="text-end amount">Rs. {{ number_format($summary->sum('masjid') + $summary->sum('madrassa') + $summary->sum('fees'), 0) }}</td>
                <td class="text-end amount">Rs. {{ number_format($summary->sum('expenses'), 0) }}</td>
            </tr></tfoot>
            @endif
        </table>
    @else
        <table class="summary"><tr>
            <td><div class="label">Masjid Funds</div><div class="value" style="color:#1e40af">Rs. {{ number_format($masjidTotal, 0) }}</div></td>
            <td><div class="label">Madrassa Funds</div><div class="value" style="color:#6b21a8">Rs. {{ number_format($madrassaTotal, 0) }}</div></td>
            <td><div class="label">Student Fees</div><div class="value" style="color:#166534">Rs. {{ number_format($feesTotal, 0) }}</div></td>
            <td><div class="label">Expenses Entered</div><div class="value" style="color:#991b1b">Rs. {{ number_format($expensesTotal, 0) }}</div></td>
        </tr></table>

        <h2>Funds Recorded ({{ $transactions->count() }})</h2>
        <table class="list">
            <thead><tr><th>Date</th><th>Org</th><th>Fund</th><th>Donor / Source</th><th class="text-end">Amount</th></tr></thead>
            <tbody>
                @forelse($transactions as $t)
                <tr>
                    <td>{{ $t->transaction_date->format('d M Y') }}</td>
                    <td>{{ ucfirst($t->organization_type) }}</td>
                    <td>{{ $t->fund_type_label }}</td>
                    <td>{{ $t->donor_name }}</td>
                    <td class="text-end amount">Rs. {{ number_format($t->amount, 0) }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="muted">No fund entries.</td></tr>
                @endforelse
            </tbody>
        </table>

        <h2>Student Fees Collected ({{ $feeRecords->count() }})</h2>
        <table class="list">
            <thead><tr><th>Student</th><th>For Month</th><th>Paid On</th><th>Status</th><th class="text-end">Paid</th></tr></thead>
            <tbody>
                @forelse($feeRecords as $f)
                <tr>
                    <td>{{ optional($f->student)->student_name ?? '—' }}</td>
                    <td>{{ month_name($f->month) }} {{ $f->year }}</td>
                    <td>{{ optional($f->payment_date)->format('d M Y') ?? '—' }}</td>
                    <td>{{ ucfirst($f->payment_status) }}</td>
                    <td class="text-end amount">Rs. {{ number_format($f->amount_paid, 0) }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="muted">No fees collected.</td></tr>
                @endforelse
            </tbody>
        </table>

        <h2>Expenses Entered ({{ $expenseList->count() }})</h2>
        <table class="list">
            <thead><tr><th>Date</th><th>Org</th><th>Description</th><th>Method</th><th class="text-end">Amount</th></tr></thead>
            <tbody>
                @forelse($expenseList as $e)
                <tr>
                    <td>{{ $e->expense_date->format('d M Y') }}</td>
                    <td>{{ ucfirst($e->organization_type) }}</td>
                    <td>{{ $e->full_description }}{{ $e->payee_name ? ' — ' . $e->payee_name : '' }}</td>
                    <td>{{ payment_method_label($e->payment_method) }}</td>
                    <td class="text-end amount">Rs. {{ number_format($e->amount, 0) }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="muted">No expenses entered.</td></tr>
                @endforelse
            </tbody>
        </table>
    @endif

    <div class="footer">{{ org_name() }} — User Collection Report</div>
</body>
</html>
