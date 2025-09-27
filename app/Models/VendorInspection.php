<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Translatable\HasTranslations;


class VendorInspection extends Model
{
    use HasFactory,HasTranslations;

    protected $table = 'vendor_inspection';

    protected $fillable = [
        'vendor_id',
       
        'inception_id',
       
    ];

   
    public $translatable = ['title'];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
      public function inception()
    {
        return $this->belongsTo(Inspection::class);
    }
}