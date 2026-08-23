<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['name', 'email', 'password', 'phone', 'role', 'status', 'province', 'commune', 'colline', 'latitude', 'longitude'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public function producerProfile(): HasOne 
    { 
        return $this->hasOne(ProducerProfile::class);

     }
     
    public function buyerProfile(): HasOne 
    { 
        return $this->hasOne(BuyerProfile::class); 
    }

    public function transporterProfile(): HasOne
     { 
        return $this->hasOne(TransporterProfile::class); 
    }

    public function vehicles(): HasMany
     { 
        return $this->hasMany(Vehicle::class, 'owner_id'); 
    }

    public function sentMessages(): HasMany 
    { 
        return $this->hasMany(Message::class, 'sender_id'); 
    }
    public function receivedMessages(): HasMany
     { 
        return $this->hasMany(Message::class, 'receiver_id'); 
    }
    public function favorites(): HasMany
     { 
        return $this->hasMany(Favorite::class); 
    }
    public function reviews(): HasMany
     {
         return $this->hasMany(Review::class, 'reviewer_id'); 
    }
    public function warehouses(): HasMany 
    { 
        return $this->hasMany(Warehouse::class, 'owner_id');
    }
    public function companies(): HasMany
     { 
        return $this->hasMany(Company::class, 'owner_id');
     }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
