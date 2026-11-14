<?php
namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseAttachment;
use App\Models\Staff;
use App\Models\FundTransaction;
use App\Http\Requests\ExpenseRequest;
use App\Services\ExpenseService;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ExpenseController extends Controller
{
    public function __construct(private ExpenseService $service) {}

    // ── Listing ───────────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $orgType = $request->get('org', 'masjid');

        $query = Expense::where('organization_type', $orgType)
            ->with(['person', 'staff', 'createdBy', 'attachments']);

        if ($request->filled('category'))   $query->where('category', $request->category);
        if ($request->filled('month'))      $query->where('month', $request->month);
        if ($request->filled('year'))       $query->where('year', $request->year);
        if (!$request->filled('show_voided')) $query->active();
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('paid_to', 'like', "%$s%")
                ->orWhere('notes', 'like', "%$s%")
                ->orWhere('custom_description', 'like', "%$s%")
                ->orWhereHas('staff', fn($st) => $st->where('name', 'like', "%$s%")));
        }

        $expenses = $query->orderByDesc('expense_date')->paginate(25)->withQueryString();

        // Summary per category for selected filters
        $summaryQ = Expense::where('organization_type', $orgType)->active();
        if ($request->filled('month')) $summaryQ->where('month', $request->month);
        if ($request->filled('year'))  $summaryQ->where('year', $request->year);

        $categories  = Expense::CATEGORIES[$orgType] ?? [];
        $summary     = [];
        foreach (array_keys($categories) as $cat) {
            $summary[$cat] = (clone $summaryQ)->where('category', $cat)->sum('amount');
        }

        return view('expenses.index', compact('expenses', 'orgType', 'categories', 'summary'));
    }

    // ── Create ────────────────────────────────────────────────────────────────
    public function create(Request $request)
    {
        $orgType  = $request->get('org', 'masjid');
        $staffList = Staff::active()->forOrg($orgType)->orderBy('name')->get();
        $categories    = Expense::CATEGORIES;
        $subcategories = Expense::subcategoriesFor($orgType);
        $paymentMethods = payment_methods();
        return view('expenses.create', compact('orgType', 'staffList', 'categories', 'subcategories', 'paymentMethods'));
    }

    public function store(ExpenseRequest $request)
    {
        $data  = $request->except('attachments');
        $files = $request->file('attachments') ?? [];
        $expense = $this->service->create($data, $files);

        return redirect()->route('expenses.index', ['org' => $expense->organization_type])
            ->with('success', 'Expense recorded successfully.');
    }

    // ── Show ──────────────────────────────────────────────────────────────────
    public function show(Expense $expense)
    {
        $expense->load(['person', 'staff', 'createdBy', 'updatedBy', 'attachments']);
        return view('expenses.show', compact('expense'));
    }

    // ── Edit ──────────────────────────────────────────────────────────────────
    public function edit(Expense $expense)
    {
        // Keep the currently linked staff member selectable even if since deactivated
        $staffList = Staff::forOrg($expense->organization_type)
            ->where(fn($q) => $q->where('is_active', true)->orWhere('id', $expense->staff_id))
            ->orderBy('name')->get();
        $categories    = Expense::CATEGORIES;
        $subcategories = Expense::subcategoriesFor($expense->organization_type);
        $paymentMethods = payment_methods();
        return view('expenses.edit', compact('expense', 'staffList', 'categories', 'subcategories', 'paymentMethods'));
    }

    public function update(ExpenseRequest $request, Expense $expense)
    {
        $data  = $request->except('attachments');
        $files = $request->file('attachments') ?? [];
        $this->service->update($expense, $data, $files);

        return redirect()->route('expenses.index', ['org' => $expense->organization_type])
            ->with('success', 'Expense updated successfully.');
    }

    // ── Void ─────────────────────────────────────────────────────────────────
    public function void(Expense $expense)
    {
        $this->service->void($expense);
        return back()->with('success', 'Expense voided.');
    }

    // ── Delete attachment ─────────────────────────────────────────────────────
    public function deleteAttachment(ExpenseAttachment $attachment)
    {
        $expenseId = $attachment->expense_id;
        $orgType   = $attachment->expense->organization_type;
        $this->service->deleteAttachment($attachment);
        return back()->with('success', 'Attachment removed.');
    }

    // ── Reports ───────────────────────────────────────────────────────────────
    public function monthlyReport(Request $request)
    {
        $orgType   = $request->get('org', 'masjid');
        $month     = (int) $request->get('month', now()->month);
        $year      = (int) $request->get('year', now()->year);
        $report    = $this->service->getMonthlyReport($orgType, $month, $year);
        $report['transactions'] = paginate_collection($report['transactions']);
        $monthName = Carbon::createFromDate($year, $month, 1)->format('F Y');
        $categories = Expense::CATEGORIES[$orgType] ?? [];

        // Net balance: funding - expenses for same period
        $funding = FundTransaction::where('organization_type', $orgType)
            ->active()->forMonth($month, $year)->sum('amount');
        $balance = $funding - $report['total'];

        return view('expenses.reports.monthly',
            compact('report', 'orgType', 'month', 'year', 'monthName', 'categories', 'funding', 'balance'));
    }

    public function monthlyReportPdf(Request $request)
    {
        $orgType   = $request->get('org', 'masjid');
        $month     = (int) $request->get('month', now()->month);
        $year      = (int) $request->get('year', now()->year);
        $report    = $this->service->getMonthlyReport($orgType, $month, $year);
        $monthName = Carbon::createFromDate($year, $month, 1)->format('F Y');
        $categories = Expense::CATEGORIES[$orgType] ?? [];
        $funding   = FundTransaction::where('organization_type', $orgType)->active()->forMonth($month, $year)->sum('amount');
        $balance   = $funding - $report['total'];

        $pdf = Pdf::loadView('expenses.reports.pdf.monthly',
            compact('report', 'orgType', 'month', 'year', 'monthName', 'categories', 'funding', 'balance'))
            ->setPaper('a4', 'portrait');
        return $pdf->download("expenses-{$orgType}-{$monthName}.pdf");
    }

    public function yearlyReport(Request $request)
    {
        $orgType = $request->get('org', 'masjid');
        $year    = (int) $request->get('year', now()->year);
        $report  = $this->service->getYearlyReport($orgType, $year);
        $categories = Expense::CATEGORIES[$orgType] ?? [];

        $funding = FundTransaction::where('organization_type', $orgType)->active()->forYear($year)->sum('amount');
        $balance = $funding - $report['total'];

        return view('expenses.reports.yearly',
            compact('report', 'orgType', 'year', 'categories', 'funding', 'balance'));
    }

    public function yearlyReportPdf(Request $request)
    {
        $orgType = $request->get('org', 'masjid');
        $year    = (int) $request->get('year', now()->year);
        $report  = $this->service->getYearlyReport($orgType, $year);
        $categories = Expense::CATEGORIES[$orgType] ?? [];
        $funding = FundTransaction::where('organization_type', $orgType)->active()->forYear($year)->sum('amount');
        $balance = $funding - $report['total'];

        $pdf = Pdf::loadView('expenses.reports.pdf.yearly',
            compact('report', 'orgType', 'year', 'categories', 'funding', 'balance'))
            ->setPaper('a4', 'portrait');
        return $pdf->download("expenses-{$orgType}-{$year}.pdf");
    }
}
