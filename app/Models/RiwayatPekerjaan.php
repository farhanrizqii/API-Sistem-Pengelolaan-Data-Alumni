<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatPekerjaan extends Model
{
    use HasFactory;

    protected $table = 'riwayat_pekerjaan';

    protected $fillable = [
        'alumni_id',
        'jabatan',
        'nama_perusahaan',
        'tanggal_mulai',
        'tanggal_selesai',
        'deskripsi_pekerjaan',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    /**
     * Relasi: Riwayat Pekerjaan ini dimiliki oleh satu Alumni.
     */
    public function alumni()
    {
        return $this->belongsTo(Alumni::class, 'alumni_id');
    }
}
