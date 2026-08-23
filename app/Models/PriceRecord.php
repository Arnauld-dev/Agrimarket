<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PriceRecord extends Model
{
    //
    protected $guarded = [];
    protected function casts(): array { return ['price' => 'decimal:2', 'recorded_at' => 'date']; }
    public function category() { return $this->belongsTo(Category::class); }
}
