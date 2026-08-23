<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProducerProfile extends Model
{
    protected $guarded = [];
    protected function casts(): array { return ['verified_at' => 'datetime']; }
    public function user() { return $this->belongsTo(User::class); }
    public function farms() { return $this->hasMany(Farm::class, 'producer_id'); }
    public function products() { return $this->hasMany(Product::class, 'producer_id'); }
    public function productionLots() { return $this->hasMany(ProductionLot::class, 'producer_id'); }
    public function orderItems() { return $this->hasMany(OrderItem::class, 'producer_id'); }
    public function cooperatives() { return $this->belongsToMany(Cooperative::class, 'cooperative_members', 'producer_id', 'cooperative_id'); }
}
