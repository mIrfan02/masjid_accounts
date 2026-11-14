<?php
namespace App\Http\Controllers;

use App\Models\Person;
use App\Models\Group;
use App\Models\GroupMembership;
use App\Http\Requests\PersonRequest;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PersonController extends Controller
{
    public function index(Request $request)
    {
        $month = (int) $request->get('month', now()->month);
        $year  = (int) $request->get('year', now()->year);
        $inMonth = fn($q) => $q->active()->forMonth($month, $year);

        $query = Person::withCount('groupMemberships')->with('activeGroups')
            ->withSum(['allFundTransactions as month_paid' => $inMonth], 'amount')      // decides paid / pending
            ->withSum(['fundTransactions as month_paid_shown' => $inMonth], 'amount'); // amount safe to display

        if ($request->filled('search')) {
            $query->search($request->search);
        }
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        if ($request->get('month_status') === 'paid')    $query->having('month_paid', '>', 0);
        if ($request->get('month_status') === 'pending') $query->havingRaw('COALESCE(month_paid, 0) = 0');

        $persons = $query->orderBy('full_name')->paginate(20)->withQueryString();
        return view('persons.index', compact('persons', 'month', 'year'));
    }

    public function create()
    {
        $groups = Group::active()->orderBy('name')->get();
        return view('persons.create', compact('groups'));
    }

    public function store(PersonRequest $request)
    {
        DB::transaction(function () use ($request) {
            $person = Person::create($request->only(['full_name', 'phone_number', 'address', 'notes', 'is_active']));

            if ($request->has('group_ids') && is_array($request->group_ids)) {
                foreach ($request->group_ids as $groupId) {
                    GroupMembership::create([
                        'person_id' => $person->id,
                        'group_id' => $groupId,
                        'joined_date' => $request->joined_dates[$groupId] ?? now()->toDateString(),
                        'is_active' => true,
                    ]);
                }
            }

            AuditLog::record('created', $person, [], $person->toArray());
        });

        return redirect()->route('persons.index')->with('success', 'Person added successfully.');
    }

    public function show(Person $person)
    {
        $person->load('activeGroups');
        $transactions = $person->fundTransactions()->active()->with(['boxLocation', 'createdBy'])
            ->orderByDesc('transaction_date')->paginate(25)->withQueryString();
        $masjidTotal = $person->masjidTransactions()->active()->sum('amount');
        $madrassaTotal = $person->madrassaTransactions()->active()->sum('amount');
        $otherDonationsTotal = $person->mehfilDonations()->sum('amount') + $person->projectFundings()->sum('amount');
        $totalContributions = $masjidTotal + $madrassaTotal + $otherDonationsTotal;
        return view('persons.show', compact('person', 'transactions', 'masjidTotal', 'madrassaTotal', 'otherDonationsTotal', 'totalContributions'));
    }

    public function edit(Person $person)
    {
        $groups = Group::active()->orderBy('name')->get();
        $activeMemberships = $person->groupMemberships()->where('is_active', true)->pluck('group_id')->toArray();
        return view('persons.edit', compact('person', 'groups', 'activeMemberships'));
    }

    public function update(PersonRequest $request, Person $person)
    {
        $oldValues = $person->toArray();
        DB::transaction(function () use ($request, $person, $oldValues) {
            $person->update($request->only(['full_name', 'phone_number', 'address', 'notes', 'is_active']));

            // Deactivate all current memberships
            $person->groupMemberships()->where('is_active', true)->update(['is_active' => false, 'left_date' => now()->toDateString()]);

            // Re-add selected groups
            if ($request->has('group_ids') && is_array($request->group_ids)) {
                foreach ($request->group_ids as $groupId) {
                    $existing = GroupMembership::where('person_id', $person->id)->where('group_id', $groupId)->first();
                    if ($existing) {
                        $existing->update(['is_active' => true, 'left_date' => null]);
                    } else {
                        GroupMembership::create([
                            'person_id' => $person->id,
                            'group_id' => $groupId,
                            'joined_date' => $request->joined_dates[$groupId] ?? now()->toDateString(),
                            'is_active' => true,
                        ]);
                    }
                }
            }

            AuditLog::record('updated', $person, $oldValues, $person->fresh()->toArray());
        });

        return redirect()->route('persons.index')->with('success', 'Person updated successfully.');
    }

    public function destroy(Person $person)
    {
        AuditLog::record('deleted', $person, $person->toArray(), []);
        $person->delete();
        return redirect()->route('persons.index')->with('success', 'Person deleted successfully.');
    }

    public function search(Request $request)
    {
        $search = $request->get('q', '');
        $persons = Person::active()
            ->search($search)
            ->select('id', 'full_name', 'phone_number')
            ->orderBy('full_name')
            ->limit(20)
            ->get()
            ->map(fn($p) => ['id' => $p->id, 'text' => $p->full_name . ($p->phone_number ? ' — ' . $p->phone_number : '')]);

        return response()->json(['results' => $persons]);
    }

    public function toggleStatus(Person $person)
    {
        $person->update(['is_active' => !$person->is_active]);
        return back()->with('success', 'Status updated.');
    }
}
