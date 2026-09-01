<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kompetensi extends Model
{
    use HasFactory;

    protected $table = 'kompetensi';

    protected $fillable = [
        'nama_kompetensi',
        'kategori',
    ];

    public function siswa()
    {
        return $this->belongsToMany(Siswa::class, 'siswa_kompetensi')->withTimestamps();
    }

    public static function labelKategori(?string $kategori = null): array|string
    {
        $labels = [
            'pplg'      => 'PPLG',
            'hotel'     => 'Perhotelan',
            'akuntansi' => 'Akuntansi',
            'softskill' => 'Softskill',
        ];

        return $kategori === null ? $labels : $labels[$kategori] ?? $kategori;
    }
}