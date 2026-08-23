<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Farm extends Model
{
    protected $guarded = [];
    protected function casts(): array
    { return ['area_hectares' => 'decimal:2', 'latitude' => 'decimal:8', 'longitude' => 'decimal:8'];
    }
    public function producer()
    {
        return $this->belongsTo(ProducerProfile::class, 'producer_id');
     }
    public function productionLots()
     {
        return $this->hasMany(ProductionLot::class);
        }
}
