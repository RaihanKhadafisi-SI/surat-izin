<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - SIM Surat Izin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --hijau: #198754; --hijau-tua: #0d4a2f; --kuning: #f4c95d; --latar: #f3f7f5; }
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; background: var(--latar); min-height: 100vh; }
        .halaman { min-height: 100vh; display: grid; grid-template-columns: 1.1fr 1fr; }

        .panel { background: linear-gradient(155deg, var(--hijau) 0%, var(--hijau-tua) 100%); color: #fff;
                 padding: 3rem 4rem; display: flex; flex-direction: column; justify-content: space-between; gap: 2rem; }
        .merek { font-weight: 800; font-size: 1.35rem; }
        .panel h1 { font-weight: 800; font-size: 2.4rem; line-height: 1.25; max-width: 15ch; }

        /* alur pengajuan surat */
        .alur { list-style: none; padding: 0; margin: 2rem 0 0; }
        .alur li { display: flex; gap: 1rem; position: relative; padding-bottom: 1.5rem; }
        .alur li:not(:last-child)::before { content: ""; position: absolute; left: 21px; top: 44px; bottom: 0;
                 border-left: 2px dashed rgba(255,255,255,.4); }
        .alur i { width: 44px; height: 44px; flex: none; border-radius: 50%; display: grid; place-items: center;
                 background: rgba(255,255,255,.15); font-size: 1.15rem; }
        .alur li:last-child i { background: var(--kuning); color: var(--hijau-tua); }
        .alur strong { display: block; }
        .alur span { color: rgba(255,255,255,.75); font-size: .9rem; }

        .sisi-form { display: flex; align-items: center; justify-content: center; padding: 2rem; }
        .kotak { width: 100%; max-width: 400px; }
        .kotak h2 { font-weight: 800; }
        .form-control, .input-group-text, .btn-mata { border-color: #d5e0da; padding: .75rem 1rem; }
        .input-group-text, .btn-mata { background: #fff; color: var(--hijau); border: 1px solid #d5e0da; }
        .form-control:focus { border-color: var(--hijau); box-shadow: 0 0 0 .2rem rgba(25,135,84,.18); }
        .form-check-input:checked { background-color: var(--hijau); border-color: var(--hijau); }
        .btn-masuk { background: var(--hijau); color: #fff; font-weight: 700; padding: .8rem; }
        .btn-masuk:hover, .btn-masuk:focus-visible { background: var(--hijau-tua); color: #fff; }
        a { color: var(--hijau); }

        @media (max-width: 860px) {
            .halaman { grid-template-columns: 1fr; grid-template-rows: auto 1fr; }
            .panel { padding: 1.5rem; }
            .panel-isi, .panel small { display: none; }
        }
    </style>
</head>
<body>
<div class="halaman">
    <aside class="panel">
        <div class="merek"><i class="bi bi-envelope-paper me-2"></i>SIM Surat Izin</div>

        <div class="panel-isi">
            <h1>Urus surat izin tanpa bolak-balik ke prodi.</h1>
            <ol class="alur">
                <li><i class="bi bi-send"></i><div><strong>Ajukan</strong><span>Mahasiswa mengisi izin kegiatan atau observasi</span></div></li>
                <li><i class="bi bi-clipboard-check"></i><div><strong>Verifikasi</strong><span>Admin Prodi memeriksa berkas</span></div></li>
                <li><i class="bi bi-patch-check-fill"></i><div><strong>Disetujui</strong><span>Pimpinan menyetujui, surat PDF siap diunduh</span></div></li>
            </ol>
        </div>

        <small>UIN Mahmud Yunus Batusangkar</small>
    </aside>

    <main class="sisi-form">
        <div class="kotak">
            <h2 class="mb-1">Selamat datang</h2>
            <p class="text-secondary mb-4">Masuk dengan akun Anda untuk melanjutkan.</p>

            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <label for="email" class="form-label fw-medium">Email</label>
                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           class="form-control" placeholder="nama@email.com"
                           required autofocus autocomplete="username">
                </div>

                <label for="password" class="form-label fw-medium">Kata sandi</label>
                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" id="password" name="password" class="form-control"
                           placeholder="Masukkan kata sandi" required autocomplete="current-password">
                    <button type="button" class="btn btn-mata" id="lihat" aria-label="Tampilkan kata sandi">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}">Lupa kata sandi?</a>
                    @endif
                </div>

                <button type="submit" class="btn btn-masuk w-100">Masuk</button>
            </form>

            @if (Route::has('register'))
                <p class="text-center mt-4 mb-0">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
            @endif
        </div>
    </main>
</div>

<script>
    document.getElementById('lihat').addEventListener('click', function () {
        const input = document.getElementById('password');
        const tampil = input.type === 'password';
        input.type = tampil ? 'text' : 'password';
        this.querySelector('i').className = tampil ? 'bi bi-eye-slash' : 'bi bi-eye';
        this.setAttribute('aria-label', tampil ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });
</script>
</body>
</html>