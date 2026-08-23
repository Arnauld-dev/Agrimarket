<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $guarded = [];
    protected function casts(): array { return ['rating' => 'integer']; }
    public function reviewer() { return $this->belongsTo(User::class, 'reviewer_id'); }
    public function reviewable() { return $this->morphTo(); }
    public function order() { return $this->belongsTo(Order::class); }
}
