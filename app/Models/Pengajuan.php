<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengajuan extends Model
{
    protected $fillable = [
        'user_id',
        'jenis',
        'judul',
        'tujuan',
        'tanggal_mulai',
        'tanggal_selesai',
        'deskripsi',
        'status',
        'catatan_admin',
        'catatan_pimpinan',
        'nomor_surat',
        'tanggal_disetujui',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'tanggal_disetujui' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function lampirans(): HasMany
    {
        return $this->hasMany(Lampiran::class);
    }

    public function riwayats(): HasMany
    {
        return $this->hasMany(RiwayatStatus::class)->latest();
    }

    public function badgeClass(): string
    {
        return match ($this->status) {
            'Diajukan' => 'bg-primary',
            'Perlu Revisi' => 'bg-warning text-dark',
            'Diverifikasi' => 'bg-info text-dark',
            'Disetujui' => 'bg-success',
            'Ditolak' => 'bg-danger',
            default => 'bg-secondary',
        };
    }
}