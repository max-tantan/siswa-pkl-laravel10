@extends('layouts.app')

@section('title', 'Detail Kompetensi')

@section('content')
    <div class="card">
        <div class="card-head">
            <div>
                <span class="badge badge-yellow">Detail Kompetensi</span>
                <h1>{{ $kompetensi->nama_kompetensi }}</h1>
            </div>
            <div class="actions">
                <a href="{{ route('kompetensi.index') }}" class="btn">&larr; Kembali</a>
                <a href="{{ route('kompetensi.edit', $kompetensi) }}" class="btn btn-green">Edit</a>
            </div>
        </div>

        <dl class="detail-list">
            <li>
                <dt>Kompetensi</dt>
                <dd>{{ $kompetensi->nama_kompetensi }}</dd>
            </li>
            <li>
                <dt>Siswa</dt>
                <dd>
                    @if ($kompetensi->siswa)
                        <a href="{{ route('siswa.show', $kompetensi->siswa) }}" class="btn btn-blue btn-sm">
                            {{ $kompetensi->siswa->nama }} ({{ $kompetensi->siswa->nis }})
                        </a>
                    @else
                        —
                    @endif
                </dd>
            </li>
            <li>
                <dt>Deskripsi</dt>
                <dd>{{ $kompetensi->deskripsi ?: '—' }}</dd>
            </li>
            <li>
                <dt>Status</dt>
                <dd><x-status-badge :status="$kompetensi->status" /></dd>
            </li>
        </dl>
    </div>
@endsection