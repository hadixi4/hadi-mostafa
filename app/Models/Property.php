<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    //الحقول المسموحه
    protected $fillable = [
        'user_id',
        'titel',
        'description',
        'price',
        'address',
        'type',
        'status'
    ];
    //العقار لمستخدم واحد
    public function user(){
        return $this->belongsto(User::class);
    }//العقار له عده صور
    public function images(){
        return $this->hasMany(PropertyImage::class);
    }//العقار لديه عده طلبات ايجار
    public function rentalRequests(){
        return $this->hasMany(RentalRequest::class);
    }
}
