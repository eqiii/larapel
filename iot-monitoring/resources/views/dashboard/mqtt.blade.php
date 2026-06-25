@extends('layouts.app')
@section('title', 'Status Device')
@section('page-title', 'Status Device')
@section('content')
<div class="row g-4">
    @foreach($devices as $device)
    <div class="col-md-4">
        <div class="panel">
            <div class="panel-body text-center" style="padding:30px;">
                <div style="width:70px;height:70px;border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:32px;margin:0 auto 15px;
                    background:{{ $device->type == 'sensor' ? 'rgba(231,74,59,0.15)' : ($device->type == 'actuator' ? 'rgba(246,194,62,0.15)' : 'rgba(28,200,138,0.15)') }};
                    color:{{ $device->type == 'sensor' ? 'var(--danger)' : ($device->type == 'actuator' ? 'var(--warning)' : 'var(--success)') }};">
                    <i class="bi bi-{{ $device->type == 'sensor' ? 'thermometer-half' : ($device->type == 'actuator' ? 'gear-wide-connected' : 'display') }}"></i>
                </div>
                <h5 style="color:#fff;font-weight:700;">{{ $device->name }}</h5>
                <p style="color:var(--text-muted);font-size:13px;">{{ $device->topic_prefix }}</p>
                <span class="badge-{{ $device->status }}">● {{ ucfirst($device->status) }}</span>
                <div class="mt-3" style="font-size:12px;color:var(--text-muted);">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Terakhir terlihat:</span>
                        <span style="color:#fff;">{{ $device->last_seen_at?->format('H:i:s') ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="panel mt-4">
    <div class="panel-header">
        <div class="panel-title"><i class="bi bi-broadcast"></i> Koneksi MQTT</div>
    </div>
    <div class="panel-body">
        <div class="row g-3">
            <div class="col-md-3">
                <div class="stat-label">Broker</div>
                <div style="color:#fff;font-weight:600;">{{ config('mqtt.host') }}</div>
            </div>
            <div class="col-md-2">
                <div class="stat-label">Port</div>
                <div style="color:#fff;font-weight:600;">{{ config('mqtt.port') }}</div>
            </div>
            <div class="col-md-3">
                <div class="stat-label">Client ID</div>
                <div style="color:#fff;font-weight:600;font-family:monospace;">{{ config('mqtt.client_id') }}</div>
            </div>
            <div class="col-md-2">
                <div class="stat-label">Status</div>
                <div style="color:var(--success);font-weight:600;">● Connected</div>
            </div>
        </div>
    </div>
</div>
@endsection
