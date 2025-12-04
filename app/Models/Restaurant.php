<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model
{
    use HasFactory;

    protected $table = 'restaurants';

    protected $fillable = [
    'name', 'description', 'address', 'city',
    'latitude', 'longitude', 'phone', 'email',
    'website', 'avg_rating', 'total_reviews', 'image'
];


    public function booking(){
        return $this->hasMany(Booking::class);
    }

    public function image(){
        return $this->hasMany(Image::class);
    }

    public function categories(){
        return $this->belongsTo(Categories::class);
    }

}
