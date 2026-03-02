<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Laporan Mengajar')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/guru.css') }}">
    @stack('styles')
</head>
<body>
    <!-- Overlay (mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    <!-- Sidebar -->
    <aside class="guru-sidebar" id="guraSidebar">
        <div class="guru-brand">
            <i class="fas fa-chalkboard-teacher"></i>
            <span>Mentor Report</span>
        </div>
        <nav class="guru-nav">
            <a href="{{ route('report.create') }}" class="guru-nav-item {{ request()->routeIs('report.create') ? 'active' : '' }}">
                <i class="fas fa-plus-circle"></i><span>Buat Laporan</span>
            </a>
            <a href="{{ route('report.history') }}" class="guru-nav-item {{ request()->routeIs('report.history') ? 'active' : '' }}">
                <i class="fas fa-history"></i><span>Riwayat Laporan</span>
            </a>
            <a href="{{ route('profile.index') }}" class="guru-nav-item {{ request()->routeIs('profile.index') ? 'active' : '' }}">
                <i class="fas fa-user-circle"></i><span>Profil</span>
            </a>
        </nav>
        <div class="guru-profile">
            <div class="guru-avatar" style="overflow:hidden;padding:0">
                @if(auth()->user()->profile_photo_path)
                    <img src="{{ Storage::url(auth()->user()->profile_photo_path) }}" style="width:100%;height:100%;object-fit:cover;border-radius:50%">
                @else
                    <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center"><i class="fas fa-user"></i></div>
                @endif
            </div>
            <div class="guru-info">
                <strong>{{ auth()->user()->name }}</strong>
                <span>Guru</span>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-icon" title="Keluar">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="guru-main">
        <!-- Mobile Top Bar -->
        <div class="guru-mobile-topbar">
            <button class="hamburger" onclick="openSidebar()" aria-label="Buka menu">
                <i class="fas fa-bars"></i>
            </button>
            <span class="page-title"><i class="fas fa-chalkboard-teacher"></i> Mentor Report</span>
        </div>

        @if(session('success'))
        <div class="alert-success-guru">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
        @endif

        @yield('content')
    </main>

    <script>
        function openSidebar()  {
            document.getElementById('guraSidebar').classList.add('open');
            document.getElementById('sidebarOverlay').classList.add('open');
        }
        function closeSidebar() {
            document.getElementById('guraSidebar').classList.remove('open');
            document.getElementById('sidebarOverlay').classList.remove('open');
        }
        // Close on escape key
        document.addEventListener('keydown', e => { if (e.key === 'Escape') closeSidebar(); });
    </script>
    @stack('scripts')
</body>
</html>
