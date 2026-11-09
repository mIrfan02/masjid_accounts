<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MehfilDonation extends Model
{
    protected $table = 'mehfil_donations';
    protected $fillable = ['mehfil_id','person_id','donor_name','amount','donation_date','payment_method','notes','created_by'];
    protected $casts = ['donation_date' => 'date', 'amount' => 'decimal:2'];

    public function mehfil() { return $this->belongsTo(Mehfil::class); }
    public function person()  { return $this->belongsTo(Person::class); }
    public function createdBy() { return $this->belongsTo(User::class, 'created_by'); }

    public function getDonorDisplayAttribute(): string
    {
        return optional($this->person)->full_name ?? $this->donor_name ?? 'Anonymous';
    }
}
