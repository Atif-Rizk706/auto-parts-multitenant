<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SparePartOfferPayment extends Model
{
       use HasFactory;

    protected $fillable = [
        'spare_part_offer_id',
        'amount',
    ];

    public function offer()
    {
        return $this->belongsTo(SparePartOffer::class, 'spare_part_offer_id');
    }
   
}
