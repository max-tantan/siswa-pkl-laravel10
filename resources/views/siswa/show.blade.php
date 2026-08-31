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
@endsection