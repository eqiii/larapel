<?php

namespace App\Services;

use App\Models\Device;
use App\Models\LcdMessage;
use App\Models\SensorReading;
use App\Models\ServoStatus;
use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;

class MqttService
{
    protected MqttClient $mqtt;
    protected array $config;

    public function __construct()
    {
        $this->config = config('mqtt');
    }

    /**
     * Koneksi ke MQTT Broker
     */
    public function connect(): MqttClient
    {
        $this->mqtt = new MqttClient(
            $this->config['host'],
            (int) $this->config['port'],
            $this->config['client_id']
        );

        $connectionSettings = (new ConnectionSettings())
            ->setUsername($this->config['username'])
            ->setPassword($this->config['password'])
            ->setConnectTimeout(10)
            ->setKeepAliveInterval(60);

        $this->mqtt->connect($connectionSettings, true);

        return $this->mqtt;
    }

    /**
     * Publish pesan ke topic MQTT
     */
    public function publish(string $topic, string $message): bool
    {
        try {
            $this->connect();
            $this->mqtt->publish($topic, $message, 0);
            $this->mqtt->disconnect();
            return true;
        } catch (\Exception $e) {
            report($e);
            return false;
        }
    }

    /**
     * Simpan data sensor ke database
     */
    public function saveSensorReading(string $topic, string $payload): void
    {
        $device = Device::where('topic_prefix', 'eqiww/sensor')->first();
        if (!$device) return;

        $isSuhu = str_contains($topic, 'suhu');

        // Cari reading terakhir untuk update (jika ada dalam 5 detik terakhir)
        $latest = SensorReading::where('device_id', $device->id)
            ->latest()
            ->first();

        if ($latest && $latest->created_at->diffInSeconds(now()) < 5) {
            // Update reading yang sama
            if ($isSuhu) {
                $latest->update(['temperature' => floatval($payload)]);
            } else {
                $latest->update(['humidity' => floatval($payload)]);
            }
        } else {
            // Buat reading baru
            SensorReading::create([
                'device_id'   => $device->id,
                'temperature' => $isSuhu ? floatval($payload) : null,
                'humidity'    => !$isSuhu ? floatval($payload) : null,
                'topic'       => $topic,
            ]);
        }

        // Update last seen device
        $device->update([
            'status'       => 'online',
            'last_seen_at' => now(),
        ]);
    }

    /**
     * Simpan status device
     */
    public function saveDeviceStatus(string $topic, string $payload): void
    {
        $device = Device::where('topic_prefix', 'like', '%' . explode('/', $topic)[1] . '%')->first();

        if ($device) {
            $device->update([
                'status'       => $payload,
                'last_seen_at' => now(),
            ]);
        }
    }

    /**
     * Simpan status servo
     */
    public function saveServoStatus(string $topic, string $payload): void
    {
        $device = Device::where('topic_prefix', 'eqiww/servo')->first();
        if (!$device) return;

        ServoStatus::create([
            'device_id' => $device->id,
            'angle'     => intval($payload),
            'topic'     => $topic,
        ]);

        $device->update([
            'status'       => 'online',
            'last_seen_at' => now(),
        ]);
    }

    /**
     * Kirim perintah servo via MQTT
     */
    public function sendServoCommand(int $angle): bool
    {
        $topic = $this->config['topics']['servo_control'];
        return $this->publish($topic, (string) $angle);
    }

    /**
     * Kirim pesan LCD via MQTT
     */
    public function sendLcdMessage(string $line1, string $line2): bool
    {
        $topic = $this->config['topics']['lcd_message'];
        $message = json_encode([
            'line1' => substr($line1, 0, 16),
            'line2' => substr($line2, 0, 16),
        ]);
        return $this->publish($topic, $message);
    }
}
