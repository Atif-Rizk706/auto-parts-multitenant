<?php

namespace Modules\Tenent\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Tenent\Database\Factories\TenentFactory;

class Tenent extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];

    // protected static function newFactory(): TenentFactory
    // {
    //     // return TenentFactory::new();
    // }
}
