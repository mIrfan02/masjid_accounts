<?php
namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\AuditLog;
use App\Http\Requests\StaffRequest;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $query = Staff::withSum(['expenses as total_paid' => fn($q) => $q->active()], 'amount');

        if ($request->filled('org'))    $query->where('organization_type', $request->org);
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('name', 'like', "%$s%")
                ->orWhere('phone_number', 'like', "%$s%")
                ->orWhere('designation', 'like', "%$s%"));
        }
        if ($request->get('status') === 'inactive') $query->where('is_active', false);
        elseif ($request->get('status') !== 'all')  $query->active();

        $staff = $query->orderBy('name')->paginate(25)->withQueryString();
        return view('staff.index', compact('staff'));
    }

    public function create(Request $request)
    {
        $staff = new Staff(['organization_type' => $request->get('org', 'madrassa'), 'is_active' => true]);
        return view('staff.create', compact('staff'));
    }

    public function store(StaffRequest $request)
    {
        $staff = Staff::create($request->validated() + ['is_active' => $request->boolean('is_active', true)]);
        AuditLog::record('created', $staff, [], $staff->toArray());
        return redirect()->route('staff.index')->with('success', 'Staff member added.');
    }

    public function show(Staff $staff)
    {
        $expenses = $staff->expenses()->active()->orderByDesc('expense_date')->paginate(25);
        $totalPaid = $staff->expenses()->active()->sum('amount');
        return view('staff.show', compact('staff', 'expenses', 'totalPaid'));
    }

    public function edit(Staff $staff)
    {
        return view('staff.edit', compact('staff'));
    }

    public function update(StaffRequest $request, Staff $staff)
    {
        $old = $staff->toArray();
        $staff->update($request->validated() + ['is_active' => $request->boolean('is_active')]);
        AuditLog::record('updated', $staff, $old, $staff->fresh()->toArray());
        return redirect()->route('staff.index')->with('success', 'Staff member updated.');
    }

    public function destroy(Staff $staff)
    {
        // Soft delete keeps past salary expenses linked
        AuditLog::record('deleted', $staff, $staff->toArray(), []);
        $staff->delete();
        return redirect()->route('staff.index')->with('success', 'Staff member removed.');
    }
}
