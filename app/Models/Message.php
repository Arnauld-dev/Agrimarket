<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $guarded = [];
    protected function casts(): array { return ['sent_at' => 'datetime', 'read_at' => 'datetime']; }
    public function sender() { return $this->belongsTo(User::class, 'sender_id'); }
    public function receiver() { return $this->belongsTo(User::class, 'receiver_id'); }
    public function order() { return $this->belongsTo(Order::class); }
}
