@extends('layouts.app')

@section('title', 'Daftar Siswa')

@section('content')
    <div class="stats">
        <div class="stat-card">
            <div class="stat-num stat-num--yellow">{{ $totalSiswa }}</div>
            <div class="stat-label">Total Siswa</div>
        </div>
        <div class="stat-card">
            <div class="stat-num stat-num--blue">{{ $siswaAktif }}</div>
            <div class="stat-label">Sedang Berlangsung</div>
        </div>
        <div class="stat-card">
            <div class="stat-num stat-num--green">{{ $totalPerusahaan }}</div>
            <div class="stat-label">Perusahaan Tujuan</div>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <h1>Daftar Siswa PKL</h1>
                <p class="muted">Kelola data siswa yang sedang melaksanakan PKL.</p>
            </div>
            <a href="{{ route('siswa.create') }}" class="btn btn-primary">+ Tambah Siswa</a>
        </div>

        <form action="{{ route('siswa.index') }}" method="GET" class="search-bar">
            <input type="search" name="q" class="form-control" value="{{ $search }}"
                   placeholder="Cari NIS, nama, kelas, atau jurusan...">
            <button type="submit" class="btn btn-blue">Cari</button>
            @if ($search)
                <a href="{{ route('siswa.index') }}" class="btn">Reset</a>
            @endif
        </form>

        @if ($siswa->isEmpty())
            <div class="empty-state">
                @if ($search)
                    <h2>Tidak ada hasil</h2>
                    <p class="muted">Tidak ditemukan siswa untuk kata kunci "{{ $search }}".</p>
                    <br>
                    <a href="{{ route('siswa.index') }}" class="btn">Reset Pencarian</a>
                @else
                    <h2>Belum ada data</h2>
                    <p class="muted">Klik tombol "Tambah Siswa" untuk menambahkan data pertama.</p>
                    <br>
                    <a href="{{ route('siswa.create') }}" class="btn btn-primary">+ Tambah Siswa</a>
                @endif
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>NIS</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Perusahaan</th>
                            <th>Periode</th>
                            <th>Status</th>
                            <th>Kompetensi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($siswa as $item)
                            @php($selesai = now()->isAfter($item->tanggal_selesai))
                            <tr>
                                <td>{{ $item->nis }}</td>
                                <td>
                                    <a href="{{ route('siswa.show', $item) }}" style="font-weight:700; text-decoration:underline;">
                                        {{ $item->nama }}
                                    </a>
                                </td>
                                <td>{{ $item->kelas }}</td>
                                <td>{{ $item->perusahaan?->nama_perusahaan ?? '—' }}</td>
                                <td>
                                    {{ $item->tanggal_mulai?->format('d M Y') ?? '—' }}
                                    &ndash;
                                    {{ $item->tanggal_selesai?->format('d M Y') ?? '—' }}
                                </td>
                                <td>
                                    @if ($selesai)
                                        <span class="badge" style="background:#e5e7eb;">Selesai</span>
                                    @else
                                        <span class="badge badge-yellow">Berlangsung</span>
                                    @endif
                                </td>
                                <td><span class="badge badge-blue">{{ $item->kompetensi_count }} kompetensi</span></td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('siswa.show', $item) }}" class="btn btn-blue btn-sm">Detail</a>

                                        <a href="{{ route('siswa.edit', $item) }}" class="btn btn-green btn-sm">Edit</a>

                                        <form action="{{ route('siswa.destroy', $item) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus {{ $item->nama }}?')">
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

            {{ $siswa->links() }}
        @endif
    </div>
@endsection