<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BoxLocation extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'box_locations';

    protected $fillable = [
        'box_name', 'location_name', 'business_name',
        'contact_person', 'phone', 'address', 'organization_type', 'is_active'
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function fundTransactions()
    {
        return $this->hasMany(FundTransaction::class);
    }

    public function masjidTransactions()
    {
        return $this->hasMany(FundTransaction::class)->where('organization_type', 'masjid');
    }

    public function madrassaTransactions()
    {
        return $this->hasMany(FundTransaction::class)->where('organization_type', 'madrassa');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getTotalCollectedAttribute(): float
    {
        return $this->fundTransactions()->where('is_voided', false)->sum('amount');
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->box_name . ' - ' . $this->location_name;
    }
}
