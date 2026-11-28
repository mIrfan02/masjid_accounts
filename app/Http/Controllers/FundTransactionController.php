<?php
namespace App\Http\Controllers;

use App\Models\FundTransaction;
use App\Models\Person;
use App\Models\Group;
use App\Models\Student;
use App\Models\BoxLocation;
use App\Http\Requests\FundTransactionRequest;
use App\Services\FundTransactionService;
use App\Support\WhatsAppMessage;
use Illuminate\Http\Request;

class FundTransactionController extends Controller
{
    public function __construct(private FundTransactionService $service) {}

    public function index(Request $request)
    {
        $query = FundTransaction::with(['person', 'student', 'boxLocation', 'createdBy']);

        if ($request->filled('organization_type')) $query->where('organization_type', $request->organization_type);
        if ($request->filled('fund_type')) $query->where('fund_type', $request->fund_type);
        if ($request->filled('month')) $query->where('month', $request->month);
        if ($request->filled('year')) $query->where('year', $request->year);
        if ($request->filled('person_id')) $query->where('person_id', $request->person_id)->notSecret();
        if ($request->filled('search')) $query->search($request->search);
        if ($request->filled('show_voided')) { /* show all */ } else { $query->active(); }

        $transactions = $query->orderByDesc('transaction_date')->paginate(25)->withQueryString();
        return view('fund-transactions.index', compact('transactions'));
    }

    private function getFormData(): array
    {
        return [
            'persons' => Person::active()->with('activeGroups')->orderBy('full_name')->get(),
            'groups' => Group::active()->orderBy('name')->get(),
            'students' => Student::active()->orderBy('student_name')->get(),
            'boxLocations' => BoxLocation::active()->orderBy('box_name')->get(),
        ];
    }

    public function createUnified(Request $request)
    {
        $orgType = $request->get('org', 'masjid');
        $data = $this->getFormData();
        return view('fund-transactions.create-unified', $data + ['orgType' => $orgType]);
    }

    public function fundsList(Request $request)
    {
        $orgType = $request->get('org', 'masjid');

        $query = FundTransaction::where('organization_type', $orgType)
            ->active()
            ->with(['person', 'boxLocation', 'student', 'createdBy']);

        if ($request->filled('fund_type')) $query->where('fund_type', $request->fund_type);
        if ($request->filled('month'))     $query->where('month', $request->month);
        if ($request->filled('year'))      $query->where('year', $request->year);
        if ($request->filled('search')) $query->search($request->search);

        $transactions = $query->orderByDesc('transaction_date')->paginate(25)->withQueryString();

        $summaryQuery = FundTransaction::where('organization_type', $orgType)->active();
        if ($request->filled('month')) $summaryQuery->where('month', $request->month);
        if ($request->filled('year'))  $summaryQuery->where('year', $request->year);

        $fundLabels = $orgType === 'masjid'
            ? ['friday' => 'Friday Fund', 'welfare' => 'Welfare Fund', 'box' => 'Box Fund', 'other' => 'Other Fund']
            : ['welfare' => 'Welfare Fund', 'box' => 'Box Fund', 'other' => 'Other Fund', 'ramadan_zakat' => 'Ramadan/Zakat'];

        $summary = [];
        foreach (array_keys($fundLabels) as $type) {
            $summary[$type] = (clone $summaryQuery)->where('fund_type', $type)->sum('amount');
        }

        return view('fund-transactions.funds-list', compact('transactions', 'orgType', 'summary', 'fundLabels'));
    }

    public function createMasjidFriday()
    {
        $data = $this->getFormData();
        return view('fund-transactions.masjid.friday', $data + ['fundType' => 'friday', 'orgType' => 'masjid']);
    }

    public function createMasjidWelfare()
    {
        $data = $this->getFormData();
        return view('fund-transactions.masjid.welfare', $data + ['fundType' => 'welfare', 'orgType' => 'masjid']);
    }

    public function createMasjidBox()
    {
        $data = $this->getFormData();
        return view('fund-transactions.masjid.box', $data + ['fundType' => 'box', 'orgType' => 'masjid']);
    }

    public function createMasjidOther()
    {
        $data = $this->getFormData();
        return view('fund-transactions.masjid.other', $data + ['fundType' => 'other', 'orgType' => 'masjid']);
    }

