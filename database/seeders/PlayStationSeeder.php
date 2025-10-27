<?php

namespace Database\Seeders;

use App\Models\PlayStation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlayStationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PlayStation::create([
            'name'        => 'PlayStation 1',
            'model' => 'PS4',
            'hourly_rate' => '40',
            'device_ip'   => '192.168.1.50',
            'mac_address' => '20:3D:BD:7A:9F:22',
            'online'      => false,
        ]);

        PlayStation::create([
            'name'        => 'PlayStation 2',
             'model' => 'PS5',
            'hourly_rate' => '60',
            'device_ip'   => '192.168.1.51',
            'mac_address' => '20:3D:BD:7A:9F:23',
            'online'      => false,
        ]);
    }
}
