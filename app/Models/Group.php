<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Group extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'description', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function persons()
    {
        return $this->belongsToMany(Person::class, 'group_memberships')
            ->withPivot(['joined_date', 'left_date', 'is_active'])
            ->withTimestamps();
    }

    public function activePersons()
    {
        return $this->belongsToMany(Person::class, 'group_memberships')
            ->wherePivot('is_active', true)
            ->withPivot(['joined_date', 'left_date', 'is_active'])
            ->withTimestamps();
    }

    public function memberships()
    {
        return $this->hasMany(GroupMembership::class);
    }

    public function fundTransactions()
    {
        return $this->hasMany(FundTransaction::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getActiveMembersCountAttribute(): int
    {
        return $this->memberships()->where('is_active', true)->count();
    }

    public function getTotalMembersCountAttribute(): int
    {
        return $this->memberships()->count();
    }
}
