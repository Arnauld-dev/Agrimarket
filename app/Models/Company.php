<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    //
    protected $guarded = [];
    public function owner() {

         return $this->belongsTo(User::class, 'owner_id');
          }
    public function exportRequests() { return $this->hasMany(ExportRequest::class);
    }
}
