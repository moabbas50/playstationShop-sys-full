<?php

namespace App\Services;

class DeviceService
{
    public static function isOnline($ip, $timeout = 1)
    {
        $output = null;
        $result = null;
        exec("ping -n 1 -w " . ($timeout * 1000) . " $ip", $output, $result);

        return $result === 0; 
    }
}
