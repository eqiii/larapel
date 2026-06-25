@extends('layouts.app')
@section('title', 'Pesan LCD')
@section('page-title', 'Pesan LCD')
@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title"><i class="bi bi-display"></i> LCD Display (16x2)</div>
            </div>
            <div class="panel-body">
                <div class="lcd-display mb-4">
                    <div class="lcd-line" id="lcdLine1">{{ $latestLcd?->line1 ?? 'Selamat Datang!' }}</div>
                    <div class="lcd-line" id="lcdLine2">{{ $latestLcd?->line2 ?? 'IoT Monitoring' }}</div>
                </div>
                <form action="{{ route('lcd.send') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="stat-label d-block mb-2">BARIS 1 (Maks 16 karakter)</label>
                        <input type="text" class="form-control form-control-dark" name="line1" id="lcdInput1"
                            maxlength="16" value="{{ $latestLcd?->line1 ?? 'Selamat Datang!' }}"
                            oninput="document.getElementById('lcdLine1').textContent = this.value || ' '">
                    </div>
                    <div class="mb-3">
                        <label class="stat-label d-block mb-2">BARIS 2 (Maks 16 karakter)</label>
                        <input type="text" class="form-control form-control-dark" name="line2" id="lcdInput2"
                            maxlength="16" value="{{ $latestLcd?->line2 ?? 'IoT Monitoring' }}"
                            oninput="document.getElementById('lcdLine2').textContent = this.value || ' '">
                    </div>
                    <button type="submit" class="btn-success-custom w-100">
                        <i class="bi bi-send me-2"></i>Kirim Pesan ke LCD
                    </button>
                    <div class="mt-3 text-center"><span class="stat-label">Topic: eqiww/lcd/message</span></div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="panel">
            <div class="panel-header">
                <div class="panel-title"><i class="bi bi-clock-history"></i> Riwayat Pesan LCD</div>
            </div>
            <div class="panel-body">
                <div class="log-container">
                    @forelse($lcdHistory as $lcd)
                    <div class="log-entry">
                        <span class="log-time">{{ $lcd->created_at->format('H:i:s') }}</span>
                        <span class="log-topic">{{ $lcd->topic }}</span>
                        <span class="log-msg">"{{ $lcd->line1 }}" / "{{ $lcd->line2 }}"</span>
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
@endsection
