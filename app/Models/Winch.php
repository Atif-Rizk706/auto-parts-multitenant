<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Winch extends Model
{
    use HasFactory;
    protected $table = 'winch';
    public $timestamps = false;

    protected $fillable = [
        'name',
        'user_id',
        'phone_number',
        'model_id',
        'current_address',
        'destination_address',
        'issue',
        'status'
    ];
     public function model()
    {
        return $this->belongsTo(CarModel::class, 'model_id');
    }
}