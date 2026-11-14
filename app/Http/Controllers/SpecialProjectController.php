<?php
namespace App\Http\Controllers;

use App\Models\SpecialProject;
use App\Models\ProjectFunding;
use App\Models\ProjectExpense;
use App\Models\Person;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class SpecialProjectController extends Controller
{
    public function index(Request $request)
    {
        $projects = SpecialProject::withSum('fundings as total_funded','amount')
            ->withSum('expenses as total_spent','amount')
            ->when($request->filled('search'), fn($q) => $q->where('title','like','%'.$request->search.'%'))
            ->when($request->filled('status'), fn($q) => $q->where('status',$request->status))
            ->when($request->filled('org'), fn($q) => $q->where('organization_type',$request->org))
            ->orderByDesc('created_at')
            ->paginate(20)->withQueryString();
        return view('special-projects.index', compact('projects'));
    }

    public function create()
    {
        return view('special-projects.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'             => 'required|string|max:255',
            'organization_type' => 'required|in:masjid,madrassa,both',
            'description'       => 'nullable|string',
            'target_amount'     => 'nullable|numeric|min:0',
            'start_date'        => 'nullable|date',
            'end_date'          => 'nullable|date|after_or_equal:start_date',
            'status'            => 'required|in:active,completed,paused',
        ]);
        $data['created_by'] = auth()->id();
        $project = SpecialProject::create($data);
        return redirect()->route('special-projects.show', $project)->with('success', 'Project created.');
    }

    public function show(SpecialProject $specialProject, Request $request)
    {
        $specialProject->load('createdBy');
        $fundings = $specialProject->fundings()->with(['person', 'project'])->latest('funding_date')->paginate(15, ['*'], 'fundings_page')->withQueryString();
        $expenses = $specialProject->expenses()->latest('expense_date')->paginate(15, ['*'], 'expenses_page')->withQueryString();
        $persons = Person::active()->orderBy('full_name')->get();
        return view('special-projects.show', compact('specialProject','fundings','expenses','persons'));
    }

    public function edit(SpecialProject $specialProject)
    {
        return view('special-projects.edit', compact('specialProject'));
    }

    public function update(Request $request, SpecialProject $specialProject)
    {
        $data = $request->validate([
            'title'             => 'required|string|max:255',
            'organization_type' => 'required|in:masjid,madrassa,both',
            'description'       => 'nullable|string',
            'target_amount'     => 'nullable|numeric|min:0',
            'start_date'        => 'nullable|date',
            'end_date'          => 'nullable|date',
            'status'            => 'required|in:active,completed,paused',
        ]);
        $specialProject->update($data);
        return redirect()->route('special-projects.show', $specialProject)->with('success', 'Project updated.');
    }

    public function addFunding(Request $request, SpecialProject $specialProject)
    {
        $data = $request->validate([
            'person_id'      => 'nullable|exists:persons,id',
            'donor_name'     => 'nullable|string|max:255',
            'amount'         => 'required|numeric|min:1',
            'funding_date'   => 'nullable|date',
            'payment_method' => 'nullable|in:' . implode(',', array_keys(payment_methods())),
            'notes'          => 'nullable|string|max:1000',
        ]);
        $data['project_id']   = $specialProject->id;
        $data['funding_date'] = $data['funding_date'] ?? now()->toDateString();
        $data['created_by']   = auth()->id();
        ProjectFunding::create($data);
        return back()->with('success', 'Funding recorded.');
    }

    public function addExpense(Request $request, SpecialProject $specialProject)
    {
        $data = $request->validate([
            'category'       => 'required|string|max:100',
            'amount'         => 'required|numeric|min:1',
            'expense_date'   => 'nullable|date',
            'paid_to'        => 'nullable|string|max:255',
            'payment_method' => 'nullable|in:' . implode(',', array_keys(payment_methods())),
            'notes'          => 'required|string|max:1000', // required per spec
        ]);
        $data['project_id']   = $specialProject->id;
        $data['expense_date'] = $data['expense_date'] ?? now()->toDateString();
        $data['created_by']   = auth()->id();
        ProjectExpense::create($data);
        return back()->with('success', 'Expense recorded.');
    }

    public function deleteFunding(ProjectFunding $funding)
    {
        $funding->delete();
        return back()->with('success', 'Funding entry removed.');
    }

    public function deleteExpense(ProjectExpense $expense)
    {
        $expense->delete();
        return back()->with('success', 'Expense entry removed.');
    }

    public function pdf(SpecialProject $specialProject)
    {
        $specialProject->load(['fundings.person','expenses']);
        $pdf = Pdf::loadView('special-projects.pdf', compact('specialProject'))->setPaper('a4','portrait');
        return $pdf->download('project-'.$specialProject->id.'.pdf');
    }
}
