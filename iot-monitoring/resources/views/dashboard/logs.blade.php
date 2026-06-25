@extends('layouts.app')
@section('title', 'Log Aktivitas')
@section('page-title', 'Log Aktivitas')
@section('content')
<div class="panel">
    <div class="panel-header">
        <div class="panel-title"><i class="bi bi-journal-text"></i> Semua Log Aktivitas</div>
        <span style="color:var(--text-muted);font-size:13px;">{{ $allLogs->count() }} entri</span>
    </div>
    <div class="panel-body">
        <div class="log-container" style="max-height:600px;">
            @forelse($allLogs as $log)
            <div class="log-entry">
                <span class="log-time">{{ $log['time'] }}</span>
                <span class="log-topic">{{ $log['topic'] }}</span>
                <span class="log-msg">{{ $log['message'] }}</span>
            </div>
            @empty
            <div class="text-center py-5" style="color:var(--text-muted);">
                <i class="bi bi-inbox" style="font-size:48px;"></i>
                <p class="mt-3">Belum ada log aktivitas</p>
                <p style="font-size:13px;">Log akan muncul ketika device IoT mengirim data</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection 
