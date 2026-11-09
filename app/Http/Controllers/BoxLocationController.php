<?php
namespace App\Http\Controllers;

use App\Models\BoxLocation;
use App\Http\Requests\BoxLocationRequest;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class BoxLocationController extends Controller
{
    public function index(Request $request)
    {
        $boxes = BoxLocation::when($request->filled('search'), fn($q) => $q->where('box_name', 'like', '%' . $request->search . '%')->orWhere('location_name', 'like', '%' . $request->search . '%'))
            ->when($request->filled('org_type'), fn($q) => $q->where('organization_type', $request->org_type))
            ->orderBy('box_name')
            ->paginate(20)->withQueryString();
        return view('box-locations.index', compact('boxes'));
    }

    public function create()
    {
        return view('box-locations.create');
    }

    public function store(BoxLocationRequest $request)
    {
        $box = BoxLocation::create($request->validated());
        AuditLog::record('created', $box, [], $box->toArray());
        return redirect()->route('box-locations.index')->with('success', 'Box location added.');
    }

    public function show(BoxLocation $boxLocation, Request $request)
    {
        $transactions = $boxLocation->fundTransactions()
            ->active()
            ->when($request->filled('year'), fn($q) => $q->where('year', $request->year))
            ->when($request->filled('month'), fn($q) => $q->where('month', $request->month))
            ->orderByDesc('transaction_date')
            ->paginate(20)->withQueryString();

        $masjidTotal = $boxLocation->masjidTransactions()->active()->sum('amount');
        $madrassaTotal = $boxLocation->madrassaTransactions()->active()->sum('amount');

        return view('box-locations.show', compact('boxLocation', 'transactions', 'masjidTotal', 'madrassaTotal'));
    }

    public function edit(BoxLocation $boxLocation)
    {
        return view('box-locations.edit', compact('boxLocation'));
    }

    public function update(BoxLocationRequest $request, BoxLocation $boxLocation)
    {
        $oldValues = $boxLocation->toArray();
        $boxLocation->update($request->validated());
        AuditLog::record('updated', $boxLocation, $oldValues, $boxLocation->fresh()->toArray());
        return redirect()->route('box-locations.index')->with('success', 'Box location updated.');
    }

    public function destroy(BoxLocation $boxLocation)
    {
        AuditLog::record('deleted', $boxLocation, $boxLocation->toArray(), []);
        $boxLocation->delete();
        return redirect()->route('box-locations.index')->with('success', 'Box location deleted.');
    }
}
