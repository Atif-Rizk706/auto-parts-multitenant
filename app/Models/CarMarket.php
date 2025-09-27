<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CarMarket extends Model
{
    use HasFactory, SoftDeletes;
    public $table = 'car_markets';
    protected $fillable = [
        'model_id',
        'image',
        'price',
        'mileage',
        'description',
        'is_active',
        'city_id',
        'style_id',
        'phone_number',
        'installment_available',
        'notes',
        'transmission_type',
        'production_year',
        'user_id',
        'is_whatsapp',
        'negotiability',
    ];

    public function model()
    {
        return $this->belongsTo(CarModel::class, 'model_id');
    }
      public function style()
    {
        return $this->belongsTo(CarStyle::class, 'style_id');
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class); // Check foreign key
    }
    public function city(){
        return $this->belongsTo(City::class,'city_id');
    }
}
