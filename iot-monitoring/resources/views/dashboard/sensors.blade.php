@extends('layouts.app')
@section('title', 'Sensor DHT')
@section('page-title', 'Sensor DHT')
@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title"><i class="bi bi-thermometer-high"></i> Sensor Suhu</div>
            </div>
            <div class="panel-body text-center">
                <div style="font-size:72px;font-weight:900;color:var(--danger);">{{ $latestReading?->temperature ?? '--' }}</div>
                <div style="font-size:24px;color:var(--text-muted);">°C</div>
                <div class="mt-3"><span class="stat-label">Topic: eqiww/sensor/suhu</span></div>
                <div class="mt-3 d-flex justify-content-center gap-2">
                    <span style="background:rgba(231,74,59,0.15);color:var(--danger);padding:8px 16px;border-radius:8px;font-size:13px;">
                        <i class="bi bi-arrow-up me-1"></i>Max: {{ $stats->max_temp ?? '--' }}°C
                    </span>
                    <span style="background:rgba(54,185,204,0.15);color:var(--info);padding:8px 16px;border-radius:8px;font-size:13px;">
                        <i class="bi bi-arrow-down me-1"></i>Min: {{ $stats->min_temp ?? '--' }}°C
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title"><i class="bi bi-moisture"></i> Sensor Kelembapan</div>
            </div>
            <div class="panel-body text-center">
                <div style="font-size:72px;font-weight:900;color:var(--info);">{{ $latestReading?->humidity ?? '--' }}</div>
                <div style="font-size:24px;color:var(--text-muted);">%</div>
                <div class="mt-3"><span class="stat-label">Topic: eqiww/sensor/kelembapan</span></div>
                <div class="mt-3 d-flex justify-content-center gap-2">
                    <span style="background:rgba(54,185,204,0.15);color:var(--info);padding:8px 16px;border-radius:8px;font-size:13px;">
                        <i class="bi bi-arrow-up me-1"></i>Max: {{ $stats->max_humid ?? '--' }}%
                    </span>
                    <span style="background:rgba(246,194,62,0.15);color:var(--warning);padding:8px 16px;border-radius:8px;font-size:13px;">
                        <i class="bi bi-arrow-down me-1"></i>Min: {{ $stats->min_humid ?? '--' }}%
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <div class="panel-title"><i class="bi bi-clock-history"></i> Riwayat Baca Sensor</div>
    </div>
    <div class="panel-body">
        <div class="log-container" style="max-height:400px;">
            @forelse($sensorHistory as $reading)
            <div class="log-entry">
                <span class="log-time">{{ $reading->created_at->format('H:i:s') }}</span>
                <span class="log-topic">{{ $reading->topic }}</span>
                <span class="log-msg">
                    Suhu: <strong style="color:var(--danger);">{{ $reading->temperature ?? '-' }}°C</strong> |
                    Kelembapan: <strong style="color:var(--info);">{{ $reading->humidity ?? '-' }}%</strong>
                </span>
            </div>
            @empty
            <div class="text-center py-4" style="color:var(--text-muted);">
                <i class="bi bi-inbox" style="font-size:32px;"></i>
                <p class="mt-2">Belum ada data</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
