@extends('layouts.app') @section('title', 'Register') @section('content') <style>
    .auth-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #0f1729 0%, #1a1a2e 50%, #16213e 100%);
    }

    .auth-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 20px;
        padding: 40px;
        width: 100%;
        max-width: 440px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
    }

    .auth-logo {
        text-align: center;
        margin-bottom: 30px;
    }

    .auth-logo i {
        font-size: 48px;
        color: var(--primary);
        display: block;
        margin-bottom: 10px;
    }

    .auth-logo h3 {
        color: #fff;
        font-weight: 700;
        margin: 0;
    }

    .auth-logo p {
        color: var(--text-muted);
        font-size: 14px;
        margin-top: 5px;
    }

    .form-floating>.form-control {
        background: var(--darker);
        border: 1px solid var(--border-color);
        color: #fff;
        border-radius: 12px;
        height: 52px;
    }

    .form-floating>.form-control:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(78, 115, 223, 0.2);
    }

    .form-floating>label {
        color: var(--text-muted);
    }

    .btn-auth {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        border: none;
        border-radius: 12px;
        padding: 12px;
        font-weight: 600;
        font-size: 16px;
        color: #fff;
        width: 100%;
        transition: all 0.3s;
    }

    .btn-auth:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(78, 115, 223, 0.4);
        color: #fff;
    }
</style>
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-logo"> <i class="bi bi-person-plus"></i>
            <h3>Daftar Akun</h3>
            <p>Buat akun baru untuk monitoring IoT</p>
        </div>
        @if ($errors->any())
            <div class="alert alert-danger"
                style="background:rgba(231,74,59,0.15);border:1px solid var(--danger);color:var(--danger);border-radius:12px;font-size:14px;">
                @foreach ($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif
        <form action="{{ route('register') }}" method="POST"> @csrf <div class="mb-3">
                <div class="form-floating"> <input type="text" class="form-control" id="name" name="name"
                        placeholder="Nama" value="{{ old('name') }}" required> <label for="name"><i
                            class="bi bi-person me-1"></i> Nama Lengkap</label> </div>
            </div>
            <div class="mb-3">
                <div class="form-floating"> <input type="email" class="form-control" id="email" name="email"
                        placeholder="Email" value="{{ old('email') }}" required> <label for="email"><i
                            class="bi bi-envelope me-1"></i> Email</label> </div>
            </div>
            <div class="mb-3">
                <div class="form-floating"> <input type="password" class="form-control" id="password" name="password"
                        placeholder="Password" required> <label for="password"><i class="bi bi-lock me-1"></i>
                        Password</label> </div>
            </div>
            <div class="mb-4">
                <div class="form-floating"> <input type="password" class="form-control" id="password_confirmation"
                        name="password_confirmation" placeholder="Konfirmasi" required> <label
                        for="password_confirmation"><i class="bi bi-lock-fill me-1"></i> Konfirmasi Password</label>
                </div>
            </div> <button type="submit" class="btn-auth"> <i class="bi bi-person-plus me-2"></i> Daftar </button>
        </form>
        <div class="text-center mt-3" style="color:var(--text-muted);font-size:14px;"> Sudah punya akun? <a
                href="{{ route('login') }}" style="color:var(--primary);text-decoration:none;font-weight:600;">Login
                disini</a> </div>
    </div>
</div> @endsection
