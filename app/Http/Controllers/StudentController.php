<?php
namespace App\Http\Controllers;

use App\Models\Student;
use App\Http\Requests\StudentRequest;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $students = Student::when($request->filled('search'), fn($q) => $q->search($request->search))
            ->when($request->filled('status'), fn($q) => $q->where('is_active', $request->status === 'active'))
            ->orderBy('student_name')
            ->paginate(20)->withQueryString();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(StudentRequest $request)
    {
        $student = Student::create($request->validated());
        AuditLog::record('created', $student, [], $student->toArray());
        return redirect()->route('students.index')->with('success', 'Student added successfully.');
    }

    public function show(Student $student, Request $request)
    {
        $feeRecords = $student->feeRecords()
            ->when($request->filled('year'), fn($q) => $q->where('year', $request->year))
            ->orderByDesc('year')->orderByDesc('month')
            ->paginate(24)->withQueryString();
        $totalPaid = $student->feeRecords()->sum('amount_paid');
        $outstanding = $student->feeRecords()->whereIn('payment_status', ['unpaid', 'partial'])
            ->selectRaw('COALESCE(SUM(amount_due - discount - amount_paid), 0) as outstanding')->value('outstanding') ?? 0;
        return view('students.show', compact('student', 'feeRecords', 'totalPaid', 'outstanding'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(StudentRequest $request, Student $student)
    {
        $oldValues = $student->toArray();
        $student->update($request->validated());
        AuditLog::record('updated', $student, $oldValues, $student->fresh()->toArray());
        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        AuditLog::record('deleted', $student, $student->toArray(), []);
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted.');
    }

    public function search(Request $request)
    {
        $students = Student::active()
            ->search($request->get('q', ''))
            ->select('id', 'student_name', 'guardian_name', 'monthly_fee')
            ->limit(20)->get()
            ->map(fn($s) => ['id' => $s->id, 'text' => $s->student_name . ' (Guardian: ' . $s->guardian_name . ')']);
        return response()->json(['results' => $students]);
    }

    public function toggleStatus(Student $student)
    {
        $student->update(['is_active' => !$student->is_active]);
        return back()->with('success', 'Status updated.');
    }
}
