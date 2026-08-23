<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    protected $guarded = [];
    protected function casts(): array
    {
        return ['started_at' => 'datetime', 'estimated_arrival_at' => 'datetime', 'delivered_at' => 'datetime'];
     }
    public function transportRequest() {

        return $this->belongsTo(TransportRequest::class);
        }
}
