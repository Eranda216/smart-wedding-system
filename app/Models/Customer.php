<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'user_id',
        'bride_name',
        'groom_name',
        'wedding_date',
        'wedding_location',
        'address',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}