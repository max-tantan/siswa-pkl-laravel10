<?php

namespace App\Http\Controllers;

use App\Models\Kompetensi;
use App\Models\Siswa;
use Illuminate\Http\Request;

class KompetensiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('q');
        $siswaId = $request->query('siswa_id');

        $kompetensi = Kompetensi::with('siswa')
            ->when($search, function ($query, $search) {
                $query->where('nama_kompetensi', 'like', "%{$search}%");
            })
            ->when($siswaId, function ($query, $siswaId) {
                $query->where('siswa_id', $siswaId);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('kompetensi.index', [
            'kompetensi' => $kompetensi,
            'search' => $search,
            'siswaId' => $siswaId,
            'listSiswa' => Siswa::orderBy('nama')->get(),
            'totalKompetensi' => Kompetensi::count(),
            'totalTuntas' => Kompetensi::where('status', 'tuntas')->count(),
            'totalProses' => Kompetensi::where('status', 'proses')->count(),
        ]);
    }

    public function create()
    {
        $siswa = Siswa::orderBy('nama')->get();

        return view('kompetensi.create', compact('siswa'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id'        => 'required|exists:siswa,id',
            'nama_kompetensi' => 'required|max:255',
            'deskripsi'       => 'nullable',
            'status'          => 'required|in:belum,proses,tuntas',
        ]);

        Kompetensi::create($validated);

        return redirect()
            ->route('kompetensi.index')
            ->with('success', 'Kompetensi berhasil ditambahkan.');
    }

    public function show(Kompetensi $kompetensi)
    {
        $kompetensi->load('siswa');

        return view('kompetensi.show', compact('kompetensi'));
    }

    public function edit(Kompetensi $kompetensi)
    {
        $siswa = Siswa::orderBy('nama')->get();

        return view('kompetensi.edit', compact('kompetensi', 'siswa'));
    }

    public function update(Request $request, Kompetensi $kompetensi)
    {
        $validated = $request->validate([
            'siswa_id'        => 'required|exists:siswa,id',
            'nama_kompetensi' => 'required|max:255',
            'deskripsi'       => 'nullable',
            'status'          => 'required|in:belum,proses,tuntas',
        ]);

        $kompetensi->update($validated);

        return redirect()
            ->route('kompetensi.index')
            ->with('success', 'Kompetensi berhasil diperbarui.');
    }

    public function destroy(Kompetensi $kompetensi)
    {
        $kompetensi->delete();

        return redirect()
            ->route('kompetensi.index')
            ->with('success', 'Kompetensi berhasil dihapus.');
    }
}