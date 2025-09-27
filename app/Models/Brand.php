<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\Translatable;

class Brand extends Model
{
    use Translatable;

    protected $fillable = ['name'];

    protected $casts = [
        'name' => 'array',
    ];

    public function models()
    {
        return $this->hasMany(CarModel::class);
    }
}