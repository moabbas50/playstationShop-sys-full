<?php

namespace App\Console;


use App\Models\PlayStation;
use App\Models\PlayStationLog;
use App\Services\DeviceService;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\DB;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        $schedule->call(function () {
            $devices = PlayStation::all();

            foreach ($devices as $device) {
                if (!$device->device_ip) continue;

                $isOnline  = DeviceService::isOnline($device->device_ip);

                if ($isOnline) {
                    // Check if there is already an open log
                    $openLog = DB::table('play_station_logs')
                        ->where('play_station_id', $device->id)
                        ->whereNull('end_time')
                        ->latest()
                        ->first();

                    // Create log if not exists
                    if (!$openLog) {
                        DB::table('play_station_logs')->insert([
                            'play_station_id' => $device->id,
                            'start_time'      => now(),
                            'created_at'      => now(),
                        ]);
                    }

                    // Update device online flag if not already true

                    if (!$device->online) {
                        $device->online = true;
                        $device->save();
                    }
                } else {
                    // Device offline: close any open log
                    $openLog = DB::table('play_station_logs')
                        ->where('play_station_id', $device->id)
                        ->whereNull('end_time')
                        ->latest()
                        ->first();
                    if ($openLog) {
                        DB::table('play_station_logs')
                            ->where('id', $openLog->id)
                            ->update([
                                'end_time'       => now(),
                                'duration_hours' => \Carbon\Carbon::parse($openLog->start_time)->diffInMinutes(now()) / 60,
                                'updated_at'     => now(),
                            ]);
                    }

                    // Update device online flag
                    if ($device->online) {
                        $device->online = false;
                        $device->save();
                    }
                }
            }
        })->everyMinute();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
