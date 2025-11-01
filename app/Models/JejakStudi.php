<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JejakStudi extends Model
{
    use HasFactory;

    protected $table = 'jejak_studi';
    protected $fillable = [
        'alumni_id',
        'universitas',
        'program_studi',
        'jenjang',
        'tahun_mulai',
        'tahun_selesai',
    ];

    public function alumni()
    {
        return $this->belongsTo(Alumni::class);
    }
}
