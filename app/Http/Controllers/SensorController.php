<?php

namespace App\Http\Controllers;

use App\Models\Sensor;
use Illuminate\Http\Request;

class SensorController extends Controller
{
    public function index()
    {
        $data = Sensor::orderByDesc('waktu')->limit(100)->get()->reverse();
        $latest = Sensor::latest('waktu')->first();
        $stats = [
            'avg_pm25' => Sensor::avg('pm2_5'),
            'min_pm25' => Sensor::min('pm2_5'),
            'max_pm25' => Sensor::max('pm2_5'),
        ];

        return view('dashboard', compact('data', 'latest', 'stats'));
    }
}
