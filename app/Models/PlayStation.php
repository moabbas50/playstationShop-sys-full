<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlayStation extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'model',
        'hourly_rate',
        'device_ip',
        'mac_address',
    ];
    /**
     * Relationship: A PlayStation has many bookings
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
    public function getFormattedHourlyRateAttribute()
    {
        return number_format($this->hourly_rate, 2) . ' ج.م/ساعة';
    }
    public function logs()
    {
        return $this->hasMany(PlayStationLog::class);
    }
}
