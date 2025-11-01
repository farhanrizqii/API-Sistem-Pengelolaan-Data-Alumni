<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    use HasFactory;

    protected $table = 'alumni';

    protected $fillable = [
        'nama',
        'nim',
        'jurusan',
        'tahun_kelulusan',
        'status_pekerjaan',
        'tempat_kerja',
        'email',
        'no_hp'
    ];

    // 👇 Tambahkan relasi ke tabel riwayat_pekerjaan
    public function riwayatPekerjaan()
    {
        return $this->hasMany(RiwayatPekerjaan::class, 'alumni_id');
    }

    public function prestasi()
    {
        return $this->hasMany(PrestasiAlumni::class, 'alumni_id');
    }

    public function jejakStudi()
    {
        return $this->hasMany(JejakStudi::class, 'alumni_id');
    }
}
