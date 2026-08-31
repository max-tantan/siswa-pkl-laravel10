<?php

namespace App\Http\Controllers;

use App\Models\Perusahaan;
use App\Models\Siswa;
use Illuminate\Http\Request;

class PerusahaanController extends Controller
{
    public function index(Request $request)
    {
        $search = request('q');

        $perusahaan = Perusahaan::withCount('siswa')
            ->when($search, function ($query, $search) {
                $query->where('nama_perusahaan', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%")
                    ->orWhere('pembimbing', 'like', "%{$search}%");
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('perusahaan.index', [
            'perusahaan' => $perusahaan,
            'search' => $search,
            'totalPerusahaan' => Perusahaan::count(),
            'totalSiswa' => Siswa::count(),
            'perusahaanDenganSiswa' => Perusahaan::has('siswa')->count(),
        ]);
    }

    public function create()
    {
        return view('perusahaan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_perusahaan' => 'required|max:255',
            'alamat'          => 'required',
            'no_telepon'      => 'nullable|max:20',
            'email'           => 'nullable|email',
            'pembimbing'      => 'nullable|max:255',
        ]);

        Perusahaan::create($validated);

        return redirect()
            ->route('perusahaan.index')
            ->with('success', 'Data perusahaan berhasil ditambahkan.');
    }

    public function show(Perusahaan $perusahaan)
    {
        return view('perusahaan.show', compact('perusahaan'));
    }

    public function edit(Perusahaan $perusahaan)
    {
        return view('perusahaan.edit', compact('perusahaan'));
    }

    public function update(Request $request, Perusahaan $perusahaan)
    {
        $validated = $request->validate([
            'nama_perusahaan' => 'required|max:255',
            'alamat'          => 'required',
            'no_telepon'      => 'nullable|max:20',
            'email'           => 'nullable|email',
            'pembimbing'      => 'nullable|max:255',
        ]);

        $perusahaan->update($validated);

        return redirect()
            ->route('perusahaan.index')
            ->with('success', 'Data perusahaan berhasil diperbarui.');
    }

    public function destroy(Perusahaan $perusahaan)
    {
        $perusahaan->delete();

        return redirect()
            ->route('perusahaan.index')
            ->with('success', 'Data perusahaan berhasil dihapus.');
    }
}