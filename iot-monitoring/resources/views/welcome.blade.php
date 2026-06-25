<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'IoT Monitoring') - {{ config('app.name') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #4e73df;
            --primary-dark: #3a5bc7;
            --success: #1cc88a;
            --info: #36b9cc;
            --warning: #f6c23e;
            --danger: #e74a3b;
            --dark: #1a1a2e;
            --darker: #16213e;
            --card-bg: #1e2a4a;
            --sidebar-bg: #0f1729;
            --text-muted: #858796;
            --border-color: #2d3a5c;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--dark);
            color: #e0e0e0;
            margin: 0;
            min-height: 100vh;
        }
        /* SIDEBAR */
        .sidebar {
            position: fixed; left: 0; top: 0;
            width: 260px; height: 100vh;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--border-color);
            z-index: 1000; overflow-y: auto;
        }
        .sidebar-brand {
            padding: 20px; border-bottom: 1px solid var(--border-color);
            display: flex; align-items: center; gap: 12px;
        }
        .sidebar-brand i { font-size: 28px; color: var(--primary); }
        .sidebar-brand span { font-weight: 700; color: #fff; font-size: 16px; }
        .sidebar-menu { padding: 15px 0; }
        .menu-label {
            padding: 10px 20px 5px; font-size: 11px;
            text-transform: uppercase; letter-spacing: 1.5px;
            color: var(--text-muted); font-weight: 600;
        }
        .menu-item {
            display: flex; align-items: center; gap: 12px;
            padding: 12px 20px; color: var(--text-muted);
            text-decoration: none; transition: all 0.2s;
            border-left: 3px solid transparent; font-size: 14px;
        }
        .menu-item:hover { color: #fff; background: rgba(78,115,223,0.1); }
        .menu-item.active {
            color: #fff; background: rgba(78,115,223,0.15);
            border-left-color: var(--primary);
        }
        .menu-item i { font-size: 18px; width: 24px; text-align: center; }
        /* MAIN */
        .main-content { margin-left: 260px; min-height: 100vh; }
        .topbar {
            background: var(--sidebar-bg); border-bottom: 1px solid var(--border-color);
            padding: 15px 30px; display: flex; align-items: center;
            justify-content: space-between; position: sticky; top: 0; z-index: 100;
        }
        .topbar-title { font-weight: 700; font-size: 20px; color: #fff; }
        .user-badge {
            display: flex; align-items: center; gap: 10px;
            padding: 6px 12px; background: var(--card-bg);
            border-radius: 12px; border: 1px solid var(--border-color);
        }
        .user-avatar {
            width: 32px; height: 32px; border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--info));
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 14px; color: #fff;
        }
        .user-name { font-size: 14px; font-weight: 600; color: #fff; }
        .content-area { padding: 25px 30px; }
        /* CARDS */
        .stat-card {
            background: var(--card-bg); border: 1px solid var(--border-color);
            border-radius: 16px; padding: 24px; transition: all 0.3s;
        }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 12px 40px rgba(0,0,0,0.3); }
        .stat-icon {
            width: 48px; height: 48px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; margin-bottom: 15px;
        }
        .stat-label {
            font-size: 12px; text-transform: uppercase;
            letter-spacing: 1px; color: var(--text-muted);
            font-weight: 600; margin-bottom: 5px;
        }
        .stat-value { font-size: 32px; font-weight: 800; color: #fff; line-height: 1; }
        .stat-value .unit { font-size: 16px; font-weight: 500; color: var(--text-muted); margin-left: 4px; }
        .stat-update { font-size: 11px; color: var(--text-muted); margin-top: 8px; }
        /* PANEL */
        .panel {
            background: var(--card-bg); border: 1px solid var(--border-color);
            border-radius: 16px; overflow: hidden; margin-bottom: 25px;
        }
        .panel-header {
            padding: 18px 24px; border-bottom: 1px solid var(--border-color);
            display: flex; align-items: center; justify-content: space-between;
        }
        .panel-title { font-weight: 700; font-size: 16px; color: #fff; display: flex; align-items: center; gap: 10px; }
        .panel-title i { color: var(--primary); }
        .panel-body { padding: 24px; }
        /* LOG */
        .log-container {
            max-height: 300px; overflow-y: auto;
            background: var(--darker); border-radius: 12px;
            padding: 16px; border: 1px solid var(--border-color);
        }
        .log-entry {
            padding: 8px 0; border-bottom: 1px solid rgba(45,58,92,0.5);
            font-size: 13px; display: flex; gap: 10px;
        }
        .log-entry:last-child { border-bottom: none; }
        .log-time { color: var(--text-muted); font-family: monospace; font-size: 11px; min-width: 70px; }
        .log-topic { color: var(--info); font-family: monospace; font-size: 11px; min-width: 180px; }
        .log-msg { color: #ccc; word-break: break-all; }
        /* DEVICE */
        .device-card {
            background: var(--darker); border: 1px solid var(--border-color);
            border-radius: 12px; padding: 20px; transition: all 0.3s;
        }
        .device-card:hover { border-color: var(--primary); }
        .badge-online { background: rgba(28,200,138,0.15); color: var(--success); padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .badge-offline { background: rgba(231,74,59,0.15); color: var(--danger); padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        /* FORM */
        .form-control-dark {
            background: var(--darker); border: 1px solid var(--border-color);
            color: #fff; border-radius: 10px; padding: 10px 16px;
        }
        .form-control-dark:focus {
            border-color: var(--primary); box-shadow: 0 0 0 3px rgba(78,115,223,0.2);
            background: var(--darker); color: #fff;
        }
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none; border-radius: 10px; padding: 10px 24px;
            color: #fff; font-weight: 700; transition: all 0.3s;
        }
        .btn-primary-custom:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(78,115,223,0.4); color: #fff; }
        .btn-warning-custom {
            background: linear-gradient(135deg, var(--warning), #e0a800);
            border: none; border-radius: 10px; padding: 10px 24px;
            color: #000; font-weight: 700; transition: all 0.3s;
        }
        .btn-warning-custom:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(246,194,62,0.3); color: #000; }
        .btn-success-custom {
            background: linear-gradient(135deg, var(--success), #17a673);
            border: none; border-radius: 10px; padding: 10px 24px;
            color: #fff; font-weight: 700; transition: all 0.3s;
        }
        .btn-success-custom:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(28,200,138,0.3); color: #fff; }
        /* TOPIC */
        .topic-item {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 14px; background: var(--darker);
            border-radius: 8px; margin-bottom: 8px;
            font-family: monospace; font-size: 13px;
            color: var(--info); border: 1px solid var(--border-color);
        }
        /* LCD */
        .lcd-display {
            background: #1a3a1a; border: 3px solid #2a5a2a;
            border-radius: 12px; padding: 20px 24px;
            font-family: 'Courier New', monospace;
            box-shadow: inset 0 2px 10px rgba(0,0,0,0.5);
        }
        .lcd-line { color: #7fff7f; font-size: 18px; letter-spacing: 3px; text-shadow: 0 0 10px rgba(127,255,127,0.5); min-height: 24px; }
        /* SERVO */
        .servo-circle {
            width: 180px; height: 180px; border-radius: 50%;
            border: 4px solid var(--border-color); position: relative;
            display: flex; align-items: center; justify-content: center; margin: 0 auto;
        }
        .servo-needle {
            width: 4px; height: 70px;
            background: linear-gradient(to top, var(--warning), transparent);
            position: absolute; bottom: 50%; left: 50%;
            transform-origin: bottom center;
            transform: translateX(-50%) rotate(0deg);
            transition: transform 0.5s ease; border-radius: 2px;
        }
        .servo-center { width: 16px; height: 16px; background: var(--warning); border-radius: 50%; position: absolute; z-index: 2; }
        input[type="range"] {
            width: 100%; -webkit-appearance: none; height: 8px;
            border-radius: 4px; background: var(--darker); outline: none;
        }
        input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none; width: 24px; height: 24px;
            border-radius: 50%; background: var(--warning); cursor: pointer;
        }
        /* RESPONSIVE */
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); transition: transform 0.3s; }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .content-area { padding: 20px 15px; }
        }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--darker); }
        ::-webkit-scrollbar-thumb { background: var(--border-color); border-radius: 3px; }
    </style>
    @stack('styles')
</head>
<body>
    @auth
    <!-- SIDEBAR -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <i class="bi bi-cpu"></i>
            <span>IoT Monitor</span>
        </div>
        <div class="sidebar-menu">
            <div class="menu-label">Main</div>
            <a class="menu-item {{ request()->is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>
            <a class="menu-item {{ request()->is('dashboard/sensors') ? 'active' : '' }}" href="{{ route('dashboard.sensors') }}">
                <i class="bi bi-thermometer-half"></i> Sensor DHT
            </a>
            <div class="menu-label">Kontrol</div>
            <a class="menu-item {{ request()->is('dashboard/servo') ? 'active' : '' }}" href="{{ route('dashboard.servo') }}">
                <i class="bi bi-gear-wide-connected"></i> Kontrol Servo
            </a>
            <a class="menu-item {{ request()->is('dashboard/lcd') ? 'active' : '' }}" href="{{ route('dashboard.lcd') }}">
                <i class="bi bi-display"></i> Pesan LCD
            </a>
            <div class="menu-label">Info</div>
            <a class="menu-item {{ request()->is('dashboard/devices') ? 'active' : '' }}" href="{{ route('dashboard.devices') }}">
                <i class="bi bi-hdd-stack"></i> Status Device
            </a>
            <a class="menu-item {{ request()->is('dashboard/mqtt') ? 'active' : '' }}" href="{{ route('dashboard.mqtt') }}">
                <i class="bi bi-broadcast"></i> MQTT Topics
            </a>
            <a class="menu-item {{ request()->is('dashboard/logs') ? 'active' : '' }}" href="{{ route('dashboard.logs') }}">
                <i class="bi bi-journal-text"></i> Log Aktivitas
            </a>
            <div class="menu-label">Akun</div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="menu-item w-100 border-0" style="background:none;cursor:pointer;">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </nav>

    <!-- MAIN -->
    <div class="main-content">
        <div class="topbar">
            <span class="topbar-title">@yield('page-title', 'Dashboard')</span>
            <div class="d-flex align-items-center gap-3">
                <div class="user-badge">
                    <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                    <span class="user-name">{{ Auth::user()->name }}</span>
                </div>
            </div>
        </div>
        <div class="content-area">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" style="background:rgba(28,200,138,0.15);border:1px solid var(--success);color:var(--success);border-radius:12px;">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" style="background:rgba(231,74,59,0.15);border:1px solid var(--danger);color:var(--danger);border-radius:12px;">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </div>
    </div>
    @endauth

    @guest
        @yield('content')
    @endguest

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
