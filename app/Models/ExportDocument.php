<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExportDocument extends Model
{
    //
    protected $guarded = [];
    protected function casts(): array
     { 
        return ['expires_at' => 'date']; 
    }
    public function exportRequest()
     {
         return $this->belongsTo(ExportRequest::class); 
    }
}
