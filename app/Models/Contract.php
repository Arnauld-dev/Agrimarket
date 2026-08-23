<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    //
    protected $guarded = [];
    protected function casts(): array { return ['quantity_required' => 'decimal:2', 'target_price' => 'decimal:2', 'start_date' => 'date', 'deadline' => 'date']; }
    public function buyer() { return $this->belongsTo(BuyerProfile::class, 'buyer_id'); }
    public function products() { return $this->hasMany(ContractProduct::class); }
}
