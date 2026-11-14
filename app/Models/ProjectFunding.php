<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectFunding extends Model
{
    protected $table = 'project_fundings';
    protected $fillable = ['project_id','person_id','donor_name','amount','funding_date','payment_method','notes','created_by'];
    protected $casts = ['funding_date' => 'date', 'amount' => 'decimal:2'];

    public function project()   { return $this->belongsTo(SpecialProject::class, 'project_id'); }
    public function person()    { return $this->belongsTo(Person::class); }
    public function createdBy() { return $this->belongsTo(User::class, 'created_by'); }

    public function getWhatsappUrlAttribute(): ?string
    {
        return \App\Support\WhatsAppMessage::otherDonationReceipt($this->person, $this->amount,
            optional($this->project)->title ?? 'منصوبہ', $this->funding_date, $this->payment_method);
    }

    public function getDonorDisplayAttribute(): string
    {
        return optional($this->person)->full_name ?? $this->donor_name ?? 'Anonymous';
    }
}
