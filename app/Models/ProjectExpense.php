<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectExpense extends Model
{
    protected $table = 'project_expenses';
    protected $fillable = ['project_id','category','amount','expense_date','paid_to','payment_method','notes','created_by'];
    protected $casts = ['expense_date' => 'date', 'amount' => 'decimal:2'];

    public function project()   { return $this->belongsTo(SpecialProject::class, 'project_id'); }
    public function createdBy() { return $this->belongsTo(User::class, 'created_by'); }
}
