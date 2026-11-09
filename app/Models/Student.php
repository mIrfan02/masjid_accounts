<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'student_name', 'guardian_name', 'guardian_phone',
        'address', 'admission_date', 'monthly_fee', 'fee_discount', 'is_active', 'notes'
    ];

    protected $casts = [
        'admission_date' => 'date',
        'monthly_fee' => 'decimal:2',
        'fee_discount' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function feeRecords()
    {
        return $this->hasMany(StudentFeeRecord::class);
    }

    public function fundTransactions()
    {
        return $this->hasMany(FundTransaction::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('student_name', 'like', "%{$search}%")
              ->orWhere('guardian_name', 'like', "%{$search}%")
              ->orWhere('guardian_phone', 'like', "%{$search}%");
        });
    }

    public function getNetMonthlyFeeAttribute(): float
    {
        return max(0, $this->monthly_fee - $this->fee_discount);
    }

    /**
     * Reminder for a month that has no fee record yet (nothing paid at all).
     */
    public function feeReminderWhatsappUrl(int $month, int $year): ?string
    {
        $period = month_name($month) . ' ' . $year;
        $lines = [
            "Assalam-o-Alaikum {$this->guardian_name},",
            '',
            "This is a reminder that the fee of *{$this->student_name}* for *{$period}* is pending.",
            '*Pending: Rs. ' . number_format($this->net_monthly_fee, 0) . '*',
            '',
            'Kindly pay at your earliest convenience. JazakAllah Khair.',
            '— ' . config('app.name'),
        ];
        return whatsapp_url($this->guardian_phone, implode("\n", $lines));
    }

    public function getFeeRecordForMonth(int $month, int $year): ?StudentFeeRecord
    {
        return $this->feeRecords()->where('month', $month)->where('year', $year)->first();
    }

    public function getTotalPaidAttribute(): float
    {
        return $this->feeRecords()->sum('amount_paid');
    }

    public function getOutstandingAmountAttribute(): float
    {
        return $this->feeRecords()
            ->whereIn('payment_status', ['unpaid', 'partial'])
            ->selectRaw('SUM(amount_due - discount - amount_paid) as outstanding')
            ->value('outstanding') ?? 0;
    }
}
