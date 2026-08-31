@extends('layouts.app')

@section('title', 'Daftar Kompetensi')

@section('content')
    <div class="stats">
        <div class="stat-card">
            <div class="stat-num stat-num--yellow">{{ $totalKompetensi }}</div>
            <div class="stat-label">Total Kompetensi</div>
        </div>
        @foreach ($kategoriLabels as $key => $label)
            <div class="stat-card">
                <div class="stat-num stat-num--blue">{{ $perKategori[$key] ?? 0 }}</div>
                <div class="stat-label">{{ $label }}</div>
            </div>
        @endforeach
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <h1>Daftar Kompetensi</h1>
                <p class="muted">Master kompetensi yang bisa dipilih siswa saat pendaftaran PKL.</p>
            </div>
            <a href="{{ route('kompetensi.create') }}" class="btn btn-primary">+ Tambah Kompetensi</a>
        </div>

        <form action="{{ route('kompetensi.index') }}" method="GET" class="search-bar">
            <input type="search" name="q" class="form-control" value="{{ $search }}"
                   placeholder="Cari nama kompetensi...">
            <select name="kategori" class="form-control" style="max-width:220px;">
                <option value="">-- Semua Kategori --</option>
                @foreach ($kategoriLabels as $key => $label)
                    <option value="{{ $key }}" {{ $kategori == $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-blue">Filter</button>
            @if ($search || $kategori)
                <a href="{{ route('kompetensi.index') }}" class="btn">Reset</a>
            @endif
        </form>

        @if ($kompetensi->isEmpty())
            <div class="empty-state">
                @if ($search || $kategori)
                    <h2>Tidak ada hasil</h2>
                    <p class="muted">Tidak ditemukan kompetensi yang cocok dengan filter.</p>
                    <br>
                    <a href="{{ route('kompetensi.index') }}" class="btn">Reset Filter</a>
                @else
                    <h2>Belum ada data</h2>
                    <p class="muted">Klik tombol "Tambah Kompetensi" untuk menambahkan data pertama.</p>
                    <br>
                    <a href="{{ route('kompetensi.create') }}" class="btn btn-primary">+ Tambah Kompetensi</a>
                @endif
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Kompetensi</th>
                            <th>Kategori</th>
                            <th>Diambil Siswa</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kompetensi as $item)
                            <tr>
                                <td>
                                    <a href="{{ route('kompetensi.show', $item) }}" style="font-weight:700; text-decoration:underline;">
                                        {{ $item->nama_kompetensi }}
                                    </a>
                                </td>
                                <td><x-kategori-badge :kategori="$item->kategori" /></td>
                                <td><span class="badge badge-yellow">{{ $item->siswa_count }} siswa</span></td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('kompetensi.show', $item) }}" class="btn btn-blue btn-sm">Detail</a>

                                        <a href="{{ route('kompetensi.edit', $item) }}" class="btn btn-green btn-sm">Edit</a>

                                        <form action="{{ route('kompetensi.destroy', $item) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus {{ $item->nama_kompetensi }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-red btn-sm" data-loading-text="Menghapus...">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $kompetensi->links() }}
        @endif
    </div>
@endsection