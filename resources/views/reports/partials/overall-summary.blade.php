{{-- Income vs expenses per organization. Needs $summary from FundTransactionService::getOverallSummary() --}}
@php
    $fundNames = ['friday' => 'Friday Fund', 'welfare' => 'Welfare Fund', 'box' => 'Box Fund', 'other' => 'Other Fund', 'ramadan_zakat' => 'Ramadan / Zakat', 'monthly_fee' => 'Monthly Fee'];
@endphp
@if($summary['donation_only'])
    <div class="alert alert-info py-2 small">
        <i class="fas fa-info-circle me-1"></i>Fund type / person / group filter is on, so only donations are shown (expenses and fees are hidden).
    </div>
@endif
<div class="row g-3 mb-4">
    @foreach($summary['orgs'] as $org => $s)
    @php $isMasjid = $org === 'masjid'; @endphp
    <div class="col-lg-{{ count($summary['orgs']) > 1 ? 6 : 12 }}">
        <div class="card h-100" style="border-top:4px solid {{ $isMasjid ? '#2563eb' : '#6b21a8' }}">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-semibold"><i class="fas fa-{{ $isMasjid ? 'mosque' : 'book-open' }} me-2"></i>{{ org_name($org) }}</span>
                <span class="badge {{ $isMasjid ? 'badge-masjid' : 'badge-madrassa' }}">{{ ucfirst($org) }}</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <p class="small fw-semibold text-success mb-1"><i class="fas fa-arrow-down me-1"></i>Income</p>
                        <table class="table table-sm mb-0">
                            @foreach($s['by_fund'] as $type => $amt)
                                <tr><td class="small">{{ $fundNames[$type] ?? ucfirst($type) }}</td><td class="small text-end amount">Rs. {{ number_format($amt, 0) }}</td></tr>
                            @endforeach
                            @if($org === 'madrassa' && !$summary['donation_only'])
                                <tr><td class="small">Student Fees Collected</td><td class="small text-end amount">Rs. {{ number_format($s['fees'], 0) }}</td></tr>
                            @endif
                            @if(empty($s['by_fund']) && ($org !== 'madrassa' || $summary['donation_only']))
                                <tr><td class="small text-muted" colspan="2">No income</td></tr>
                            @endif
                            <tr class="fw-bold"><td class="small">Total Income</td><td class="small text-end amount text-success">Rs. {{ number_format($s['income'], 0) }}</td></tr>
                        </table>
                    </div>
                    @unless($summary['donation_only'])
                    <div class="col-md-6">
                        <p class="small fw-semibold text-danger mb-1"><i class="fas fa-arrow-up me-1"></i>Expenses</p>
                        <table class="table table-sm mb-0">
                            @forelse($s['expenses'] as $cat => $amt)
                                <tr><td class="small">{{ $cat }}</td><td class="small text-end amount">Rs. {{ number_format($amt, 0) }}</td></tr>
                            @empty
                                <tr><td class="small text-muted" colspan="2">No expenses</td></tr>
                            @endforelse
                            <tr class="fw-bold"><td class="small">Total Expenses</td><td class="small text-end amount text-danger">Rs. {{ number_format($s['spent'], 0) }}</td></tr>
                        </table>
                    </div>
                    @endunless
                </div>
                @unless($summary['donation_only'])
                <div class="mt-3 pt-2 border-top d-flex justify-content-between align-items-center">
                    <span class="small text-muted">Net Balance (income − expenses)</span>
                    <span class="fw-bold amount {{ $s['balance'] >= 0 ? 'text-success' : 'text-danger' }}">
                        {{ $s['balance'] < 0 ? '−' : '' }}Rs. {{ number_format(abs($s['balance']), 0) }}
                    </span>
                </div>
                @endunless
            </div>
        </div>
    </div>
    @endforeach
</div>
