<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\SensorReading;
use App\Models\ServoStatus;

class DashboardController extends Controller
{
    public function index()
    {
        $sensorDevice = Device::where('topic_prefix', 'eqiww/sensor')->first();
        $servoDevice  = Device::where('topic_prefix', 'eqiww/servo')->first();
        $lcdDevice    = Device::where('topic_prefix', 'eqiww/lcd')->first();

        // Data terbaru
        $latestReading = $sensorDevice?->latestReading();
        $latestServo   = $servoDevice?->latestServoStatus();
        $latestLcd     = $lcdDevice?->latestLcdMessage();

        // Riwayat sensor (20 terakhir)
        $sensorHistory = SensorReading::where('device_id', $sensorDevice?->id ?? 0)
            ->latest()
            ->take(20)
            ->get();

        // Semua devices
        $devices = Device::all();

        return view('dashboard.index', compact(
            'latestReading',
            'latestServo',
            'latestLcd',
            'sensorHistory',
            'devices'
        ));
    }

    public function sensors()
    {
        $sensorDevice = Device::where('topic_prefix', 'eqiww/sensor')->first();

        $latestReading = $sensorDevice?->latestReading();

        $sensorHistory = SensorReading::where('device_id', $sensorDevice?->id ?? 0)
            ->latest()
            ->take(50)
            ->get();

        // Min & Max
        $stats = SensorReading::where('device_id', $sensorDevice?->id ?? 0)
            ->selectRaw('MAX(temperature) as max_temp, MIN(temperature) as min_temp, MAX(humidity) as max_humid, MIN(humidity) as min_humid')
            ->first();

        return view('dashboard.sensors', compact('latestReading', 'sensorHistory', 'stats'));
    }

    public function devices()
    {
        $devices = Device::with([
            'sensorReadings' => fn($q) => $q->latest()->take(1),
            'servoStatuses'  => fn($q) => $q->latest()->take(1),
            'lcdMessages'    => fn($q) => $q->latest()->take(1),
        ])->get();

        return view('dashboard.devices', compact('devices'));
    }

    public function mqtt()
    {
        $topics = config('mqtt.topics');
        return view('dashboard.mqtt', compact('topics'));
    }

    public function logs()
    {
        // Gabungkan semua log dari 3 tabel
        $sensorLogs = SensorReading::latest()->take(50)->get()->map(fn($r) => [
            'time'    => $r->created_at->format('H:i:s'),
            'topic'   => $r->topic,
            'message' => "Suhu: {$r->temperature}°C, Kelembapan: {$r->humidity}%",
        ]);

        $servoLogs = ServoStatus::latest()->take(50)->get()->map(fn($s) => [
            'time'    => $s->created_at->format('H:i:s'),
            'topic'   => $s->topic,
            'message' => "Sudut: {$s->angle}°",
        ]);

        $lcdLogs = LcdMessage::latest()->take(50)->get()->map(fn($l) => [
            'time'    => $l->created_at->format('H:i:s'),
            'topic'   => $l->topic,
            'message' => "\"{$l->line1}\" / \"{$l->line2}\"",
        ]);

        $allLogs = $sensorLogs->merge($servoLogs)->merge($lcdLogs)
            ->sortByDesc('time')
            ->take(100)
            ->values();

        return view('dashboard.logs', compact('allLogs'));
    }
}
