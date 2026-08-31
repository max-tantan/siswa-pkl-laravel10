@extends('layouts.app')

@section('title', 'Edit Kompetensi')

@section('content')
    <div class="card">
        <div class="card-head">
            <h1>Edit Kompetensi</h1>
            <a href="{{ route('kompetensi.index') }}" class="btn">&larr; Kembali</a>
        </div>

        <form action="{{ route('kompetensi.update', $kompetensi) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="siswa_id">Siswa <span style="color:var(--red)">*</span></label>
                <select name="siswa_id" id="siswa_id" class="form-control @error('siswa_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach ($siswa as $item)
                        <option value="{{ $item->id }}" {{ old('siswa_id', $kompetensi->siswa_id) == $item->id ? 'selected' : '' }}>
                            {{ $item->nama }} ({{ $item->nis }})
                        </option>
                    @endforeach
                </select>
                @error('siswa_id')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="nama_kompetensi">Nama Kompetensi <span style="color:var(--red)">*</span></label>
                <input type="text" name="nama_kompetensi" id="nama_kompetensi" class="form-control @error('nama_kompetensi') is-invalid @enderror"
                       value="{{ old('nama_kompetensi', $kompetensi->nama_kompetensi) }}" required>
                @error('nama_kompetensi')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $kompetensi->deskripsi) }}</textarea>
                @error('deskripsi')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('kompetensi.index') }}" class="btn btn-red">Batal</a>
            </div>
        </form>
    </div>
@endsection