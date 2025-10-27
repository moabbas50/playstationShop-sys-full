<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlayStationLog extends Model
{
    use HasFactory;
    public function playstation()
    {
        return $this->belongsTo(PlayStation::class);
    }
}
