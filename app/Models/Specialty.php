<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Translatable\HasTranslations;


class Specialty extends Model
{
    use HasFactory,HasTranslations;

    protected $table = 'specialties';

    protected $fillable = [
       
        'title',
       
    ];

   
    public $translatable = ['title'];

    public function inceptions(){
        return $this->hasMany(Inspection::class,'specialty_id');
    }

   
}