<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
class CategoryFilter extends Model
{
    use HasFactory,HasTranslations;
    protected $fillable = ['category_id', 'key'];

    public $translatable = ['key'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

}
