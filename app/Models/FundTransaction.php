<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FundTransaction extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'fund_transactions';

    protected $fillable = [
        'organization_type', 'fund_type', 'donation_type',
        'person_id', 'group_id', 'student_id', 'box_location_id',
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
            ?? optional($this->boxLocation)->box_name
            ?? optional($this->student)->student_name
            ?? '—';
    }

    // Urdu receipt to the donor; only possible when a person with a phone is linked
    public function getWhatsappUrlAttribute(): ?string
    {
        return \App\Support\WhatsAppMessage::donationReceipt($this);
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
