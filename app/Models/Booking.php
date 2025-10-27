<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'play_station_id', 'start_time', 'end_time'];

    public function playStation()
    {
        return $this->belongsTo(PlayStation::class);
    }
 
    public function user()
    {
        return $this->belongsTo(User::class);
    }


}
