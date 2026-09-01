<?php

namespace App\Http\Controllers;

use App\Models\Kompetensi;
use App\Models\Perusahaan;
use App\Models\Siswa;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPerusahaan = Perusahaan::count();
        $totalSiswa = Siswa::count();
        $totalKompetensi = Kompetensi::count();
        $siswaAktif = Siswa::where('tanggal_selesai', '>=', now())->count();

        $siswaPerPerusahaan = Perusahaan::withCount('siswa')
            ->orderByDesc('siswa_count')
            ->limit(10)
            ->get();

        $kompetensiPerKategori = Kompetensi::select('kategori', DB::raw('count(*) as total'))
            ->groupBy('kategori')
            ->get();

        $warnaKategori = [
            'pplg' => '#3B82F6',
            'hotel' => '#FDE047',
            'akuntansi' => '#22C55E',
            'softskill' => '#EF4444',
        ];

        $kompetensiPerKategori = $kompetensiPerKategori->map(fn($item) => [
            'label' => Kompetensi::labelKategori()[$item->kategori] ?? $item->kategori,
            'total' => $item->total,
            'warna' => $warnaKategori[$item->kategori] ?? '#6B7280',
        ]);

        $siswaPerKelas = Siswa::select('kelas', DB::raw('count(*) as total'))
            ->groupBy('kelas')
            ->orderBy('kelas')
            ->get();

        return view('dashboard.index', compact(
            'totalPerusahaan',
            'totalSiswa',
            'totalKompetensi',
            'siswaAktif',
            'siswaPerPerusahaan',
            'kompetensiPerKategori',
            'siswaPerKelas',
        ));
    }
}
