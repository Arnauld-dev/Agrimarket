<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cooperative extends Model
{
    protected $guarded = [];
    public function producers()
     {
        return $this->belongsToMany(ProducerProfile::class, 'cooperative_members', 'cooperative_id', 'producer_id')->withPivot(['joined_at', 'status']);
     }
}
