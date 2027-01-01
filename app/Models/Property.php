<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    // الحقول المسموحة
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'price',
        'address',
        'type',
        'status',
    ];

    // العقار لمستخدم واحد
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // العقار له عدة صور
    public function images()
    {
        return $this->hasMany(PropertyImage::class);
    }

    // العقار له عدة طلبات إيجار
    public function rentalRequests()
    {
        return $this->hasMany(RentalRequest::class);
    }
}