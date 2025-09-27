<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SparePartOfferFile extends Model
{
    use HasFactory;
     protected $fillable = [
        'spare_part_offer_id',
        'file_path',
        'file_type',
    ];

    public function sparePartOffer()
    {
        return $this->belongsTo(SparePartOffer::class);
    }
}
