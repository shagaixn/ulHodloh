<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory; 

    protected $fillable = [
        'title','slug','price','payment_conditions','address','city','country',
        'beds','baths','area','property_type','status',
        'listing_type','garage','terrace','windows','floor_type',
        'roof_type','building_floor','total_floors','usage_type',
        'building_material','building_status','building_age','inspection_center','has_house',
        'thumbnail','main_image','floor_plan','description',
        'youtube_url','tiktok_url','video_url','virtual_tour_url',
        'featured','user_id','approved'
    ];

    protected $casts = [
        'payment_conditions' => 'array',
    ];

    public function images()
    {
        return $this->hasMany(PropertyImage::class);
    }

    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
