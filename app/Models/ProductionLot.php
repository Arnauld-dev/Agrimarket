<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionLot extends Model
{
    protected $guarded = [];
    protected function casts(): array { return ['quantity' => 'decimal:2', 'production_date' => 'date', 'harvest_date' => 'date', 'expiration_date' => 'date']; }
    public function producer() { return $this->belongsTo(ProducerProfile::class, 'producer_id'); }
    public function farm() { return $this->belongsTo(Farm::class); }
    public function product() { return $this->belongsTo(Product::class); }
}
