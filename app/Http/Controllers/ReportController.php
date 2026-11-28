<?php
namespace App\Http\Controllers;

use App\Services\FundTransactionService;
use App\Services\StudentFeeService;
use App\Models\Person;
use App\Models\Group;
use App\Models\FundTransaction;
use App\Models\StudentFeeRecord;
use App\Models\Expense;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function __construct(
        private FundTransactionService $transactionService,
        private StudentFeeService $feeService
    ) {}

    public function masjidMonthly(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);
        $report = $this->transactionService->getMasjidMonthlyReport($month, $year);
        $report['transactions'] = paginate_collection($report['transactions']);
        $monthName = Carbon::createFromDate($year, $month, 1)->format('F Y');
        return view('reports.masjid.monthly', compact('report', 'month', 'year', 'monthName'));
    }

    public function masjidMonthlyPdf(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);
        $report = $this->transactionService->getMasjidMonthlyReport($month, $year);
        $monthName = Carbon::createFromDate($year, $month, 1)->format('F Y');
        $pdf = Pdf::loadView('reports.pdf.masjid-monthly', compact('report', 'month', 'year', 'monthName'))->setPaper('a4', 'portrait');
        return $pdf->download("masjid-report-{$monthName}.pdf");
    }

    public function masjidYearly(Request $request)
    {
        $year = $request->get('year', now()->year);
        $report = $this->transactionService->getMasjidYearlyReport($year);
        return view('reports.masjid.yearly', compact('report', 'year'));
    }

    public function masjidYearlyPdf(Request $request)
    {
        $year = $request->get('year', now()->year);
        $report = $this->transactionService->getMasjidYearlyReport($year);
        $pdf = Pdf::loadView('reports.pdf.masjid-yearly', compact('report', 'year'))->setPaper('a4', 'portrait');
        return $pdf->download("masjid-yearly-report-{$year}.pdf");
    }

    public function madrassaMonthly(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);
        $report = $this->transactionService->getMadrassaMonthlyReport($month, $year);
        $report['transactions'] = paginate_collection($report['transactions']);
        $feeReport = $this->feeService->getMonthlyReport($month, $year);
        $monthName = Carbon::createFromDate($year, $month, 1)->format('F Y');
        return view('reports.madrassa.monthly', compact('report', 'feeReport', 'month', 'year', 'monthName'));
    }

    public function madrassaMonthlyPdf(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);
        $report = $this->transactionService->getMadrassaMonthlyReport($month, $year);
        $feeReport = $this->feeService->getMonthlyReport($month, $year);
        $monthName = Carbon::createFromDate($year, $month, 1)->format('F Y');
        $pdf = Pdf::loadView('reports.pdf.madrassa-monthly', compact('report', 'feeReport', 'month', 'year', 'monthName'))->setPaper('a4', 'portrait');
        return $pdf->download("madrassa-report-{$monthName}.pdf");
    }

    public function madrassaYearly(Request $request)
    {
        $year = $request->get('year', now()->year);
        $report = $this->transactionService->getMadrassaYearlyReport($year);
        return view('reports.madrassa.yearly', compact('report', 'year'));
    }

    public function madrassaYearlyPdf(Request $request)
    {
        $year = $request->get('year', now()->year);
        $report = $this->transactionService->getMadrassaYearlyReport($year);
        $pdf = Pdf::loadView('reports.pdf.madrassa-yearly', compact('report', 'year'))->setPaper('a4', 'portrait');
        return $pdf->download("madrassa-yearly-report-{$year}.pdf");
    }

    // Person contributions filtered by date range, month and/or year (org filter applies to the list only)
    // $paginate: the web page shows pages of rows, the PDF needs every row
    private function personReportData(Request $request, Person $person, bool $paginate = false): array
    {
        $person->load('activeGroups');

        $base = $person->fundTransactions()->active()
            ->when($request->filled('start_date'), fn($q) => $q->where('transaction_date', '>=', $request->start_date))
            ->when($request->filled('end_date'),   fn($q) => $q->where('transaction_date', '<=', $request->end_date))
            ->when($request->filled('month'),      fn($q) => $q->where('month', $request->month))
            ->when($request->filled('year'),       fn($q) => $q->where('year', $request->year));

        $rows = fn($q, string $pageName) => $paginate
            ? $q->paginate(25, ['*'], $pageName)->withQueryString()
            : $q->get();

        $transactions = $rows((clone $base)
            ->when($request->filled('org_filter'), fn($q) => $q->where('organization_type', $request->org_filter))
            ->with(['boxLocation'])
            ->orderByDesc('transaction_date'), 'tx_page');

        $masjidTotal   = (clone $base)->where('organization_type', 'masjid')->sum('amount');
        $madrassaTotal = (clone $base)->where('organization_type', 'madrassa')->sum('amount');
        $total = $masjidTotal + $madrassaTotal;
        $periodLabel = $this->periodLabel($request);

        // Event (Mehfil) and Special Project donations have only a date, so filter on that
        $byDate = fn(string $col) => fn($q) => $q
            ->when($request->filled('start_date'), fn($q) => $q->whereDate($col, '>=', $request->start_date))
            ->when($request->filled('end_date'),   fn($q) => $q->whereDate($col, '<=', $request->end_date))
            ->when($request->filled('month'),      fn($q) => $q->whereMonth($col, $request->month))
            ->when($request->filled('year'),       fn($q) => $q->whereYear($col, $request->year));
        $byOrg = fn($q) => $q->when($request->filled('org_filter'),
            fn($q) => $q->whereIn('organization_type', [$request->org_filter, 'both']));

        $eventsQuery = $person->mehfilDonations()->where($byDate('donation_date'))->whereHas('mehfil', $byOrg);
        $projectsQuery = $person->projectFundings()->where($byDate('funding_date'))->whereHas('project', $byOrg);

        $eventDonations  = $rows((clone $eventsQuery)->with('mehfil')->orderByDesc('donation_date'), 'events_page');
        $projectFundings = $rows((clone $projectsQuery)->with('project')->orderByDesc('funding_date'), 'projects_page');

        $eventsTotal   = (clone $eventsQuery)->sum('amount');
        $projectsTotal = (clone $projectsQuery)->sum('amount');
        $grandTotal    = $total + $eventsTotal + $projectsTotal;

        return compact('person', 'transactions', 'masjidTotal', 'madrassaTotal', 'total', 'periodLabel',
            'eventDonations', 'projectFundings', 'eventsTotal', 'projectsTotal', 'grandTotal');
    }

    private function periodLabel(Request $request): string
    {
        if ($request->filled('month') && $request->filled('year')) return month_name($request->month) . ' ' . $request->year;
        if ($request->filled('year'))  return 'Year ' . $request->year;
        if ($request->filled('month')) return month_name($request->month) . ' (all years)';
        if ($request->filled('start_date') || $request->filled('end_date')) {
            return ($request->start_date ?: '…') . ' to ' . ($request->end_date ?: '…');
        }
        return 'All time';
    }

    public function personReport(Request $request, Person $person)
    {
        abort_if($person->is_hidden, 403);
        return view('reports.person', $this->personReportData($request, $person, paginate: true));
    }

    public function personReportPdf(Request $request, Person $person)
    {
        abort_if($person->is_hidden, 403);
        $data = $this->personReportData($request, $person);
        // The Masjid-only / Madrassa-only PDFs total just the filtered list
        if ($request->filled('org_filter')) {
            $data['masjidTotal']   = $data['transactions']->where('organization_type', 'masjid')->sum('amount');
            $data['madrassaTotal'] = $data['transactions']->where('organization_type', 'madrassa')->sum('amount');
            $data['total']         = $data['masjidTotal'] + $data['madrassaTotal'];
            $data['grandTotal']    = $data['total'] + $data['eventsTotal'] + $data['projectsTotal'];
        }
        $pdf =Pdf::loadView('reports.pdf.person', $data)->setPaper('a4', 'portrait');
        return $pdf->download("person-report-{$person->id}.pdf");
    }

    public function groupReport(Request $request, Group $group)
    {
        $year = $request->get('year', now()->year);
        $members = $group->memberships()->with('person')->where('is_active', true)->paginate(25)->withQueryString();
        $masjidTotal = FundTransaction::active()->masjid()->where('group_id', $group->id)->forYear($year)->sum('amount');
        $madrassaTotal = FundTransaction::active()->madrassa()->where('group_id', $group->id)->forYear($year)->sum('amount');

        $memberContributions = $members->getCollection()->map(function($m) use ($year) {
            $masjid = FundTransaction::active()->notSecret()->masjid()->where('person_id', $m->person_id)->forYear($year)->sum('amount');
            $madrassa = FundTransaction::active()->notSecret()->madrassa()->where('person_id', $m->person_id)->forYear($year)->sum('amount');
            return ['membership' => $m, 'masjid' => $masjid, 'madrassa' => $madrassa, 'total' => $masjid + $madrassa];
        });

        return view('reports.group', compact('group', 'members', 'memberContributions', 'masjidTotal', 'madrassaTotal', 'year'));
    }

    public function groupReportPdf(Request $request, Group $group)
    {
        $year = $request->get('year', now()->year);
        $members = $group->memberships()->with('person')->where('is_active', true)->get();
        $masjidTotal = FundTransaction::active()->masjid()->where('group_id', $group->id)->forYear($year)->sum('amount');
        $madrassaTotal = FundTransaction::active()->madrassa()->where('group_id', $group->id)->forYear($year)->sum('amount');
        $memberContributions = $members->map(function($m) use ($year) {
            $masjid = FundTransaction::active()->notSecret()->masjid()->where('person_id', $m->person_id)->forYear($year)->sum('amount');
            $madrassa = FundTransaction::active()->notSecret()->madrassa()->where('person_id', $m->person_id)->forYear($year)->sum('amount');
            return ['membership' => $m, 'masjid' => $masjid, 'madrassa' => $madrassa, 'total' => $masjid + $madrassa];
        });
        $pdf = Pdf::loadView('reports.pdf.group', compact('group', 'members', 'memberContributions', 'masjidTotal', 'madrassaTotal', 'year'))->setPaper('a4', 'portrait');
        return $pdf->download("group-report-{$group->name}-{$year}.pdf");
    }

    /**
     * What each system user recorded in a month or a whole year:
     * funds collected, student fees collected and expenses entered.
     */
    private function userReportData(Request $request, bool $paginate = false): array
    {
        $period = $request->get('period', 'month') === 'year' ? 'year' : 'month';
        $month  = (int) $request->get('month', now()->month);
        $year   = (int) $request->get('year', now()->year);
        $users  = User::orderBy('name')->get();
        $user   = $request->filled('user_id') ? $users->firstWhere('id', (int) $request->user_id) : null;

        $inPeriod = fn($q) => $period === 'month' ? $q->where('month', $month)->where('year', $year) : $q->where('year', $year);
        $funds    = fn() => FundTransaction::active()->where($inPeriod);
        $fees     = fn() => StudentFeeRecord::where($inPeriod)->where('amount_paid', '>', 0);
        $expenses = fn() => Expense::active()->where($inPeriod);

        $periodLabel = $period === 'month' ? month_name($month) . ' ' . $year : 'Year ' . $year;
        $data = compact('period', 'month', 'year', 'users', 'user', 'periodLabel');

        if (!$user) {
            // Summary of every user for the period
            $data['summary'] = $users->map(fn($u) => [
                'user'     => $u,
                'masjid'   => $funds()->masjid()->where('created_by', $u->id)->sum('amount'),
                'madrassa' => $funds()->madrassa()->where('created_by', $u->id)->sum('amount'),
                'fees'     => $fees()->where('recorded_by', $u->id)->sum('amount_paid'),
                'expenses' => $expenses()->where('created_by', $u->id)->sum('amount'),
                'count'    => $funds()->where('created_by', $u->id)->count(),
            ])->filter(fn($r) => $r['masjid'] + $r['madrassa'] + $r['fees'] + $r['expenses'] > 0)->values();
            return $data;
        }

        $userFunds    = fn() => $funds()->where('created_by', $user->id);
        $userFees     = fn() => $fees()->where('recorded_by', $user->id);
        $userExpenses = fn() => $expenses()->where('created_by', $user->id);
        $rows = fn($q, string $pageName) => $paginate ? $q->paginate(25, ['*'], $pageName)->withQueryString() : $q->get();

        // Totals come from the full period, not just the rows on the current page
        $byFundType = $userFunds()->selectRaw('organization_type, fund_type, SUM(amount) as total')
            ->groupBy('organization_type', 'fund_type')->get()
            ->mapWithKeys(fn($r) => [ucfirst($r->organization_type) . ' — ' . $r->fund_type_label => (float) $r->total])
            ->sortDesc();

        return $data + [
            'transactions'  => $rows($userFunds()->with(['person', 'student', 'boxLocation'])->orderByDesc('transaction_date'), 'tx_page'),
            'feeRecords'    => $rows($userFees()->with('student')->orderByDesc('payment_date'), 'fees_page'),
            'expenseList'   => $rows($userExpenses()->with(['staff', 'person'])->orderByDesc('expense_date'), 'expenses_page'),
            'byFundType'    => $byFundType,
            'masjidTotal'   => $userFunds()->masjid()->sum('amount'),
            'madrassaTotal' => $userFunds()->madrassa()->sum('amount'),
            'feesTotal'     => $userFees()->sum('amount_paid'),
            'expensesTotal' => $userExpenses()->sum('amount'),
        ];
    }

    public function userReport(Request $request)
    {
        return view('reports.user', $this->userReportData($request, paginate: true));
    }

    public function userReportPdf(Request $request)
    {
        $data = $this->userReportData($request);
        $name = $data['user'] ? $data['user']->name : 'all-users';
        $pdf = Pdf::loadView('reports.pdf.user', $data)->setPaper('a4', 'portrait');
        return $pdf->download("user-report-{$name}-{$data['periodLabel']}.pdf");
    }

    public function overall(Request $request)
    {
        $filters = $request->only(['start_date', 'end_date', 'month', 'year', 'organization_type', 'fund_type', 'person_id', 'group_id']);
        $report = $this->transactionService->getOverallReport($filters);
        $summary = $this->transactionService->getOverallSummary($filters);
        $persons = Person::active()->orderBy('full_name')->get();
        $groups = Group::active()->orderBy('name')->get();
        return view('reports.overall', compact('report', 'summary', 'filters', 'persons', 'groups'));
    }

    public function overallPdf(Request $request)
    {
        $filters = $request->only(['start_date', 'end_date', 'month', 'year', 'organization_type', 'fund_type', 'person_id', 'group_id']);
        $report = $this->transactionService->getOverallReport($filters, paginate: false);
        $summary = $this->transactionService->getOverallSummary($filters);
        $pdf = Pdf::loadView('reports.pdf.overall', compact('report', 'summary', 'filters'))->setPaper('a4', 'landscape');
        return $pdf->download('overall-report.pdf');
    }
}
