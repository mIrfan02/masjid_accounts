<?php
namespace App\Models;

use App\Models\Concerns\CurrentYearOnlyForRestrictedUsers;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FundTransaction extends Model
{
    use HasFactory, SoftDeletes, CurrentYearOnlyForRestrictedUsers;

    protected $table = 'fund_transactions';

    protected $fillable = [
        'organization_type', 'fund_type', 'donation_type',
        'person_id', 'manual_donor_name', 'manual_donor_phone', 'group_id', 'student_id', 'box_location_id',
        'is_secret', 'secret_nickname',
        'amount', 'payment_method', 'transaction_date', 'month', 'year',
        'notes', 'created_by', 'updated_by', 'is_voided'
    ];

    protected $casts = [
        'transaction_date' => 'date',
        'amount' => 'decimal:2',
        'is_voided' => 'boolean',
        'is_secret' => 'boolean',
        'month' => 'integer',
        'year' => 'integer',
    ];

    // Fund type constants
    const FUND_TYPES_MASJID = ['friday', 'welfare', 'box', 'other'];
    const FUND_TYPES_MADRASSA = ['monthly_fee', 'welfare', 'box', 'other', 'ramadan_zakat'];
    const DONATION_TYPES = ['zakat', 'sadaqah', 'fitrana', 'ramadan_donation', 'other'];

    public function person()
    {
        return $this->belongsTo(Person::class);
    }

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function boxLocation()
    {
        return $this->belongsTo(BoxLocation::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function scopeActive($query)
    {
        return $query->where('is_voided', false);
    }

    public function scopeMasjid($query)
    {
        return $query->where('organization_type', 'masjid');
    }

    public function scopeMadrassa($query)
    {
        return $query->where('organization_type', 'madrassa');
    }

    public function scopeForMonth($query, int $month, int $year)
    {
        return $query->where('month', $month)->where('year', $year);
    }

    public function scopeForYear($query, int $year)
    {
        return $query->where('year', $year);
    }

    public function scopeOfType($query, string $fundType)
    {
        return $query->where('fund_type', $fundType);
    }

    public function getFundTypeLabelAttribute(): string
    {
        $labels = [
            'friday' => 'Friday Fund',
            'welfare' => 'Welfare Fund',
            'box' => 'Box Fund',
            'other' => 'Other Fund',
            'monthly_fee' => 'Monthly Fee',
            'ramadan_zakat' => 'Ramadan/Zakat Fund',
        ];
        return $labels[$this->fund_type] ?? ucfirst($this->fund_type);
    }

    /**
     * Name to show anywhere the donor appears. Secret funders are shown only by their nickname.
     */
    public function getDonorNameAttribute(): string
    {
        if ($this->is_secret) {
            return $this->secret_nickname ?: 'Secret Funder';
        }
        return optional($this->person)->full_name
            ?? ($this->manual_donor_name ?: null)
            ?? optional($this->boxLocation)->box_name
            ?? optional($this->student)->student_name
            ?? '—';
    }

    // Urdu receipt to the donor (registered person or typed-in donor with a phone).
    // A combined donor's Masjid + Madrassa donations go out together in one receipt.
    public function getWhatsappUrlAttribute(): ?string
    {
        $partner = $this->combinedPartner();
        return $partner
            ? \App\Support\WhatsAppMessage::combinedReceipt($this->organization_type === 'masjid' ? [$this, $partner] : [$partner, $this])
            : \App\Support\WhatsAppMessage::donationReceipt($this);
    }

    /**
     * The other-organization donation recorded together with this one ("same person is also donating to ..."):
     * same donor, same date and period, saved within two minutes.
     */
    public function combinedPartner(): ?self
    {
        if (!$this->person_id && !$this->manual_donor_name && !$this->manual_donor_phone) return null;
        if (!$this->created_at) return null;

        return static::active()
            ->with('person')
            ->where('id', '!=', $this->id)
            ->where('organization_type', $this->organization_type === 'masjid' ? 'madrassa' : 'masjid')
            ->when($this->person_id,
                fn ($q) => $q->where('person_id', $this->person_id),
                fn ($q) => $q->whereNull('person_id')->where('manual_donor_name', $this->manual_donor_name)->where('manual_donor_phone', $this->manual_donor_phone))
            ->whereDate('transaction_date', $this->transaction_date)
            ->where('month', $this->month)->where('year', $this->year)
            ->whereBetween('created_at', [$this->created_at->copy()->subMinutes(2), $this->created_at->copy()->addMinutes(2)])
            ->first();
    }

    /**
     * Free-text search over donor / box / student / notes. Real names only match non-secret rows;
     * secret rows match on their nickname only, so a search can never reveal who a secret donor is.
     */
    public function scopeSearch($query, ?string $term)
    {
        $term = trim((string) $term);
        if ($term === '') return $query;
        $like = "%{$term}%";

        return $query->where(function ($q) use ($like) {
            $q->where('notes', 'like', $like)
              ->orWhere(fn ($s) => $s->where('is_secret', true)->where('secret_nickname', 'like', $like))
              ->orWhere(fn ($s) => $s->where('is_secret', false)->where(function ($n) use ($like) {
                  $n->where('manual_donor_name', 'like', $like)
                    ->orWhere('manual_donor_phone', 'like', $like)
                    ->orWhereHas('person', fn ($p) => $p->where('full_name', 'like', $like)->orWhere('phone_number', 'like', $like));
              }))
              ->orWhereHas('boxLocation', fn ($b) => $b->where('box_name', 'like', $like)->orWhere('location_name', 'like', $like))
              ->orWhereHas('student', fn ($st) => $st->where('student_name', 'like', $like));
        });
    }

    public function scopeNotSecret($query)
    {
        return $query->where('is_secret', false);
    }

    public function getMonthNameAttribute(): string
    {
        if (!$this->month) return '';
        return date('F', mktime(0, 0, 0, $this->month, 1));
    }
}
