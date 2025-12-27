<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasApiTokens;

    protected $fillable = [
        'phone_number',
        'role',
        'status',
    ];

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    public function apartments()
{
    return $this->hasMany(Apartment::class, 'owner_id');
}


}
