@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('content')
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(231,74,59,0.15);color:var(--danger);"><i class="bi bi-thermometer-high"></i></div>
            <div class="stat-label">Suhu</div>
            <div class="stat-value">{{ $latestReading?->temperature ?? '--' }}<span class="unit">°C</span></div>
            <div class="stat-update">Update: {{ $latestReading?->created_at?->format('H:i:s') ?? '-' }}</div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(54,185,204,0.15);color:var(--info);"><i class="bi bi-moisture"></i></div>
            <div class="stat-label">Kelembapan</div>
            <div class="stat-value">{{ $latestReading?->humidity ?? '--' }}<span class="unit">%</span></div>
            <div class="stat-update">Update: {{ $latestReading?->created_at?->format('H:i:s') ?? '-' }}</div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(246,194,62,0.15);color:var(--warning);"><i class="bi bi-gear-wide-connected"></i></div>
            <div class="stat-label">Posisi Servo</div>
            <div class="stat-value">{{ $latestServo?->angle ?? '--' }}<span class="unit">°</span></div>
            <div class="stat-update">Update: {{ $latestServo?->created_at?->format('H:i:s') ?? '-' }}</div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(28,200,138,0.15);color:var(--success);"><i class="bi bi-wifi"></i></div>
            <div class="stat-label">Status Device</div>
            <div class="stat-value" style="font-size:24px;color:var(--success);">
                {{ $devices->first()?->status ?? 'Offline' }}
            </div>
            <div class="stat-update">Update: {{ $devices->first()?->last_seen_at?->format('H:i:s') ?? '-' }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title"><i class="bi bi-clock-history"></i> Riwayat Sensor Terbaru</div>
            </div>
            <div class="panel-body">
                <div class="log-container">
                    @forelse($sensorHistory as $reading)
                    <div class="log-entry">
                        <span class="log-time">{{ $reading->created_at->format('H:i:s') }}</span>
                        <span class="log-topic">{{ $reading->topic }}</span>
                        <span class="log-msg">Suhu: <strong style="color:var(--danger);">{{ $reading->temperature }}°C</strong> | Kelembapan: <strong style="color:var(--info);">{{ $reading->humidity }}%</strong></span>
                    </div>
                    @empty
                    <div class="text-center py-4" style="color:var(--text-muted);">
                        <i class="bi bi-inbox" style="font-size:32px;"></i>
                        <p class="mt-2">Belum ada data sensor</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title"><i class="bi bi-info-circle"></i> Info Device</div>
            </div>
            <div class="panel-body">
                @foreach($devices as $device)
                <div class="device-card mb-3 d-flex align-items-center gap-3">
                    <div style="width:44px;height:44px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px;
                        background:{{ $device->type == 'sensor' ? 'rgba(231,74,59,0.15)' : ($device->type == 'actuator' ? 'rgba(246,194,62,0.15)' : 'rgba(28,200,138,0.15)') }};
                        color:{{ $device->type == 'sensor' ? 'var(--danger)' : ($device->type == 'actuator' ? 'var(--warning)' : 'var(--success)') }};">
                        <i class="bi bi-{{ $device->type == 'sensor' ? 'thermometer-half' : ($device->type == 'actuator' ? 'gear' : 'display') }}"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h6 style="color:#fff;font-weight:700;margin:0;font-size:14px;">{{ $device->name }}</h6>
                        <p style="color:var(--text-muted);margin:0;font-size:12px;">{{ $device->topic_prefix }}</p>
                    </div>
                    <span class="badge-{{ $device->status }}">{{ ucfirst($device->status) }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
