<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = [];
    protected function casts(): array { return ['quantity_available' => 'decimal:2', 'price_per_unit' => 'decimal:2', 'minimum_order_quantity' => 'decimal:2', 'harvest_date' => 'date', 'available_from' => 'date', 'available_until' => 'date']; }
    public function producer() { return $this->belongsTo(ProducerProfile::class, 'producer_id'); }
    public function category() { return $this->belongsTo(Category::class); }
    public function images() { return $this->hasMany(ProductImage::class); }
    public function productionLots() { return $this->hasMany(ProductionLot::class); }
    public function orderItems() { return $this->hasMany(OrderItem::class); }
    public function favoritedBy() { return $this->belongsToMany(User::class, 'favorites'); }
    public function warehouseStocks() { return $this->hasMany(WarehouseStock::class); }
    public function exportRequests() { return $this->hasMany(ExportRequest::class); }
    public function reviews() { return $this->morphMany(Review::class, 'reviewable'); }
}
