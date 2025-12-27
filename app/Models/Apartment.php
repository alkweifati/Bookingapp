<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Apartment extends Model
{
    protected $fillable = [
        'owner_id',
        'title',
        'description',
        'city',
        'area',
        'rooms',
        'bathrooms',
        'price_per_night',
        'status',
    ];

    public function images()
    {
        return $this->hasMany(ApartmentImage::class);
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    protected static function booted()
{
    static::addGlobalScope('approved', function (Builder $builder) {
        $builder->where('status', 'approved');
    });
}

public function reviews()
{
    return $this->hasMany(Review::class);
}

public function averageRating()
{
    return $this->reviews()->avg('rating');
}

}

