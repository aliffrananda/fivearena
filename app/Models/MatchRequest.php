<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MatchRequest extends Model
{
    protected $guarded = [];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
