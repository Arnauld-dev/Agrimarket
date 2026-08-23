<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExportRequest extends Model
{
    //
    protected $guarded = [];
    protected function casts(): array { return ['quantity' => 'decimal:2', 'estimated_value' => 'decimal:2', 'requested_at' => 'datetime']; }
    public function company() { return $this->belongsTo(Company::class); }
    public function product() { return $this->belongsTo(Product::class); }
    public function documents() { return $this->hasMany(ExportDocument::class); }
}
