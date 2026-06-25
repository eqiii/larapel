<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Device extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'topic_prefix',
        'status',
        'last_seen_at',
    ];

    protected function casts(): array
    {
        return [
            'last_seen_at' => 'datetime',
        ];
    }

    public function sensorReadings(): HasMany
    {
        return $this->hasMany(SensorReading::class);
    }

    public function servoStatuses(): HasMany
    {
        return $this->hasMany(ServoStatus::class);
    }

    public function lcdMessages(): HasMany
    {
        return $this->hasMany(LcdMessage::class);
    }

    // Helper: ambil reading terakhir
    public function latestReading()
    {
        return $this->sensorReadings()->latest()->first();
    }

    // Helper: ambil status servo terakhir
    public function latestServoStatus()
    {
        return $this->servoStatuses()->latest()->first();
    }

    // Helper: ambil pesan LCD terakhir
    public function latestLcdMessage()
    {
        return $this->lcdMessages()->latest()->first();
    }
}