    public function createMadrassaWelfare()
    {
        $data = $this->getFormData();
        return view('fund-transactions.madrassa.welfare', $data + ['fundType' => 'welfare', 'orgType' => 'madrassa']);
    }

    public function createMadrassaBox()
    {
        $data = $this->getFormData();
        return view('fund-transactions.madrassa.box', $data + ['fundType' => 'box', 'orgType' => 'madrassa']);
    }

    public function createMadrassaOther()
    {
        $data = $this->getFormData();
        return view('fund-transactions.madrassa.other', $data + ['fundType' => 'other', 'orgType' => 'madrassa']);
    }

    public function createMadrassaRamadan()
    {
        $data = $this->getFormData();
        return view('fund-transactions.madrassa.ramadan', $data + ['fundType' => 'ramadan_zakat', 'orgType' => 'madrassa']);
    }

    public function store(FundTransactionRequest $request)
    {
        $data = $request->validated();

        $alsoOther = $request->boolean('also_donate_to_other') && $request->filled('other_org_amount') && $request->other_org_amount > 0;
        $otherOrg  = ($data['organization_type'] === 'masjid') ? 'madrassa' : 'masjid';

        // One donation per person, per organization + fund, per month/year
        if ($dup = $this->findDuplicate($data)) {
            return $this->duplicateResponse($dup);
        }
        if ($alsoOther && $dup = $this->findDuplicate(['organization_type' => $otherOrg, 'fund_type' => $request->other_org_fund_type ?? 'welfare'] + $data)) {
            return $this->duplicateResponse($dup);
        }

        $created = [$this->service->create($data)];

        // If "also_donate_to_other" is checked, create a second transaction for the other org
        if ($alsoOther) {
            $otherOrgData = $data;
            $otherOrgData['organization_type'] = $otherOrg;
            $otherOrgData['fund_type']   = $request->other_org_fund_type ?? 'welfare';
            $otherOrgData['amount']      = $request->other_org_amount;
            $otherOrgData['notes']       = $request->other_org_notes ?? null;
            unset($otherOrgData['box_location_id']);
            $created[] = $this->service->create($otherOrgData);
        }

        // One WhatsApp receipt that covers everything just recorded (both Masjid and Madrassa for a combined donor)
        $created = array_map(fn ($t) => $t->load('person'), $created);
        $receiptUrl = WhatsAppMessage::combinedReceipt($created);

        return redirect()->route('fund-transactions.funds-list', ['org' => $request->organization_type])
            ->with('success', count($created) > 1 ? 'Both donations (Masjid & Madrassa) recorded successfully.' : 'Transaction recorded successfully.')
            ->with('receipt_url', $receiptUrl);
    }

    public function show(FundTransaction $fundTransaction)
    {
        $fundTransaction->load(['person', 'group', 'student', 'boxLocation', 'createdBy', 'updatedBy']);
        return view('fund-transactions.show', ['transaction' => $fundTransaction]);
    }

    public function edit(FundTransaction $fundTransaction)
    {
        $data = $this->getFormData();
        return view('fund-transactions.edit', $data + ['transaction' => $fundTransaction]);
    }

    public function update(FundTransactionRequest $request, FundTransaction $fundTransaction)
    {
        if ($dup = $this->findDuplicate($request->validated(), $fundTransaction->id)) {
            return $this->duplicateResponse($dup);
        }
        $this->service->update($fundTransaction, $request->validated());
        return redirect()->route('fund-transactions.index')->with('success', 'Transaction updated.');
    }

    public function void(Request $request, FundTransaction $fundTransaction)
    {
        $this->service->void($fundTransaction, $request->get('reason', ''));
        return back()->with('success', 'Transaction voided.');
    }

    public function destroy(FundTransaction $fundTransaction)
    {
        $this->service->delete($fundTransaction);
        return redirect()->route('fund-transactions.index')->with('success', 'Transaction deleted.');
    }

    // ── Bulk welfare entry: members × 12 months grid (for back-filling old records) ─────────

