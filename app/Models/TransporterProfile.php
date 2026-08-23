<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransporterProfile extends Model
{
    protected $guarded = [];
    public function user() { return $this->belongsTo(User::class); }
    public function vehicles() { return $this->hasMany(TransportVehicule::class, 'transporter_id'); }
    public function transportRequests() { return $this->hasMany(TransportRequest::class, 'transporter_id'); }
}
