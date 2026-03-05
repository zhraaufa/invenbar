<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjamen';

    protected $fillable = [
    'barang_id',
    'peminjam',
    'nomor_tlp',
    'tgl_pinjam',
    'tgl_kembali',
    'jumlah',
    'status',
];


    protected $casts = [
    'tgl_pinjam' => 'datetime',
    'tgl_kembali' => 'datetime',
];


    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    /**
     * Cek apakah peminjaman terlambat
     */
    public function isLate(): bool
    {
        // Jika sudah dikembalikan, tidak dianggap terlambat
        if ($this->status == 'Dikembalikan') {
            return false;
        }

        // Jika masih dipinjam dan tanggal kembali sudah lewat
        if ($this->status == 'Dipinjam' && $this->tgl_kembali) {
            return Carbon::now()->isAfter($this->tgl_kembali);
        }

        return false;
    }
}