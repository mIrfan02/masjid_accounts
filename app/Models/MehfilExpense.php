<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MehfilExpense extends Model
{
    protected $table = 'mehfil_expenses';
    protected $fillable = ['mehfil_id','category','amount','expense_date','paid_to','payment_method','notes','created_by'];
    protected $casts = ['expense_date' => 'date', 'amount' => 'decimal:2'];

    public function mehfil() { return $this->belongsTo(Mehfil::class); }
    public function createdBy() { return $this->belongsTo(User::class, 'created_by'); }

    public function getCategoryLabelAttribute(): string
    {
        return Mehfil::EXPENSE_CATEGORIES[$this->category] ?? ucfirst($this->category);
    }
}
