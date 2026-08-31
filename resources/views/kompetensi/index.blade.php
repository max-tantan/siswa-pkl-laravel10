@extends('layouts.app')

@section('title', 'Daftar Kompetensi')

@section('content')
    <div class="stats">
        <div class="stat-card">
            <div class="stat-num stat-num--yellow">{{ $totalKompetensi }}</div>
            <div class="stat-label">Total Kompetensi</div>
        </div>
        <div class="stat-card">
            <div class="stat-num stat-num--green">{{ $totalTuntas }}</div>
            <div class="stat-label">Tuntas</div>
        </div>
        <div class="stat-card">
            <div class="stat-num stat-num--blue">{{ $totalProses }}</div>
            <div class="stat-label">Dalam Proses</div>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <h1>Daftar Kompetensi</h1>
                <p class="muted">Kelola kompetensi siswa yang dihubungkan ke peserta PKL.</p>
            </div>
            <a href="{{ route('kompetensi.create') }}" class="btn btn-primary">+ Tambah Kompetensi</a>
        </div>

        <form action="{{ route('kompetensi.index') }}" method="GET" class="search-bar">
            <input type="search" name="q" class="form-control" value="{{ $search }}"
                   placeholder="Cari nama kompetensi...">
            <select name="siswa_id" class="form-control" style="max-width:260px;">
                <option value="">-- Semua Siswa --</option>
                @foreach ($listSiswa as $item)
                    <option value="{{ $item->id }}" {{ $siswaId == $item->id ? 'selected' : '' }}>
                        {{ $item->nama }} ({{ $item->nis }})
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-blue">Filter</button>
            @if ($search || $siswaId)
                <a href="{{ route('kompetensi.index') }}" class="btn">Reset</a>
            @endif
        </form>

        @if ($kompetensi->isEmpty())
            <div class="empty-state">
                @if ($search || $siswaId)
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
                            <th>Siswa</th>
                            <th>Status</th>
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
                                <td>
                                    @if ($item->siswa)
                                        <a href="{{ route('siswa.show', $item->siswa) }}" style="font-weight:700;">
                                            {{ $item->siswa->nama }}
                                        </a>
                                        <div class="muted" style="font-size:0.8rem;">{{ $item->siswa->nis }}</div>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td><x-status-badge :status="$item->status" /></td>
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