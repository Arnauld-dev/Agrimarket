<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WarehouseStock extends Model
{
    //
    protected $guarded = [];
    protected function casts(): array
    {
         return ['quantity' => 'decimal:2', 'stored_at' => 'date'];
         }
    public function warehouse() {
        return $this->belongsTo(Warehouse::class);
     }
    public function product() {
        return $this->belongsTo(Product::class);
        }
}
