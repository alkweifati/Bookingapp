<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'birth_date',
        'avatar_path',
        'identity_path',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

