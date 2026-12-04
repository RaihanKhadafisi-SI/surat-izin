@php
    $pimpinan = \App\Models\User::where('role', 'pimpinan')->first();
    $tanggalSurat = $pengajuan->tanggal_disetujui->locale('id')->translatedFormat('d F Y');
    $mulai = $pengajuan->tanggal_mulai->locale('id')->translatedFormat('d F Y');
    $selesai = $pengajuan->tanggal_selesai->locale('id')->translatedFormat('d F Y');
    $perihal = $pengajuan->jenis === 'observasi' ? 'Izin Observasi' : 'Izin Kegiatan';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Surat {{ $perihal }}</title>
    <style>
        @page { margin: 2.5cm 2.5cm 2cm 2.5cm; }
        body { font-family: "Times New Roman", Times, serif; font-size: 12pt; line-height: 1.5; color: #000; }
        .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 18px; }
        .kop .instansi { font-size: 14pt; font-weight: bold; text-transform: uppercase; }
        .kop .fakultas { font-size: 13pt; font-weight: bold; text-transform: uppercase; }
        .kop .alamat { font-size: 10pt; }
        table.meta { border-collapse: collapse; margin-bottom: 14px; }
        table.meta td { padding: 0; vertical-align: top; }
        table.data { border-collapse: collapse; margin: 6px 0 10px 30px; }
        table.data td { padding: 1px 6px 1px 0; vertical-align: top; }
        p { margin: 0 0 10px 0; text-align: justify; }
        .ttd { margin-top: 30px; width: 100%; }
        .ttd td { vertical-align: top; }
    </style>
</head>
<body>

    <div class="kop">
        <div class="instansi">UIN Mahmud Yunus Batusangkar</div>
        <div class="fakultas">Fakultas Ekonomi dan Bisnis Islam</div>
        <div class="alamat">Program Studi {{ $pengajuan->user->prodi ?: 'Sistem Informasi' }}</div>
    </div>

    <table class="meta">
        <tr><td width="70">Nomor</td><td width="12">:</td><td>{{ $pengajuan->nomor_surat }}</td></tr>
        <tr><td>Lampiran</td><td>:</td><td>{{ $pengajuan->lampirans->count() ?: '-' }} berkas</td></tr>
        <tr><td>Perihal</td><td>:</td><td><strong>{{ $perihal }}</strong></td></tr>
    </table>

    <p>
        Kepada Yth.<br>
        <strong>{{ $pengajuan->tujuan }}</strong><br>
        di Tempat
    </p>

    <p><em>Assalamu'alaikum warahmatullahi wabarakatuh.</em></p>

    <p>
        Dengan hormat, yang bertanda tangan di bawah ini menerangkan bahwa mahasiswa
        dengan identitas berikut:
    </p>

    <table class="data">
        <tr><td width="90">Nama</td><td>:</td><td>{{ $pengajuan->user->name }}</td></tr>
        <tr><td>NIM</td><td>:</td><td>{{ $pengajuan->user->nim ?: '-' }}</td></tr>
        <tr><td>Program Studi</td><td>:</td><td>{{ $pengajuan->user->prodi ?: '-' }}</td></tr>
    </table>

    @if ($pengajuan->jenis === 'observasi')
        <p>
            bermaksud melaksanakan observasi dengan judul/topik
            "<strong>{{ $pengajuan->judul }}</strong>" di instansi yang Bapak/Ibu pimpin,
            pada tanggal <strong>{{ $mulai }}</strong> sampai dengan <strong>{{ $selesai }}</strong>.
        </p>
    @else
        <p>
            bermaksud melaksanakan kegiatan "<strong>{{ $pengajuan->judul }}</strong>"
            pada tanggal <strong>{{ $mulai }}</strong> sampai dengan <strong>{{ $selesai }}</strong>.
        </p>
    @endif

    @if ($pengajuan->deskripsi)
        <p>{{ $pengajuan->deskripsi }}</p>
    @endif

    <p>
        Sehubungan dengan hal tersebut, kami mohon kiranya Bapak/Ibu berkenan memberikan
        izin dan bantuan seperlunya kepada mahasiswa yang bersangkutan.
    </p>

    <p>
        Demikian surat ini kami sampaikan. Atas perhatian dan kerja sama Bapak/Ibu,
        kami ucapkan terima kasih.
    </p>

    <p><em>Wassalamu'alaikum warahmatullahi wabarakatuh.</em></p>

    <table class="ttd">
        <tr>
            <td width="50%"></td>
            <td width="50%">
                Batusangkar, {{ $tanggalSurat }}<br>
                {{ $pimpinan?->name ? 'Pimpinan,' : '' }}
                <br><br><br><br>
                <strong><u>{{ $pimpinan?->name ?? 'Pimpinan' }}</u></strong>
            </td>
        </tr>
    </table>

</body>
</html>