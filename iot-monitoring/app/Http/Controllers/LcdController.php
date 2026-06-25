<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\LcdMessage;
use App\Services\MqttService;
use Illuminate\Http\Request;

class LcdController extends Controller
{
    public function index()
    {
        $lcdDevice = Device::where('topic_prefix', 'eqiww/lcd')->first();
        $latestLcd = $lcdDevice?->latestLcdMessage();

        $lcdHistory = LcdMessage::where('device_id', $lcdDevice?->id ?? 0)
            ->latest()
            ->take(30)
            ->get();

        return view('dashboard.lcd', compact('latestLcd', 'lcdHistory'));
    }

    public function send(Request $request, MqttService $mqttService)
    {
        $validated = $request->validate([
            'line1' => 'required|string|max:16',
            'line2' => 'required|string|max:16',
        ]);

        // Kirim ke MQTT
        $success = $mqttService->sendLcdMessage($validated['line1'], $validated['line2']);

        // Simpan ke database
        $device = Device::where('topic_prefix', 'eqiww/lcd')->first();
        if ($device) {
            LcdMessage::create([
                'device_id' => $device->id,
                'line1'     => substr($validated['line1'], 0, 16),
                'line2'     => substr($validated['line2'], 0, 16),
                'topic'     => config('mqtt.topics.lcd_message'),
            ]);
        }

        if ($success) {
            return back()->with('success', 'Pesan LCD berhasil dikirim!');
        }

        return back()->with('error', 'Gagal mengirim pesan LCD.');
    }
}
