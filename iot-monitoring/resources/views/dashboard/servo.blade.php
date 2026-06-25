@extends('layouts.app')
@section('title', 'Kontrol Servo')
@section('page-title', 'Kontrol Servo')
@section('content')
<div class="row g-4">
    <div class="col-lg-5">
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title"><i class="bi bi-gear-wide-connected"></i> Kontrol Servo Motor</div>
            </div>
            <div class="panel-body">
                <div class="servo-circle mb-3">
                    <div class="servo-needle" id="servoNeedle"></div>
                    <div class="servo-center"></div>
                </div>
                <div class="text-center mb-3">
                    <span style="font-size:36px;font-weight:900;color:var(--warning);" id="servoAngleDisplay">{{ $latestServo?->angle ?? 90 }}</span>
                    <span style="font-size:20px;color:var(--text-muted);">°</span>
                </div>
                <form action="{{ route('servo.control') }}" method="POST" id="servoForm">
                    @csrf
                    <input type="hidden" name="angle" id="servoInput" value="{{ $latestServo?->angle ?? 90 }}">
                    <div class="mb-3">
                        <input type="range" min="0" max="180" value="{{ $latestServo?->angle ?? 90 }}" id="servoSlider"
                            oninput="updateServoDisplay(this.value)">
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span style="font-size:12px;color:var(--text-muted);">0°</span>
                        <span style="font-size:12px;color:var(--text-muted);">90°</span>
                        <span style="font-size:12px;color:var(--text-muted);">180°</span>
                    </div>
                    <div class="d-flex gap-2 mb-3 flex-wrap justify-content-center">
                        <button type="button" class="btn btn-sm" style="background:var(--darker);color:#fff;border:1px solid var(--border-color);" onclick="setServo(0)">0°</button>
                        <button type="button" class="btn btn-sm" style="background:var(--darker);color:#fff;border:1px solid var(--border-color);" onclick="setServo(45)">45°</button>
                        <button type="button" class="btn btn-sm" style="background:var(--darker);color:#fff;border:1px solid var(--border-color);" onclick="setServo(90)">90°</button>
                        <button type="button" class="btn btn-sm" style="background:var(--darker);color:#fff;border:1px solid var(--border-color);" onclick="setServo(135)">135°</button>
                        <button type="button" class="btn btn-sm" style="background:var(--darker);color:#fff;border:1px solid var(--border-color);" onclick="setServo(180)">180°</button>
                    </div>
                    <button type="submit" class="btn-warning-custom w-100">
                        <i class="bi bi-send me-2"></i>Kirim Perintah Servo
                    </button>
                    <div class="mt-3 text-center"><span class="stat-label">Topic: eqiww/servo/control</span></div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title"><i class="bi bi-journal-text"></i> Riwayat Kontrol Servo</div>
            </div>
            <div class="panel-body">
                <div class="log-container">
                    @forelse($servoHistory as $servo)
                    <div class="log-entry">
                        <span class="log-time">{{ $servo->created_at->format('H:i:s') }}</span>
                        <span class="log-topic">{{ $servo->topic }}</span>
                        <span class="log-msg">Sudut diatur ke <strong style="color:var(--warning);">{{ $servo->angle }}°</strong></span>
                    </div>
                    @empty
                    <div class="text-center py-4" style="color:var(--text-muted);">
                        <i class="bi bi-inbox" style="font-size:32px;"></i>
                        <p class="mt-2">Belum ada riwayat</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function updateServoDisplay(val) {
    document.getElementById('servoAngleDisplay').textContent = val;
    document.getElementById('servoInput').value = val;
    document.getElementById('servoNeedle').style.transform = 'translateX(-50%) rotate(' + (val - 90) + 'deg)';
}
function setServo(angle) {
    document.getElementById('servoSlider').value = angle;
    updateServoDisplay(angle);
}
// Init needle position
document.addEventListener('DOMContentLoaded', function() {
    updateServoDisplay({{ $latestServo?->angle ?? 90 }});
});
</script>
@endpush
@endsection
