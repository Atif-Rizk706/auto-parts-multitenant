<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CarEngine extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = ['name', 'model_id'];
    public $translatable = ['name'];

    public function model(){
        return $this->belongsTo(CarModel::class,'model_id');
    }


}