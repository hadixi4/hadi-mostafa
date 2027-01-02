<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentalRequest extends Model
{
    protected $fillable = [
        'property_id',
        'user_id',
        'status',
    ];

    // الطلب مربوط بعقار واحد
    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    // الطلب أرسله مستخدم واحد
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}