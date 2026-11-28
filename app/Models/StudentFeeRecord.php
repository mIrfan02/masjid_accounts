<?php
namespace App\Models;

use App\Models\Concerns\CurrentYearOnlyForRestrictedUsers;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StudentFeeRecord extends Model
{
    use HasFactory, SoftDeletes, CurrentYearOnlyForRestrictedUsers;

    protected $table = 'student_fee_records';

    protected $fillable = [
        'student_id', 'month', 'year', 'amount_due', 'discount',
        'amount_paid', 'payment_date', 'payment_status', 'notes', 'recorded_by'
    ];

    protected $casts = [
        'payment_date' => 'date',
        'amount_due' => 'decimal:2',
        'discount' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'month' => 'integer',
        'year' => 'integer',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function recordedBy()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    // What the guardian actually has to pay after the discount
    public function getNetDueAttribute(): float
    {
        return max(0, $this->amount_due - $this->discount);
    }

    public function getRemainingAmountAttribute(): float
    {
        return max(0, $this->net_due - $this->amount_paid);
    }

    /**
     * WhatsApp link to the guardian: a receipt when paid, a reminder when anything is pending.
     */
    public function getWhatsappUrlAttribute(): ?string
    {
        return \App\Support\WhatsAppMessage::feeRecord($this);
    }

    public function getMonthNameAttribute(): string
    {
        return date('F', mktime(0, 0, 0, $this->month, 1));
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->payment_status) {
            'paid' => 'bg-green-100 text-green-800',
            'partial' => 'bg-yellow-100 text-yellow-800',
            'unpaid' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function scopeForMonth($query, int $month, int $year)
    {
        return $query->where('month', $month)->where('year', $year);
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('payment_status', $status);
    }
}
