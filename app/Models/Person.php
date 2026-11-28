<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Person extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'persons';

    protected $fillable = ['full_name', 'phone_number', 'address', 'notes', 'is_active', 'is_secret', 'secret_nickname'];

    protected $casts = ['is_active' => 'boolean', 'is_secret' => 'boolean'];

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

    // Users who may not see secret donors can only find them by their nickname
    public function scopeSearch($query, $search)
    {
        $like = "%{$search}%";
        if (can_see_secret_donors()) {
            return $query->where(function ($q) use ($like) {
                $q->where('full_name', 'like', $like)->orWhere('phone_number', 'like', $like)->orWhere('secret_nickname', 'like', $like);
            });
        }
        return $query->where(function ($q) use ($like) {
            $q->where(fn ($n) => $n->where('is_secret', false)->where(fn ($m) => $m->where('full_name', 'like', $like)->orWhere('phone_number', 'like', $like)))
              ->orWhere(fn ($n) => $n->where('is_secret', true)->where('secret_nickname', 'like', $like));
        });
    }

    /**
     * Name to show on screen. A secret donor's real name is only visible to users with the
     * "view secret_donors" permission (Super Admin approval); everyone else sees the nickname.
     */
    public function getDisplayNameAttribute(): string
    {
        if ($this->is_secret && !can_see_secret_donors()) {
            return $this->secret_nickname ?: 'Secret Donor';
        }
        return (string) $this->full_name;
    }

    // Phone to show on screen (hidden for secret donors, like the name)
    public function getDisplayPhoneAttribute(): ?string
    {
        if ($this->is_secret && !can_see_secret_donors()) return null;
        return $this->phone_number;
    }

    // "Name — phone" for dropdowns
    public function getDisplayLabelAttribute(): string
    {
        return $this->display_name . ($this->display_phone ? ' — ' . $this->display_phone : '');
    }

    // True when the current user must not see who this person is
    public function getIsHiddenAttribute(): bool
    {
        return $this->is_secret && !can_see_secret_donors();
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
