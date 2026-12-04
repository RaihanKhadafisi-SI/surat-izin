<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Surat Izin Mahasiswa') - SIM Surat Izin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .navbar-brand { font-weight: 700; }
        .card { border: 0; box-shadow: 0 1px 4px rgba(0, 0, 0, .08); }
        .table thead th { white-space: nowrap; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="bi bi-envelope-paper"></i> SIM Surat Izin
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuUtama">
                <ul class="navbar-nav me-auto">
                    @if (auth()->user()->isMahasiswa())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('mahasiswa.pengajuan.index') ? 'active' : '' }}"
                               href="{{ route('mahasiswa.pengajuan.index') }}">Pengajuan Saya</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('mahasiswa.pengajuan.create') ? 'active' : '' }}"
                               href="{{ route('mahasiswa.pengajuan.create') }}">Buat Pengajuan</a>
                        </li>
                    @elseif (auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                               href="{{ route('admin.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.pengajuan.*') ? 'active' : '' }}"
                               href="{{ route('admin.pengajuan.index') }}">Rekap Pengajuan</a>
                        </li>
                    @elseif (auth()->user()->isPimpinan())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pimpinan.pengajuan.*') ? 'active' : '' }}"
                               href="{{ route('pimpinan.pengajuan.index') }}">Persetujuan</a>
                        </li>
                    @endif
                </ul>

                <div class="d-flex align-items-center text-white">
                    <span class="me-3 small">
                        <i class="bi bi-person-circle"></i>
                        {{ auth()->user()->name }}
                        <span class="badge bg-light text-success ms-1">{{ ucfirst(auth()->user()->role) }}</span>
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-light">Keluar</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="text-center text-muted small pb-4">
        &copy; {{ date('Y') }} SIM Surat Izin Kegiatan dan Observasi Mahasiswa
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>