<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $guarded = [];
    public function products()
     {
        return $this->hasMany(Product::class);
    }

    public function priceRecords()
    { return $this->hasMany(PriceRecord::class);
    }
    public function contractProducts()
     { return $this->hasMany(ContractProduct::class);
      }
}
