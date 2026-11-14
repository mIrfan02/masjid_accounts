<?php
namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\GroupMembership;
use App\Models\Person;
use App\Http\Requests\GroupRequest;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function index(Request $request)
    {
        $groups = Group::withCount(['memberships as active_members_count' => fn($q) => $q->where('is_active', true)])
            ->when($request->filled('search'), fn($q) => $q->where('name', 'like', '%' . $request->search . '%'))
            ->orderBy('name')
            ->paginate(20)->withQueryString();
        return view('groups.index', compact('groups'));
    }

    public function create()
    {
        return view('groups.create');
    }

    public function store(GroupRequest $request)
    {
        $group = Group::create($request->validated());
        AuditLog::record('created', $group, [], $group->toArray());
        return redirect()->route('groups.index')->with('success', 'Group created successfully.');
    }

    public function show(Group $group, Request $request)
    {
        $memberships = GroupMembership::with('person')
            ->where('group_id', $group->id)
            ->when($request->filled('status'), fn($q) => $q->where('is_active', $request->status === 'active'))
            ->orderBy('joined_date', 'desc')
            ->paginate(20)->withQueryString();

        $transactions = $group->fundTransactions()->active()->with('person')
            ->latest('transaction_date')->paginate(20, ['*'], 'tx_page')->withQueryString();

        $totalFunding = $group->fundTransactions()->active()->sum('amount');
        $masjidFunding = $group->fundTransactions()->active()->masjid()->sum('amount');
        $madrassaFunding = $group->fundTransactions()->active()->madrassa()->sum('amount');

        return view('groups.show', compact('group', 'memberships', 'transactions', 'totalFunding', 'masjidFunding', 'madrassaFunding'));
    }

    public function edit(Group $group)
    {
        return view('groups.edit', compact('group'));
    }

    public function update(GroupRequest $request, Group $group)
    {
        $oldValues = $group->toArray();
        $group->update($request->validated());
        AuditLog::record('updated', $group, $oldValues, $group->fresh()->toArray());
        return redirect()->route('groups.index')->with('success', 'Group updated successfully.');
    }

    public function destroy(Group $group)
    {
        AuditLog::record('deleted', $group, $group->toArray(), []);
        $group->delete();
        return redirect()->route('groups.index')->with('success', 'Group deleted.');
    }

    public function addMember(Request $request, Group $group)
    {
        $request->validate([
            'person_id' => 'required|exists:persons,id',
            'joined_date' => 'required|date',
        ]);

        $existing = GroupMembership::where('group_id', $group->id)->where('person_id', $request->person_id)->first();
        if ($existing) {
            $existing->update(['is_active' => true, 'joined_date' => $request->joined_date, 'left_date' => null]);
        } else {
            GroupMembership::create([
                'group_id' => $group->id,
                'person_id' => $request->person_id,
                'joined_date' => $request->joined_date,
                'is_active' => true,
            ]);
        }
        return back()->with('success', 'Member added to group.');
    }

    public function removeMember(Group $group, Person $person)
    {
        GroupMembership::where('group_id', $group->id)->where('person_id', $person->id)
            ->update(['is_active' => false, 'left_date' => now()->toDateString()]);
        return back()->with('success', 'Member removed from group.');
    }
}
