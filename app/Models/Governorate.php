<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Translatable;
use Spatie\Translatable\HasTranslations;

class Governorate extends Model
{
    use Translatable,HasTranslations;

    protected $fillable = ['name'];

 /*    protected $casts = [
        'name' => 'array',
    ]; */
    public $translatable = ['name'];

    public function cities()
    {
        return $this->hasMany(City::class);
    }

    /* public function getNameAttribute($value)
    {
        return $this->translateName($value);
    } */
}