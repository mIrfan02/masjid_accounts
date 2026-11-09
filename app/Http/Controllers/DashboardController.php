<?php
namespace App\Http\Controllers;

use App\Models\FundTransaction;
use App\Models\Expense;
use App\Models\Person;
use App\Models\Student;
use App\Models\StudentFeeRecord;
use App\Models\Group;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $now   = Carbon::now();
        $month = $now->month;
        $year  = $now->year;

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

        return view('dashboard', compact(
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
