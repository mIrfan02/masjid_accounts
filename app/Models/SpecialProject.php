<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SpecialProject extends Model
{
    use SoftDeletes;

    protected $table = 'special_projects';
    protected $fillable = ['title','organization_type','description','target_amount','start_date','end_date','status','created_by'];
    protected $casts = ['start_date' => 'date', 'end_date' => 'date', 'target_amount' => 'decimal:2'];

    public function fundings()  { return $this->hasMany(ProjectFunding::class, 'project_id'); }
    public function expenses()  { return $this->hasMany(ProjectExpense::class, 'project_id'); }
    public function createdBy() { return $this->belongsTo(User::class, 'created_by'); }

    public function getTotalFundedAttribute(): float  { return $this->fundings()->sum('amount'); }
    public function getTotalSpentAttribute(): float   { return $this->expenses()->sum('amount'); }
    public function getBalanceAttribute(): float      { return $this->total_funded - $this->total_spent; }
    public function getProgressPercentAttribute(): float
    {
        if (!$this->target_amount || $this->target_amount <= 0) return 0;
        return min(100, round(($this->total_funded / $this->target_amount) * 100));
    }
}
