<?php
namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\StudentFeeRecord;
use App\Http\Requests\StudentFeeRequest;
use App\Services\StudentFeeService;
use Illuminate\Http\Request;

class StudentFeeController extends Controller
{
    public function __construct(private StudentFeeService $service) {}

    public function index(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);

        $records = StudentFeeRecord::with('student')
            ->where('month', $month)->where('year', $year)
            ->when($request->filled('status'), fn($q) => $q->where('payment_status', $request->status))
            ->orderBy('created_at')
            ->paginate(25)->withQueryString();

        $summary = $this->service->getMonthlyReport($month, $year);

        // Active students with no fee record at all for this month — fully pending
        $unrecordedStudents = in_array($request->status, [null, '', 'unpaid'], true)
            ? Student::active()
                ->whereDoesntHave('feeRecords', fn($q) => $q->where('month', $month)->where('year', $year))
                ->orderBy('student_name')->paginate(25, ['*'], 'pending_page')->withQueryString()
            : null;

        return view('student-fees.index', compact('records', 'summary', 'month', 'year', 'unrecordedStudents'));
    }

    public function create(Request $request)
    {
        $students = Student::active()->orderBy('student_name')->get();
        $selectedStudent = $request->filled('student_id') ? Student::find($request->student_id) : null;
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);
        return view('student-fees.create', compact('students', 'selectedStudent', 'month', 'year'));
    }

    public function store(StudentFeeRequest $request)
    {
        $data = $request->validated();
        $data['discount'] = $data['discount'] ?? 0;
        $data['payment_status'] = $this->service->determineStatus($data['amount_due'], $data['amount_paid'], $data['discount']);
        $this->service->recordFee($data);
        return redirect()->route('student-fees.index', ['month' => $request->month, 'year' => $request->year])
            ->with('success', 'Fee recorded successfully.');
    }

    public function edit(StudentFeeRecord $studentFee)
    {
        $students = Student::active()->orderBy('student_name')->get();
        return view('student-fees.edit', compact('studentFee', 'students'));
    }

    public function update(StudentFeeRequest $request, StudentFeeRecord $studentFee)
    {
        $data = $request->validated();
        $data['discount'] = $data['discount'] ?? 0;
        $data['payment_status'] = $this->service->determineStatus($data['amount_due'], $data['amount_paid'], $data['discount']);
        $this->service->recordFee($data);
        return redirect()->route('student-fees.index', ['month' => $studentFee->month, 'year' => $studentFee->year])
            ->with('success', 'Fee updated successfully.');
    }

    public function bulkCreate(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);
        $students = Student::active()->orderBy('student_name')->get();

        // Pre-load existing records
        $existingRecords = StudentFeeRecord::where('month', $month)->where('year', $year)
            ->get()->keyBy('student_id');

        return view('student-fees.bulk-create', compact('students', 'month', 'year', 'existingRecords'));
    }

    public function bulkStore(Request $request)
    {
        $month = $request->month;
        $year = $request->year;
        $fees = $request->fees ?? [];

        foreach ($fees as $studentId => $feeData) {
            if (empty($feeData['amount_paid']) && empty($feeData['amount_due'])) continue;
            $this->service->recordFee([
                'student_id' => $studentId,
                'month' => $month,
                'year' => $year,
                'amount_due' => $feeData['amount_due'] ?: 0,
                'discount' => min((float) ($feeData['discount'] ?? 0), (float) ($feeData['amount_due'] ?: 0)),
                'amount_paid' => $feeData['amount_paid'] ?: 0,
                'payment_date' => $feeData['payment_date'] ?? null,
                'payment_status' => $this->service->determineStatus((float) $feeData['amount_due'], (float) ($feeData['amount_paid'] ?? 0), (float) ($feeData['discount'] ?? 0)),
                'notes' => $feeData['notes'] ?? null,
            ]);
        }

        return redirect()->route('student-fees.index', compact('month', 'year'))->with('success', 'Fees recorded for all students.');
    }

    // ── Full fee record of one student (yearly or complete) ─────────────────────

    public function history(Request $request, Student $student)
    {
        return view('student-fees.history', $this->historyData($request, $student));
    }

    public function historyPdf(Request $request, Student $student)
    {
        $data = $this->historyData($request, $student);
        $file = 'fee-record-' . \Illuminate\Support\Str::slug($student->student_name) . ($data['year'] ? "-{$data['year']}" : '') . '.pdf';
        return \Barryvdh\DomPDF\Facade\Pdf::loadView('student-fees.history-pdf', $data)->setPaper('a4')->download($file);
    }

    /**
     * Every month from admission (or the first fee record) until now, with its fee record or "not recorded".
     * ?year=YYYY limits it to one year; empty = complete record.
     */
    private function historyData(Request $request, Student $student): array
    {
        $year    = $request->filled('year') ? (int) $request->year : null;
        $records = $student->feeRecords()->get()->keyBy(fn ($r) => $r->year . '-' . $r->month);

        $first = $student->admission_date
            ?? ($records->isNotEmpty() ? \Carbon\Carbon::create($records->min('year'), 1, 1) : now()->startOfYear());
        $firstRecord = $records->sortBy(fn ($r) => $r->year * 100 + $r->month)->first();
        if ($firstRecord && \Carbon\Carbon::create($firstRecord->year, $firstRecord->month, 1)->lt($first)) {
            $first = \Carbon\Carbon::create($firstRecord->year, $firstRecord->month, 1);
        }
        $start = $first->copy()->startOfMonth();
        $end   = now()->startOfMonth();
        if ($year) {
            $start = $start->max(\Carbon\Carbon::create($year, 1, 1));
            $end   = $end->min(\Carbon\Carbon::create($year, 12, 1));
        }

        $years = [];
        for ($d = $start->copy(); $d->lte($end); $d->addMonth()) {
            $rec = $records->get($d->year . '-' . $d->month);
            $years[$d->year][] = ['month' => $d->month, 'year' => $d->year, 'record' => $rec];
        }
        krsort($years);

        $rows = collect($years)->flatten(1);
        $sum  = fn ($f) => $rows->sum(fn ($r) => $r['record'] ? $f($r['record']) : 0);
        $totals = [
            'due'         => $sum(fn ($r) => (float) $r->amount_due),
            'discount'    => $sum(fn ($r) => (float) $r->discount),
            'paid'        => $sum(fn ($r) => (float) $r->amount_paid),
            'remaining'   => $sum(fn ($r) => $r->remaining_amount),
            'not_recorded'=> $rows->whereNull('record')->count(),
            'months'      => $rows->count(),
        ];
        $availableYears = range(now()->year, $first->year);

        return compact('student', 'years', 'totals', 'year', 'availableYears');
    }
}
