@extends('layouts.app')

@section('title', 'Detail Siswa')

@section('content')
    <div class="card">
        <div class="card-head">
            <div>
                <span class="badge badge-yellow">Detail Siswa</span>
                <h1>{{ $siswa->nama }}</h1>
            </div>
            <div class="actions">
                <a href="{{ route('siswa.index') }}" class="btn">&larr; Kembali</a>
                <a href="{{ route('siswa.edit', $siswa) }}" class="btn btn-green">Edit</a>
            </div>
        </div>

        <dl class="detail-list">
            <li>
                <dt>NIS</dt>
                <dd>{{ $siswa->nis }}</dd>
            </li>
            <li>
                <dt>Nama</dt>
                <dd>{{ $siswa->nama }}</dd>
            </li>
            <li>
                <dt>Kelas</dt>
                <dd>{{ $siswa->kelas }}</dd>
            </li>
            <li>
                <dt>Jurusan</dt>
                <dd>{{ $siswa->jurusan }}</dd>
            </li>
            <li>
                <dt>Perusahaan</dt>
                <dd>
                    @if ($siswa->perusahaan)
                        <a href="{{ route('perusahaan.show', $siswa->perusahaan) }}" class="btn btn-blue btn-sm">
                            {{ $siswa->perusahaan->nama_perusahaan }}
                        </a>
                    @else
                        —
                    @endif
                </dd>
            </li>
            <li>
                <dt>Periode</dt>
                <dd>
                    {{ $siswa->tanggal_mulai?->format('d M Y') ?? '—' }}
                    &ndash;
                    {{ $siswa->tanggal_selesai?->format('d M Y') ?? '—' }}
                </dd>
            </li>
        </dl>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <h2>Kompetensi</h2>
                <p class="muted">{{ $siswa->kompetensi->count() }} kompetensi tercatat.</p>
            </div>
            <a href="{{ route('kompetensi.create') }}" class="btn btn-primary">+ Tambah Kompetensi</a>
        </div>

        @if ($siswa->kompetensi->isNotEmpty())
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Kompetensi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($siswa->kompetensi as $kompetensi)
                            <tr>
                                <td>{{ $kompetensi->nama_kompetensi }}</td>
                                <td><x-status-badge :status="$kompetensi->status" /></td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('kompetensi.show', $kompetensi) }}" class="btn btn-blue btn-sm">Detail</a>
                                        <a href="{{ route('kompetensi.edit', $kompetensi) }}" class="btn btn-green btn-sm">Edit</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state" style="box-shadow: var(--shadow-md);">
                <h2>Belum ada kompetensi</h2>
                <p class="muted">Klik "Tambah Kompetensi" untuk mencatat kompetensi siswa ini.</p>
            </div>
        @endif
    </div>
@endsection