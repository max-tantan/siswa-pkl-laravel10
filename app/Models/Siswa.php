<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;
    protected $table = 'siswa';

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
    ];
    protected $fillable = [
        'nis',
        'nama',
        'kelas',
        'jurusan',
        'perusahaan_id',
        'tanggal_mulai',
        'tanggal_selesai',
    ];
    public function perusahaan(){

        return $this->belongsTo(Perusahaan::class);
    
    }

    public function kompetensi()
    {
        return $this->belongsToMany(Kompetensi::class, 'siswa_kompetensi')->withTimestamps();
    }
}
