<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportVehicule extends Model
{
    protected $table = 'transport_vehicules';
    protected $guarded = [];
    protected function casts(): array
     { 
        return ['capacity' => 'decimal:2']; 
    }
    public function transporter() {

         return $this->belongsTo(TransporterProfile::class, 'transporter_id');
         
         }
}
