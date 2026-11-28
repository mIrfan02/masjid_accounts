<?php
namespace App\Services;

use App\Models\FundTransaction;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;

class FundTransactionService
{
    public function create(array $data): FundTransaction
    {
        return DB::transaction(function () use ($data) {
            // Default transaction_date to today if not provided
            if (empty($data['transaction_date'])) {
                $data['transaction_date'] = now()->toDateString();
            }
            // Default month/year from transaction_date if not set
            if (empty($data['month'])) {
                $data['month'] = now()->month;
            }
            if (empty($data['year'])) {
                $data['year'] = now()->year;
            }
            $data['created_by'] = auth()->id();
            $data['updated_by'] = auth()->id();
            $transaction = FundTransaction::create($data);
            AuditLog::record('created', $transaction, [], $transaction->toArray());
            return $transaction;
        });
    }

    public function update(FundTransaction $transaction, array $data): FundTransaction
    {
        return DB::transaction(function () use ($transaction, $data) {
            $oldValues = $transaction->toArray();
            $data['updated_by'] = auth()->id();
            $transaction->update($data);
            AuditLog::record('updated', $transaction, $oldValues, $transaction->fresh()->toArray());
            return $transaction->fresh();
        });
    }

    public function void(FundTransaction $transaction, string $reason = ''): FundTransaction
    {
        return DB::transaction(function () use ($transaction, $reason) {
            $oldValues = $transaction->toArray();
            $transaction->update(['is_voided' => true, 'notes' => $transaction->notes . ($reason ? " [VOIDED: $reason]" : " [VOIDED]"), 'updated_by' => auth()->id()]);
            AuditLog::record('voided', $transaction, $oldValues, $transaction->fresh()->toArray());
            return $transaction->fresh();
        });
    }

    public function delete(FundTransaction $transaction): bool
    {
        return DB::transaction(function () use ($transaction) {
            AuditLog::record('deleted', $transaction, $transaction->toArray(), []);
            return $transaction->delete();
        });
    }

    public function getMasjidMonthlyReport(int $month, int $year): array
    {
        $query = FundTransaction::masjid()->active()->forMonth($month, $year);
        return [
            'friday' => (clone $query)->ofType('friday')->sum('amount'),
            'welfare' => (clone $query)->ofType('welfare')->sum('amount'),
            'box' => (clone $query)->ofType('box')->sum('amount'),
            'other' => (clone $query)->ofType('other')->sum('amount'),
            'total' => (clone $query)->sum('amount'),
            'transactions' => (clone $query)->with(['person', 'boxLocation', 'createdBy'])->latest('transaction_date')->get(),
        ];
    }

