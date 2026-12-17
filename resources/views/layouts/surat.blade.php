<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Surat Izin Mahasiswa') - SIM Surat Izin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --hijau: #157347;
            --hijau-tua: #0d4f31;
            --hijau-muda: #e8f5ee;
        }

        body {
            background: linear-gradient(180deg, #e8f5ee 0, #f5f7f9 320px) no-repeat #f5f7f9;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1;
        }

        .navbar {
            background: linear-gradient(100deg, var(--hijau-tua), #198754);
            box-shadow: 0 4px 16px rgba(13, 79, 49, .25);
        }

        .navbar-brand {
            font-weight: 700;
        }

        .navbar .nav-link {
            border-radius: 999px;
            padding-inline: 1rem !important;
        }

        .navbar .nav-link.active {
            background: rgba(255, 255, 255, .18);
        }

        .card {
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 8px 28px rgba(15, 60, 40, .08);
            overflow: hidden;
        }

        .table thead th {
            white-space: nowrap;
        }

        .btn {
            border-radius: .65rem;
            font-weight: 500;
        }

        .form-control,
        .form-select,
        .input-group-text {
            border-radius: .65rem;
            border-color: #d5ddd9;
        }

        .form-control,
        .form-select {
            padding: .65rem .9rem;
        }

        .input-group-text {
            background: var(--hijau-muda);
            color: var(--hijau);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--hijau);
            box-shadow: 0 0 0 .22rem rgba(21, 115, 71, .15);
        }

        .form-label {
            font-weight: 600;
            font-size: .925rem;
        }

        .hero {
            background: linear-gradient(120deg, var(--hijau-tua), #1f9d63);
            color: #fff;
            padding: 1.75rem;
        }

        .hero-ikon {
            width: 3.5rem;
            height: 3.5rem;
            flex: none;
            border-radius: 1rem;
            background: rgba(255, 255, 255, .18);
            display: grid;
            place-items: center;
            font-size: 1.6rem;
        }

        .judul-bagian {
            display: flex;
            align-items: center;
            gap: .65rem;
            font-size: 1.05rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .nomor {
            width: 1.75rem;
            height: 1.75rem;
            border-radius: 50%;
            background: var(--hijau);
            color: #fff;
            display: grid;
            place-items: center;
            font-size: .85rem;
        }

        .pilihan {
            display: flex;
            gap: .85rem;
            height: 100%;
            padding: 1rem;
            border: 2px solid #e1e7e4;
            border-radius: .85rem;
            cursor: pointer;
            transition: .15s;
        }

        .pilihan:hover {
            border-color: #8cc7a8;
        }

        .pilihan>i {
            font-size: 1.6rem;
            color: var(--hijau);
        }

        .btn-check:checked+.pilihan {
            border-color: var(--hijau);
            background: var(--hijau-muda);
        }

        .btn-check:focus-visible+.pilihan {
            box-shadow: 0 0 0 .22rem rgba(21, 115, 71, .3);
        }

        .unggah {
            border: 2px dashed #a9cdbb;
            border-radius: .85rem;
            background: #f7fbf9;
            padding: 1.25rem;
        }

        .card.hero {
            box-shadow: 0 8px 28px rgba(13, 79, 49, .25);
        }

        .tabel-pengajuan th {
            background: var(--hijau-muda);
            color: var(--hijau-tua);
            padding: .9rem 1rem;
            font-size: .85rem;
        }

        .tabel-pengajuan td {
            padding: 1rem;
        }

        .ikon-jenis {
            width: 2.5rem;
            height: 2.5rem;
            flex: none;
            border-radius: .75rem;
            background: var(--hijau-muda);
            color: var(--hijau);
            display: grid;
            place-items: center;
        }

        /* ===== Penghalusan tampilan ===== */
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }

        .navbar { position: sticky; top: 0; z-index: 1030; padding-block: .8rem; }
        .navbar .nav-link { transition: background .2s; }
        .navbar .nav-link:hover { background: rgba(255, 255, 255, .12); }
        .navbar .badge { border-radius: 999px; }

        main h4 { font-weight: 800; letter-spacing: -.01em; }

        .card { border: 1px solid #e3ece7; box-shadow: 0 6px 24px rgba(15, 60, 40, .07); }
        .card-header { padding: 1rem 1.25rem; border-color: #e8efeb; }

        /* kartu angka di dashboard admin */
        .row > [class*="col-"] > .card.h-100 { transition: transform .2s, box-shadow .2s; }
        .row > [class*="col-"] > .card.h-100:hover { transform: translateY(-3px); box-shadow: 0 12px 30px rgba(15, 60, 40, .13); }
        .card .fs-2 { font-weight: 800 !important; color: var(--hijau-tua); }
        .card.border-primary { background: linear-gradient(135deg, #fff 55%, #e7f0ff); }
        .card.border-warning { background: linear-gradient(135deg, #fff 55%, #fff5d6); }
        .card.border-info    { background: linear-gradient(135deg, #fff 55%, #ddf6fc); }
        .card.border-success { background: linear-gradient(135deg, #fff 55%, #e1f4ea); }
        .card.border-danger  { background: linear-gradient(135deg, #fff 55%, #fde8ea); }

        /* tabel */
        .table thead th { background: var(--hijau-muda); color: var(--hijau-tua); font-size: .85rem; padding: .9rem 1rem; }
        .table tbody td { padding: .95rem 1rem; border-color: #edf2ef; }
        .table-hover tbody tr:hover > * { --bs-table-bg-state: #f4faf7; }
        .table .badge { border-radius: 999px; padding: .5em .9em; }

        /* tab filter pimpinan */
        .nav-pills { display: inline-flex; flex-wrap: wrap; gap: .25rem; padding: .35rem; background: #fff;
                     border: 1px solid #e3ece7; border-radius: 999px; }
        .nav-pills .nav-link { border-radius: 999px; font-weight: 600; }
        @media (max-width: 575px) { .nav-pills { border-radius: 1rem; } }

        .btn { transition: transform .15s, box-shadow .15s, background-color .15s; }
        .btn:hover { transform: translateY(-1px); }
        .btn-success:hover { box-shadow: 0 6px 16px rgba(21, 115, 71, .3); }
        .alert { border: 0; border-radius: .85rem; }

        @keyframes muncul { from { opacity: 0; transform: translateY(8px); } }
        main { animation: muncul .35s ease-out backwards; }
        @media (prefers-reduced-motion: reduce) { main { animation: none; } .btn, .card { transition: none !important; } }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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