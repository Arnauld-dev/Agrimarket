<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportRequest extends Model
{
    protected $guarded = [];
    protected function casts(): array { return ['estimated_cost' => 'decimal:2', 'final_cost' => 'decimal:2', 'requested_date' => 'date']; }
    public function order() { return $this->belongsTo(Order::class); }
    public function transporter() { return $this->belongsTo(TransporterProfile::class, 'transporter_id'); }
    public function deliveries() { return $this->hasMany(Delivery::class); }
}
