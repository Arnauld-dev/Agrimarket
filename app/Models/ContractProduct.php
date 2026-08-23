<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContractProduct extends Model
{
    //
    protected $guarded = [];
    protected function casts(): array { return ['quantity' => 'decimal:2']; }
    public function contract() { return $this->belongsTo(Contract::class); }
    public function category() { return $this->belongsTo(Category::class); }
}
