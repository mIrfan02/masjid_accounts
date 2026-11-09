<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GroupMembership extends Model
{
    use HasFactory;

    protected $table = 'group_memberships';

    protected $fillable = ['person_id', 'group_id', 'joined_date', 'left_date', 'is_active'];

    protected $casts = [
        'joined_date' => 'date',
        'left_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function person()
    {
        return $this->belongsTo(Person::class);
    }

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
