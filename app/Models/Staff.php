<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Staff extends Model
{
    use SoftDeletes;

    protected $table = 'staff';

    protected $fillable = [
        'name', 'phone_number', 'designation', 'organization_type',
        'monthly_salary', 'joining_date', 'notes', 'is_active',
    ];

    protected $casts = [
        'monthly_salary' => 'decimal:2',
        'joining_date'   => 'date',
        'is_active'      => 'boolean',
    ];

    const ORGANIZATIONS = [
        'masjid'   => 'Masjid',
        'madrassa' => 'Madrassa',
        'both'     => 'Both',
    ];

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Staff working for the given organization (including those shared by both)
    public function scopeForOrg($query, string $orgType)
    {
        return $query->whereIn('organization_type', [$orgType, 'both']);
    }
}
