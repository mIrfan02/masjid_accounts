<?php
namespace App\Http\Controllers;

use App\Models\Mehfil;
use App\Models\MehfilDonation;
use App\Models\MehfilExpense;
use App\Models\Person;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class MehfilController extends Controller
{
    // List all events
    public function index(Request $request)
    {
        $mehfils = Mehfil::withSum('donations as total_donations', 'amount')
            ->withSum('expenses as total_expenses', 'amount')
            ->when($request->filled('search'), fn($q) => $q->where('title','like','%'.$request->search.'%'))
            ->orderByDesc('event_date')
            ->paginate(20)->withQueryString();

        return view('mehfils.index', compact('mehfils'));
    }

    public function create()
    {
        return view('mehfils.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'             => 'required|string|max:255',
            'organization_type' => 'required|in:masjid,madrassa,both',
            'event_date'        => 'required|date',
            'location'          => 'nullable|string|max:255',
            'description'       => 'nullable|string',
        ]);
        $data['created_by'] = auth()->id();
        $data['is_active']  = true;
        $mehfil = Mehfil::create($data);
        return redirect()->route('mehfils.show', $mehfil)->with('success', 'Mehfil event created.');
    }

    public function show(Mehfil $mehfil)
    {
        $mehfil->load('createdBy');
        // Two tables on one page, so each has its own page parameter
        $donations = $mehfil->donations()->with(['person', 'mehfil'])->latest('donation_date')->paginate(15, ['*'], 'donations_page')->withQueryString();
        $expenses  = $mehfil->expenses()->latest('expense_date')->paginate(15, ['*'], 'expenses_page')->withQueryString();
        $persons = Person::active()->orderBy('full_name')->get();
        $expenseCategories = Mehfil::EXPENSE_CATEGORIES;
        return view('mehfils.show', compact('mehfil','donations','expenses','persons','expenseCategories'));
    }

    public function edit(Mehfil $mehfil)
    {
        return view('mehfils.edit', compact('mehfil'));
    }

    public function update(Request $request, Mehfil $mehfil)
    {
        $data = $request->validate([
            'title'             => 'required|string|max:255',
            'organization_type' => 'required|in:masjid,madrassa,both',
            'event_date'        => 'required|date',
            'location'          => 'nullable|string|max:255',
            'description'       => 'nullable|string',
            'is_active'         => 'boolean',
        ]);
        $mehfil->update($data);
        return redirect()->route('mehfils.show', $mehfil)->with('success', 'Event updated.');
    }

    // Add donation to event
    public function addDonation(Request $request, Mehfil $mehfil)
    {
        $data = $request->validate([
            'person_id'      => 'nullable|exists:persons,id',
            'donor_name'     => 'nullable|string|max:255',
            'amount'         => 'required|numeric|min:1',
            'donation_date'  => 'nullable|date',
            'payment_method' => 'nullable|in:' . implode(',', array_keys(payment_methods())),
            'notes'          => 'nullable|string|max:500',
        ]);
        $data['mehfil_id']     = $mehfil->id;
        $data['donation_date'] = $data['donation_date'] ?? now()->toDateString();
        $data['created_by']    = auth()->id();
        MehfilDonation::create($data);
        return back()->with('success', 'Donation recorded.');
    }

    // Add expense to event
    public function addExpense(Request $request, Mehfil $mehfil)
    {
        $data = $request->validate([
            'category'       => 'required|string',
            'amount'         => 'required|numeric|min:1',
            'expense_date'   => 'nullable|date',
            'paid_to'        => 'nullable|string|max:255',
            'payment_method' => 'nullable|in:' . implode(',', array_keys(payment_methods())),
            'notes'          => 'nullable|string|max:500',
        ]);
        $data['mehfil_id']    = $mehfil->id;
        $data['expense_date'] = $data['expense_date'] ?? now()->toDateString();
        $data['created_by']   = auth()->id();
        MehfilExpense::create($data);
        return back()->with('success', 'Expense recorded.');
    }

    public function deleteDonation(MehfilDonation $donation)
    {
        $mehfil = $donation->mehfil_id;
        $donation->delete();
        return back()->with('success', 'Donation removed.');
    }

    public function deleteExpense(MehfilExpense $expense)
    {
        $expense->delete();
        return back()->with('success', 'Expense removed.');
    }

    // PDF report
    public function pdf(Mehfil $mehfil)
    {
        $mehfil->load(['donations.person','expenses']);
        $pdf = Pdf::loadView('mehfils.pdf', compact('mehfil'))->setPaper('a4','portrait');
        return $pdf->download('mehfil-'.$mehfil->id.'.pdf');
    }
}
