<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Mehfil extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'mehfils';

    protected $fillable = ['title', 'organization_type', 'event_date', 'description', 'location', 'is_active', 'created_by'];

    protected $casts = ['event_date' => 'date', 'is_active' => 'boolean'];

    const EXPENSE_CATEGORIES = [
        'food'         => 'Food & Catering',
        'sound_system' => 'Sound System',
        'decoration'   => 'Decoration',
        'transport'    => 'Transport',
        'printing'     => 'Printing / Banners',
        'other'        => 'Other',
    ];

    public function donations()  { return $this->hasMany(MehfilDonation::class); }
    public function expenses()   { return $this->hasMany(MehfilExpense::class); }
    public function createdBy()  { return $this->belongsTo(User::class, 'created_by'); }

    public function getTotalDonationsAttribute(): float
    {
        return $this->donations()->sum('amount');
    }
    public function getTotalExpensesAttribute(): float
    {
        return $this->expenses()->sum('amount');
    }
    public function getBalanceAttribute(): float
    {
        return $this->total_donations - $this->total_expenses;
    }

    public function scopeActive($q) { return $q->where('is_active', true); }
}
