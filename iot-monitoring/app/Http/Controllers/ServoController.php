<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\ServoStatus;
use App\Services\MqttService;
use Illuminate\Http\Request;

class ServoController extends Controller
{
    public function index()
    {
        $servoDevice = Device::where('topic_prefix', 'eqiww/servo')->first();
        $latestServo = $servoDevice?->latestServoStatus();

        $servoHistory = ServoStatus::where('device_id', $servoDevice?->id ?? 0)
            ->latest()
            ->take(30)
            ->get();

        return view('dashboard.servo', compact('latestServo', 'servoHistory'));
    }

    public function control(Request $request, MqttService $mqttService)
    {
        $validated = $request->validate([
            'angle' => 'required|integer|min:0|max:180',
        ]);

        // Kirim ke MQTT
        $success = $mqttService->sendServoCommand($validated['angle']);

        // Simpan ke database
        $device = Device::where('topic_prefix', 'eqiww/servo')->first();
        if ($device) {
            ServoStatus::create([
                'device_id' => $device->id,
                'angle'     => $validated['angle'],
                'topic'     => config('mqtt.topics.servo_control'),
            ]);
        }

        if ($success) {
            return back()->with('success', 'Sudut servo berhasil diubah!');
        }

        return back()->with('error', 'Gagal mengirim perintah ke servo.');
    }
}

    