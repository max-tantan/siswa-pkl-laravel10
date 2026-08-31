@extends('layouts.app')

@section('title', 'Tambah Kompetensi')

@section('content')
    <div class="card">
        <div class="card-head">
            <h1>Tambah Kompetensi</h1>
            <a href="{{ route('kompetensi.index') }}" class="btn">&larr; Kembali</a>
        </div>

        <form action="{{ route('kompetensi.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="nama_kompetensi">Nama Kompetensi <span style="color:var(--red)">*</span></label>
                <input type="text" name="nama_kompetensi" id="nama_kompetensi" class="form-control @error('nama_kompetensi') is-invalid @enderror"
                       value="{{ old('nama_kompetensi') }}" placeholder="Contoh: Perakitan Komputer" required>
                @error('nama_kompetensi')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="kategori">Kategori <span style="color:var(--red)">*</span></label>
                <select name="kategori" id="kategori" class="form-control @error('kategori') is-invalid @enderror" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="pplg" {{ old('kategori') == 'pplg' ? 'selected' : '' }}>PPLG</option>
                    <option value="hotel" {{ old('kategori') == 'hotel' ? 'selected' : '' }}>Perhotelan</option>
                    <option value="akuntansi" {{ old('kategori') == 'akuntansi' ? 'selected' : '' }}>Akuntansi</option>
                    <option value="softskill" {{ old('kategori') == 'softskill' ? 'selected' : '' }}>Softskill</option>
                </select>
                @error('kategori')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('kompetensi.index') }}" class="btn btn-red">Batal</a>
            </div>
        </form>
    </div>
@endsection