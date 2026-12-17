<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - SIM Surat Izin</title>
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
        .kotak { width: 100%; max-width: 480px; }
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
            <h2 class="mb-1">Buat akun mahasiswa</h2>
            <p class="text-secondary mb-4">Isi data diri Anda untuk mulai mengajukan surat.</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="row g-3 mb-4">
                    <div class="col-12">
                        <label for="name" class="form-label fw-medium">Nama lengkap</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" id="name" name="name" value="{{ old('name') }}"
                                   class="form-control @error('name') is-invalid @enderror" required autofocus autocomplete="name">
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-sm-5">
                        <label for="nim" class="form-label fw-medium">NIM</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-person-vcard"></i></span>
                            <input type="text" id="nim" name="nim" value="{{ old('nim') }}"
                                   class="form-control @error('nim') is-invalid @enderror" required inputmode="numeric">
                            @error('nim')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-sm-7">
                        <label for="prodi" class="form-label fw-medium">Program studi</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-mortarboard"></i></span>
                            <input type="text" id="prodi" name="prodi" value="{{ old('prodi', 'Sistem Informasi') }}"
                                   class="form-control @error('prodi') is-invalid @enderror" required >
                            @error('prodi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <label for="email" class="form-label fw-medium">Email</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror" required autocomplete="username">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <label for="password" class="form-label fw-medium">Kata sandi</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" id="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password">
                            <button type="button" class="btn btn-mata" data-target="password" aria-label="Tampilkan kata sandi"><i class="bi bi-eye"></i></button>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-12">
                        <label for="password_confirmation" class="form-label fw-medium">Ulangi kata sandi</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   class="form-control @error('password_confirmation') is-invalid @enderror" required autocomplete="new-password">
                            <button type="button" class="btn btn-mata" data-target="password_confirmation" aria-label="Tampilkan kata sandi"><i class="bi bi-eye"></i></button>
                            @error('password_confirmation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-masuk w-100">Daftar</button>
            </form>

            <p class="text-center mt-4 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
        </div>
    </main>
</div>

<script>
    document.querySelectorAll('.btn-mata').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            const input = document.getElementById(this.dataset.target);
            const tampil = input.type === 'password';
            input.type = tampil ? 'text' : 'password';
            this.querySelector('i').className = tampil ? 'bi bi-eye-slash' : 'bi bi-eye';
            this.setAttribute('aria-label', tampil ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
    });
</script>
</body>
</html>