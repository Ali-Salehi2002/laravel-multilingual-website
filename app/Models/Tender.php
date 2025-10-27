<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tender extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'employer', 'amount', 'is_two_stage',
        'document_receive_date', 'proposal_deadline', 'status', 'user_id' ,
        'pdf_path','payment_method','taadil','pish_pardakht' , 'visit_date','mandatory_visit',
        'pish_pardakht_percent' , 'description' , 'contract_duration',
        'guarantee_letter', 'guarantee_letter_comment'
    ];

    public function tenderComments()
    {
        return $this->hasMany(TenderComment::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tenderControle()
    {
        return $this->hasOne(TenderControle::class);
    }
}
