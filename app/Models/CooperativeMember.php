<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CooperativeMember extends Model
{
    //
    protected $guarded = [];
    protected function casts(): array { return ['joined_at' => 'date']; }
    public function cooperative() { return $this->belongsTo(Cooperative::class); }
    public function producer() { return $this->belongsTo(ProducerProfile::class, 'producer_id'); }
}
