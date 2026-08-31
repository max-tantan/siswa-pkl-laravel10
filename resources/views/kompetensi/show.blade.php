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
                <dt>Kategori</dt>
                <dd><x-kategori-badge :kategori="$kompetensi->kategori" /></dd>
            </li>
            <li>
                <dt>Diambil Siswa</dt>
                <dd><span class="badge badge-yellow">{{ $kompetensi->siswa_count }} siswa</span></dd>
            </li>
        </dl>
    </div>
@endsection