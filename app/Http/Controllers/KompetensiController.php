<?php

namespace App\Http\Controllers;

use App\Models\Kompetensi;
use Illuminate\Http\Request;

class KompetensiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('q');
        $kategori = $request->query('kategori');

        $kompetensi = Kompetensi::withCount('siswa')
            ->when($search, fn ($query) => $query->where('nama_kompetensi', 'like', "%{$search}%"))
            ->when($kategori, fn ($query) => $query->where('kategori', $kategori))
            ->orderBy('kategori')
            ->orderBy('nama_kompetensi')
            ->paginate(10)
            ->withQueryString();

        return view('kompetensi.index', [
            'kompetensi' => $kompetensi,
            'search' => $search,
            'kategori' => $kategori,
            'kategoriLabels' => Kompetensi::labelKategori(),
            'totalKompetensi' => Kompetensi::count(),
            'perKategori' => Kompetensi::select('kategori')
                ->withCount('siswa')
                ->get()
                ->groupBy('kategori')
                ->map(fn ($group) => $group->count()),
        ]);
    }

    public function create()
    {
        return view('kompetensi.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kompetensi' => 'required|max:255|unique:kompetensi,nama_kompetensi',
            'kategori'        => 'required|in:pplg,hotel,akuntansi,softskill',
        ]);

        Kompetensi::create($validated);

        return redirect()
            ->route('kompetensi.index')
            ->with('success', 'Kompetensi berhasil ditambahkan.');
    }

    public function show(Kompetensi $kompetensi)
    {
        $kompetensi->loadCount('siswa');

        return view('kompetensi.show', compact('kompetensi'));
    }

    public function edit(Kompetensi $kompetensi)
    {
        return view('kompetensi.edit', compact('kompetensi'));
    }

    public function update(Request $request, Kompetensi $kompetensi)
    {
        $validated = $request->validate([
            'nama_kompetensi' => "required|max:255|unique:kompetensi,nama_kompetensi,{$kompetensi->id}",
            'kategori'        => 'required|in:pplg,hotel,akuntansi,softskill',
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