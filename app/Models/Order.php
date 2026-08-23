<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = [];
    protected function casts(): array { return ['subtotal' => 'decimal:2', 'delivery_fee' => 'decimal:2', 'total_amount' => 'decimal:2', 'ordered_at' => 'datetime', 'confirmed_at' => 'datetime', 'delivered_at' => 'datetime', 'canceled_at' => 'datetime']; }
    public function buyer() { return $this->belongsTo(BuyerProfile::class, 'buyer_id'); }
    public function items() { return $this->hasMany(OrderItem::class); }
    public function payments() { return $this->hasMany(Payment::class); }
    public function transportRequests() { return $this->hasMany(TransportRequest::class); }
    public function reviews() { return $this->hasMany(Review::class); }
    public function messages() { return $this->hasMany(Message::class); }
}
