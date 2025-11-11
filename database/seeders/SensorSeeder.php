<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Sensor;
use Carbon\Carbon;

class SensorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $start = Carbon::now()->subHours(100);
        for ($i = 0; $i < 100; $i++) {
            Sensor::create([
                'pm1_0' => rand(5, 20) + rand(0, 9)/10,
                'pm2_5' => rand(10, 40) + rand(0, 9)/10,
                'pm10'  => rand(20, 60) + rand(0, 9)/10,
                'waktu' => $start->addMinutes(5)
            ]);
        }
    }
}