    public function getMasjidYearlyReport(int $year): array
    {
        $query = FundTransaction::masjid()->active()->forYear($year);
        $monthlyData = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthlyData[$m] = (clone $query)->where('month', $m)->sum('amount');
        }
        return [
            'friday' => (clone $query)->ofType('friday')->sum('amount'),
            'welfare' => (clone $query)->ofType('welfare')->sum('amount'),
            'box' => (clone $query)->ofType('box')->sum('amount'),
            'other' => (clone $query)->ofType('other')->sum('amount'),
            'total' => (clone $query)->sum('amount'),
            'monthly_breakdown' => $monthlyData,
        ];
    }

    public function getMadrassaMonthlyReport(int $month, int $year): array
    {
        $query = FundTransaction::madrassa()->active()->forMonth($month, $year);
        return [
            'welfare' => (clone $query)->ofType('welfare')->sum('amount'),
            'box' => (clone $query)->ofType('box')->sum('amount'),
            'other' => (clone $query)->ofType('other')->sum('amount'),
            'ramadan_zakat' => (clone $query)->ofType('ramadan_zakat')->sum('amount'),
            'total' => (clone $query)->sum('amount'),
            'transactions' => (clone $query)->with(['person', 'student', 'boxLocation', 'createdBy'])->latest('transaction_date')->get(),
        ];
    }

    public function getMadrassaYearlyReport(int $year): array
    {
        $query = FundTransaction::madrassa()->active()->forYear($year);
        $monthlyData = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthlyData[$m] = (clone $query)->where('month', $m)->sum('amount');
        }
        return [
            'welfare' => (clone $query)->ofType('welfare')->sum('amount'),
            'box' => (clone $query)->ofType('box')->sum('amount'),
            'other' => (clone $query)->ofType('other')->sum('amount'),
            'ramadan_zakat' => (clone $query)->ofType('ramadan_zakat')->sum('amount'),
            'total' => (clone $query)->sum('amount'),
            'monthly_breakdown' => $monthlyData,
        ];
    }

    public function getOverallReport(array $filters = [], bool $paginate = true): array
    {
        $query = FundTransaction::active();
        if (!empty($filters['start_date'])) $query->where('transaction_date', '>=', $filters['start_date']);
        if (!empty($filters['end_date'])) $query->where('transaction_date', '<=', $filters['end_date']);
        if (!empty($filters['month'])) $query->where('month', $filters['month']);
        if (!empty($filters['year'])) $query->where('year', $filters['year']);
        if (!empty($filters['organization_type'])) $query->where('organization_type', $filters['organization_type']);
        if (!empty($filters['fund_type'])) $query->where('fund_type', $filters['fund_type']);
        if (!empty($filters['person_id'])) $query->where('person_id', $filters['person_id'])->notSecret();
        if (!empty($filters['group_id'])) $query->where('group_id', $filters['group_id']);

        return [
            'masjid_total' => (clone $query)->masjid()->sum('amount'),
            'madrassa_total' => (clone $query)->madrassa()->sum('amount'),
            'combined_total' => (clone $query)->sum('amount'),
            'transactions' => $paginate
                ? (clone $query)->with(['person', 'student', 'boxLocation', 'createdBy'])->latest('transaction_date')->paginate(50)->withQueryString()
                : (clone $query)->with(['person', 'student', 'boxLocation', 'createdBy'])->latest('transaction_date')->get(),
        ];
    }

    /**
     * Income vs expenses per organization for the overall report.
     * Date range / month / year / organization filters apply to everything;
     * fund type / person / group filters only narrow the donations.
     */
    public function getOverallSummary(array $filters = []): array
    {
        $donationOnly = !empty($filters['fund_type']) || !empty($filters['person_id']) || !empty($filters['group_id']);
        $orgs = !empty($filters['organization_type']) ? [$filters['organization_type']] : ['masjid', 'madrassa'];

        $period = function ($q, string $dateCol) use ($filters) {
            if (!empty($filters['start_date'])) $q->whereDate($dateCol, '>=', $filters['start_date']);
            if (!empty($filters['end_date']))   $q->whereDate($dateCol, '<=', $filters['end_date']);
            if (!empty($filters['month']))      $q->where('month', $filters['month']);
            if (!empty($filters['year']))       $q->where('year', $filters['year']);
            return $q;
        };

        $out = [];
        foreach ($orgs as $org) {
            $donations = $period(FundTransaction::active()->where('organization_type', $org), 'transaction_date');
            if (!empty($filters['fund_type'])) $donations->where('fund_type', $filters['fund_type']);
            if (!empty($filters['person_id'])) $donations->where('person_id', $filters['person_id'])->notSecret();
            if (!empty($filters['group_id']))  $donations->where('group_id', $filters['group_id']);

            $byFund = (clone $donations)->selectRaw('fund_type, SUM(amount) as total')->groupBy('fund_type')
                ->pluck('total', 'fund_type')->map(fn ($v) => (float) $v)->all();

            $fees = 0.0;
            $expenses = [];
            if (!$donationOnly) {
                if ($org === 'madrassa') {
                    $fees = (float) $period(\App\Models\StudentFeeRecord::query(), 'payment_date')->sum('amount_paid');
                }
                $expenses = $period(\App\Models\Expense::active()->where('organization_type', $org), 'expense_date')
                    ->selectRaw('category, SUM(amount) as total')->groupBy('category')
                    ->pluck('total', 'category')
                    ->mapWithKeys(fn ($v, $cat) => [(\App\Models\Expense::CATEGORIES[$org][$cat] ?? ucfirst($cat)) => (float) $v])
                    ->all();
            }

            $income  = array_sum($byFund) + $fees;
            $spent   = array_sum($expenses);
            $out[$org] = [
                'by_fund'   => $byFund,
                'donations' => array_sum($byFund),
                'fees'      => $fees,
                'income'    => $income,
                'expenses'  => $expenses,
                'spent'     => $spent,
                'balance'   => $income - $spent,
            ];
        }

        return ['orgs' => $out, 'donation_only' => $donationOnly];
    }
}
