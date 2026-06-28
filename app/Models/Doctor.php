<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $fillable = [
        'name', 'specialization', 'photo', 'experience', 'rating',
        'price', 'location', 'address', 'schedule', 'about',
        'total_patients', 'total_reviews', 'education', 'reviews',
    ];

    protected $casts = [
        'schedule' => 'array',
        'education' => 'array',
        'reviews' => 'array',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}