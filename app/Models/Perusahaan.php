<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perusahaan extends Model
{
    use HasFactory;
    protected $table = 'perusahaan';
    protected $fillable = [
        'nama_perusahaan',
        'alamat',
        'no_telepon',
        'email',
        'pembimbing',
    ];

    public function siswa()
    {
        return $this->hasMany(Siswa::class);
    }
}
