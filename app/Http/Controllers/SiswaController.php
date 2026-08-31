<?php

namespace App\Http\Controllers;

use App\Models\Kompetensi;
use App\Models\Perusahaan;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('q');

        $siswa = Siswa::with('perusahaan')
            ->withCount('kompetensi')
            ->when($search, function ($query, $search) {
                $query->where('nis', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhere('kelas', 'like', "%{$search}%")
                    ->orWhere('jurusan', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('siswa.index', [
            'siswa' => $siswa,
            'search' => $search,
            'totalSiswa' => Siswa::count(),
            'totalPerusahaan' => Perusahaan::count(),
            'siswaAktif' => Siswa::where('tanggal_selesai', '>=', now())->count(),
        ]);
    }

    public function create()
    {
        $perusahaan = Perusahaan::orderBy('nama_perusahaan')->get();
        $kompetensi = Kompetensi::orderByRaw("FIELD(kategori, 'pplg','hotel','akuntansi','softskill')")
            ->orderBy('nama_kompetensi')
            ->get()
            ->groupBy('kategori');

        return view('siswa.create', compact('perusahaan', 'kompetensi'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis'             => 'required|unique:siswa,nis',
            'nama'            => 'required|max:255',
            'kelas'           => 'required|max:50',
            'jurusan'         => 'required|max:100',
            'perusahaan_id'   => 'required|exists:perusahaan,id',
            'tanggal_mulai'   => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'kompetensi'      => 'nullable|array',
            'kompetensi.*'    => 'exists:kompetensi,id',
        ]);

        $kompetensi = $validated['kompetensi'] ?? [];
        unset($validated['kompetensi']);

        $siswa = Siswa::create($validated);
        $siswa->kompetensi()->sync($kompetensi);

        return redirect()
            ->route('siswa.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function show(Siswa $siswa)
    {
        $siswa->load('perusahaan', 'kompetensi');

        return view('siswa.show', compact('siswa'));
    }

    public function edit(Siswa $siswa)
    {
        $perusahaan = Perusahaan::orderBy('nama_perusahaan')->get();
        $kompetensi = Kompetensi::orderByRaw("FIELD(kategori, 'pplg','hotel','akuntansi','softskill')")
            ->orderBy('nama_kompetensi')
            ->get()
            ->groupBy('kategori');

        return view('siswa.edit', compact('siswa', 'perusahaan', 'kompetensi'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $validated = $request->validate([
            'nis' => [
                'required',
                Rule::unique('siswa', 'nis')->ignore($siswa->id),
            ],
            'nama'            => 'required|max:255',
            'kelas'           => 'required|max:50',
            'jurusan'         => 'required|max:100',
            'perusahaan_id'   => 'required|exists:perusahaan,id',
            'tanggal_mulai'   => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'kompetensi'      => 'nullable|array',
            'kompetensi.*'    => 'exists:kompetensi,id',
        ]);

        $kompetensi = $validated['kompetensi'] ?? [];
        unset($validated['kompetensi']);

        $siswa->update($validated);
        $siswa->kompetensi()->sync($kompetensi);

        return redirect()
            ->route('siswa.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();

        return redirect()
            ->route('siswa.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}