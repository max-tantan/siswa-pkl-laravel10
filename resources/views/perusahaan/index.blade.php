@extends('layouts.app')

@section('title', 'Daftar Perusahaan')

@section('content')
    <div class="stats">
        <div class="stat-card">
            <div class="stat-num stat-num--yellow">{{ $totalPerusahaan }}</div>
            <div class="stat-label">Perusahaan</div>
        </div>
        <div class="stat-card">
            <div class="stat-num stat-num--blue">{{ $totalSiswa }}</div>
            <div class="stat-label">Siswa PKL</div>
        </div>
        <div class="stat-card">
            <div class="stat-num stat-num--green">{{ $perusahaanDenganSiswa }}</div>
            <div class="stat-label">Perusahaan Aktif</div>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <h1>Daftar Perusahaan</h1>
                <p class="muted">Kelola data tempat PKL siswa.</p>
            </div>
            <a href="{{ route('perusahaan.create') }}" class="btn btn-primary">+ Tambah Perusahaan</a>
        </div>

        <form action="{{ route('perusahaan.index') }}" method="GET" class="search-bar">
            <input type="search" name="q" class="form-control" value="{{ $search }}"
                   placeholder="Cari nama, alamat, atau pembimbing...">
            <button type="submit" class="btn btn-blue">Cari</button>
            @if ($search)
                <a href="{{ route('perusahaan.index') }}" class="btn">Reset</a>
            @endif
        </form>

        @if ($perusahaan->isEmpty())
            <div class="empty-state">
                @if ($search)
                    <h2>Tidak ada hasil</h2>
                    <p class="muted">Tidak ditemukan perusahaan untuk kata kunci "{{ $search }}".</p>
                    <br>
                    <a href="{{ route('perusahaan.index') }}" class="btn">Reset Pencarian</a>
                @else
                    <h2>Belum ada data</h2>
                    <p class="muted">Klik tombol "Tambah Perusahaan" untuk menambahkan data pertama.</p>
                    <br>
                    <a href="{{ route('perusahaan.create') }}" class="btn btn-primary">+ Tambah Perusahaan</a>
                @endif
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>Telepon</th>
                            <th>Pembimbing</th>
                            <th>Jumlah Siswa</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($perusahaan as $item)
                            <tr>
                                <td>
                                    <a href="{{ route('perusahaan.show', $item) }}" style="font-weight:700; text-decoration:underline;">
                                        {{ $item->nama_perusahaan }}
                                    </a>
                                </td>
                                <td>{{ $item->alamat }}</td>
                                <td>{{ $item->no_telepon ?? '—' }}</td>
                                <td>{{ $item->pembimbing ?? '—' }}</td>
                                <td><span class="badge badge-yellow">{{ $item->siswa_count }} siswa</span></td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('perusahaan.show', $item) }}" class="btn btn-blue btn-sm">Detail</a>

                                        <a href="{{ route('perusahaan.edit', $item) }}" class="btn btn-green btn-sm">Edit</a>

                                        <form action="{{ route('perusahaan.destroy', $item) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus {{ $item->nama_perusahaan }}?')">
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

            {{ $perusahaan->links() }}
        @endif
    </div>
@endsection