<?php
namespace App\Http\Controllers;

use App\Models\FundTransaction;
use App\Models\Expense;
use App\Models\Person;
use App\Models\Student;
use App\Models\StudentFeeRecord;
use App\Models\Group;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Month / year chosen at the top of the dashboard (defaults to the current month)
        $month = (int) $request->get('month', now()->month);
        $year  = current_year_only() ? now()->year : (int) $request->get('year', now()->year);
        if ($month < 1 || $month > 12) $month = now()->month;
        if ($year < 2000 || $year > 2100) $year = now()->year;
        $periodLabel = month_name($month) . ' ' . $year;

        // ── Funding ───────────────────────────────────────────────────────────
        $masjidCurrentMonth   = FundTransaction::masjid()->active()->forMonth($month, $year)->sum('amount');
        $masjidCurrentYear    = FundTransaction::masjid()->active()->forYear($year)->sum('amount');
        $madrassaCurrentMonth = FundTransaction::madrassa()->active()->forMonth($month, $year)->sum('amount');
        $madrassaCurrentYear  = FundTransaction::madrassa()->active()->forYear($year)->sum('amount');

        // ── Expenses ──────────────────────────────────────────────────────────
        $masjidExpenseMonth   = Expense::where('organization_type','masjid')->active()->forMonth($month, $year)->sum('amount');
        $masjidExpenseYear    = Expense::where('organization_type','masjid')->active()->forYear($year)->sum('amount');
        $madrassaExpenseMonth = Expense::where('organization_type','madrassa')->active()->forMonth($month, $year)->sum('amount');
        $madrassaExpenseYear  = Expense::where('organization_type','madrassa')->active()->forYear($year)->sum('amount');

        // ── Net Balances ──────────────────────────────────────────────────────
        $masjidBalanceMonth   = $masjidCurrentMonth - $masjidExpenseMonth;
        $masjidBalanceYear    = $masjidCurrentYear  - $masjidExpenseYear;
        $madrassaBalanceMonth = $madrassaCurrentMonth - $madrassaExpenseMonth;
        $madrassaBalanceYear  = $madrassaCurrentYear  - $madrassaExpenseYear;

        // ── Latest transactions ───────────────────────────────────────────────
        $latestTransactions = FundTransaction::active()
            ->with(['person', 'student', 'boxLocation', 'createdBy'])
            ->latest('transaction_date')->take(8)->get();

        $latestExpenses = Expense::active()
            ->with(['person', 'staff', 'createdBy'])
            ->latest('expense_date')->take(5)->get();

        // ── Top funders ───────────────────────────────────────────────────────
        $topFunders = Person::withSum(['fundTransactions as total_amount' => fn($q) => $q->active()], 'amount')
            ->having('total_amount', '>', 0)
            ->orderByDesc('total_amount')
            ->take(5)->get();

        // ── Welfare ───────────────────────────────────────────────────────────
        $welfareTotal = FundTransaction::active()->forYear($year)->where('fund_type', 'welfare')->sum('amount');

        // ── People & students ─────────────────────────────────────────────────
        $activePeople   = Person::active()->count();
        $activeStudents = Student::active()->count();

        // ── Student fees ──────────────────────────────────────────────────────
        $feeStats    = StudentFeeRecord::where('month', $month)->where('year', $year);
        $feeCollected = (clone $feeStats)->sum('amount_paid');
        $feeExpected  = (clone $feeStats)->sum(\Illuminate\Support\Facades\DB::raw('amount_due - discount'));

        // ── Monthly donations per organization, by fund type ─────────────────
        $fundBreakdown = [];
        foreach (['masjid', 'madrassa'] as $org) {
            $fundBreakdown[$org] = FundTransaction::active()->where('organization_type', $org)->forMonth($month, $year)
                ->selectRaw('fund_type, SUM(amount) as total, COUNT(*) as cnt')
                ->groupBy('fund_type')->get()
                ->mapWithKeys(fn ($r) => [$r->fund_type => ['total' => (float) $r->total, 'count' => (int) $r->cnt]])
                ->all();
        }
        $donorCount = [
            'masjid'   => FundTransaction::active()->masjid()->forMonth($month, $year)->whereNotNull('person_id')->distinct()->count('person_id'),
            'madrassa' => FundTransaction::active()->madrassa()->forMonth($month, $year)->whereNotNull('person_id')->distinct()->count('person_id'),
        ];

        // ── 12-month series for the chart (selected year) ─────────────────────
        $series = ['masjid' => array_fill(1, 12, 0), 'madrassa' => array_fill(1, 12, 0)];
        FundTransaction::active()->forYear($year)
            ->selectRaw('organization_type, month, SUM(amount) as total')
            ->groupBy('organization_type', 'month')->get()
            ->each(function ($r) use (&$series) {
                if (isset($series[$r->organization_type][$r->month])) $series[$r->organization_type][$r->month] = (float) $r->total;
            });
        $series = ['masjid' => array_values($series['masjid']), 'madrassa' => array_values($series['madrassa'])];

        $availableYears = current_year_only()
            ? [now()->year]
            : range(now()->year, min(now()->year, (int) (FundTransaction::min('year') ?: now()->year)));

        return view('dashboard', compact(
            'periodLabel', 'fundBreakdown', 'donorCount', 'series', 'availableYears',
            'masjidCurrentMonth', 'masjidCurrentYear',
            'madrassaCurrentMonth', 'madrassaCurrentYear',
            'masjidExpenseMonth', 'masjidExpenseYear',
            'madrassaExpenseMonth', 'madrassaExpenseYear',
            'masjidBalanceMonth', 'masjidBalanceYear',
            'madrassaBalanceMonth', 'madrassaBalanceYear',
            'latestTransactions', 'latestExpenses',
            'topFunders', 'welfareTotal',
            'activePeople', 'activeStudents',
            'feeCollected', 'feeExpected',
            'month', 'year'
        ));
    }
}
