<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    //
    protected $guarded = [];
    protected function casts(): array { 
        return ['capacity' => 'decimal:2']; }
    public function owner() { 
        return $this->belongsTo(User::class, 'owner_id'); 
        }
    public function stocks() { return $this->hasMany(WarehouseStock::class); }
}