    public function bulkCreate(Request $request)
    {
        $orgType = $request->get('org') === 'madrassa' ? 'madrassa' : 'masjid';
        $year    = current_year_only() ? now()->year : (int) $request->get('year', now()->year);
        $showAll = $request->boolean('all');

        $persons = Person::active()
            ->when(!$showAll, fn ($q) => $q->whereHas('activeGroups', fn ($g) => $g->where('name', 'Welfare Group')))
            ->orderBy('full_name')->get();

        // Already recorded: [person_id][month] => transaction
        $existing = FundTransaction::active()
            ->where('organization_type', $orgType)->where('fund_type', 'welfare')->where('year', $year)
            ->whereIn('person_id', $persons->pluck('id'))
            ->get()
            ->groupBy('person_id')
            ->map(fn ($rows) => $rows->keyBy('month'));

        return view('fund-transactions.bulk-create', compact('orgType', 'year', 'persons', 'existing', 'showAll'));
    }

    public function bulkStore(Request $request)
    {
        $data = $request->validate([
            'organization_type' => 'required|in:masjid,madrassa',
            'year'              => current_year_only() ? 'required|integer|in:' . now()->year : 'required|integer|min:2000|max:2100',
            'payment_method'    => 'required|in:' . implode(',', array_keys(payment_methods())),
            'amounts'           => 'nullable|array',
            'amounts.*'         => 'nullable|array',
            'amounts.*.*'       => 'nullable|numeric|min:0',
        ], ['year.in' => 'You can only add records for the current year (' . now()->year . ').']);

        $year  = (int) $data['year'];
        $saved = 0;
        $skipped = [];

        foreach ($data['amounts'] ?? [] as $personId => $months) {
            $person = Person::find($personId);
            if (!$person) continue;

            foreach ($months as $month => $amount) {
                $month = (int) $month;
                if (!$amount || $amount <= 0 || $month < 1 || $month > 12) continue;

                $row = [
                    'organization_type' => $data['organization_type'],
                    'fund_type'         => 'welfare',
                    'person_id'         => $person->id,
                    'is_secret'         => (bool) $person->is_secret,
                    'secret_nickname'   => $person->is_secret ? ($person->secret_nickname ?: 'Secret Donor') : null,
                    'amount'            => $amount,
                    'payment_method'    => $data['payment_method'],
                    'month'             => $month,
                    'year'              => $year,
                    // Date inside that month (today if the month is the current one)
                    'transaction_date'  => min(now()->toDateString(), \Carbon\Carbon::create($year, $month, 1)->endOfMonth()->toDateString()),
                    'notes'             => 'Bulk entry',
                ];

                if ($this->findDuplicate($row)) {
                    $skipped[] = $person->display_name . ' (' . month_name($month, 'M') . ')';
                    continue;
                }
                $this->service->create($row);
                $saved++;
            }
        }

        $message = "{$saved} welfare donation(s) recorded.";
        if ($skipped) {
            $message .= ' Already recorded, skipped: ' . implode(', ', array_slice($skipped, 0, 10)) . (count($skipped) > 10 ? ' …' : '');
        }

        return redirect()->route('fund-transactions.bulk-create', ['org' => $data['organization_type'], 'year' => $year] + ($request->boolean('all') ? ['all' => 1] : []))
            ->with('success', $message);
    }

    /**
     * An active donation already recorded for the same person, organization, fund type, month and year.
     */
    private function findDuplicate(array $data, ?int $ignoreId = null): ?FundTransaction
    {
        if (empty($data['person_id']) || empty($data['month']) || empty($data['year'])) {
            return null;
        }

        return FundTransaction::active()
            ->with('person')
            ->where('person_id', $data['person_id'])
            ->where('organization_type', $data['organization_type'])
            ->where('fund_type', $data['fund_type'])
            ->where('month', $data['month'])
            ->where('year', $data['year'])
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->first();
    }

    private function duplicateResponse(FundTransaction $dup)
    {
        $fund = ucwords(str_replace('_', ' / ', $dup->fund_type));
        $name = $dup->is_secret ? $dup->donor_name : ($dup->person?->display_name ?? $dup->donor_name);

        return back()->withInput()->with('duplicate', [
            'message' => "A {$fund} donation for {$name} for " . month_name($dup->month) . " {$dup->year} ("
                . ucfirst($dup->organization_type) . ', Rs. ' . number_format((float) $dup->amount, 0)
                . ') has already been added. You cannot add another donation for the same month. '
                . 'If you want to add more, please edit and update the existing donation.',
            'edit_url' => route('fund-transactions.edit', $dup),
        ]);
    }
}
