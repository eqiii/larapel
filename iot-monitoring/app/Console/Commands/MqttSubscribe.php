<?php

namespace App\Console\Commands;

use App\Services\MqttService;
use Illuminate\Console\Command;
use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;

class MqttSubscribe extends Command
{
    protected $signature = 'mqtt:subscribe';
    protected $description = 'Subscribe ke MQTT broker dan simpan data ke database';

    public function handle(): int
    {
        $config = config('mqtt');

        $this->info('🔌 Menghubungkan ke MQTT Broker...');
        $this->info("   Host: {$config['host']}:{$config['port']}");

        $mqtt = new MqttClient(
            $config['host'],
            (int) $config['port'],
            $config['client_id']
        );

        $connectionSettings = (new ConnectionSettings())
            ->setUsername($config['username'])
            ->setPassword($config['password'])
            ->setConnectTimeout(10)
            ->setKeepAliveInterval(60);

        try {
            $mqtt->connect($connectionSettings, true);
            $this->info('✅ Terhubung ke broker MQTT!');
        } catch (\Exception $e) {
            $this->error('❌ Gagal terhubung: ' . $e->getMessage());
            return self::FAILURE;
        }

        $mqttService = app(MqttService::class);

        // Subscribe ke semua topic sensor
        $topics = $config['topics'];

        // --- Sensor Suhu ---
        $mqtt->subscribe($topics['sensor_suhu'], function (string $topic, string $message) use ($mqttService) {
            $this->info("📥 [{$topic}] {$message}");
            $mqttService->saveSensorReading($topic, $message);
        }, 0);

        // --- Sensor Kelembapan ---
        $mqtt->subscribe($topics['sensor_humid'], function (string $topic, string $message) use ($mqttService) {
            $this->info("📥 [{$topic}] {$message}");
            $mqttService->saveSensorReading($topic, $message);
        }, 0);

        // --- Device Status ---
        $mqtt->subscribe($topics['device_status'], function (string $topic, string $message) use ($mqttService) {
            $this->info("📥 [{$topic}] {$message}");
            $mqttService->saveDeviceStatus($topic, $message);
        }, 0);

        // --- Servo Status ---
        $mqtt->subscribe($topics['servo_status'], function (string $topic, string $message) use ($mqttService) {
            $this->info("📥 [{$topic}] {$message}");
            $mqttService->saveServoStatus($topic, $message);
        }, 0);

        $this->info('📡 Listening untuk semua topic...');
        $this->info('   Tekan Ctrl+C untuk berhenti.');
        $this->newLine();

        // Loop untuk mendengarkan pesan
        $mqtt->loop(true);

        return self::SUCCESS;
    }
}
