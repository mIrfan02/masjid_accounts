<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Person extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'persons';

    protected $fillable = ['full_name', 'phone_number', 'address', 'notes', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function groups()
    {
        return $this->belongsToMany(Group::class, 'group_memberships')
            ->withPivot(['joined_date', 'left_date', 'is_active'])
            ->withTimestamps();
    }

    public function activeGroups()
    {
        return $this->belongsToMany(Group::class, 'group_memberships')
            ->wherePivot('is_active', true)
            ->withPivot(['joined_date', 'left_date', 'is_active'])
            ->withTimestamps();
    }

    public function groupMemberships()
    {
        return $this->hasMany(GroupMembership::class);
    }

    // Secret donations are excluded so they can never be traced back to the person's real name.
    public function fundTransactions()
    {
        return $this->hasMany(FundTransaction::class)->where('is_secret', false);
    }

    public function masjidTransactions()
    {
        return $this->fundTransactions()->where('organization_type', 'masjid');
    }

    public function madrassaTransactions()
    {
        return $this->fundTransactions()->where('organization_type', 'madrassa');
    }

    // Includes secret donations. Only for messages sent privately to the donor, never for display.
    public function allFundTransactions()
    {
        return $this->hasMany(FundTransaction::class);
    }

    public function mehfilDonations()
    {
        return $this->hasMany(MehfilDonation::class);
    }

    public function projectFundings()
    {
        return $this->hasMany(ProjectFunding::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('full_name', 'like', "%{$search}%")
              ->orWhere('phone_number', 'like', "%{$search}%");
        });
    }

    public function getTotalContributionsAttribute(): float
    {
        return $this->fundTransactions()->where('is_voided', false)->sum('amount');
    }

    public function getMasjidTotalAttribute(): float
    {
        return $this->masjidTransactions()->where('is_voided', false)->sum('amount');
    }

    public function getMadrassaTotalAttribute(): float
    {
        return $this->madrassaTransactions()->where('is_voided', false)->sum('amount');
    }
}
