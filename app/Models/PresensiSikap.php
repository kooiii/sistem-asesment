<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SikapPresensi extends Model
{
    use HasFactory;

    protected $fillable = [
        'siswa_id',
        'tahun_ajaran_id',
        'sikap',
        'presensi',
        'nm',
        'n'
    ];

    /**
     * Relasi dengan siswa.
     */
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    /**
     * Relasi dengan tahun ajaran.
     */
    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    /**
     * Predikat berdasarkan nilai sikap.
     */
    public function getPredikatAttribute()
    {
        if ($this->sikap >= 90) {
            return 'SB';
        } elseif ($this->sikap >= 80) {
            return 'B';
        } elseif ($this->sikap >= 70) {
            return 'C';
        }

        return 'K';
    }
}
