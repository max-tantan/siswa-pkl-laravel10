@extends('layouts.app')

@section('title', 'Edit Siswa')

@section('content')
    <div class="card">
        <div class="card-head">
            <h1>Edit Siswa</h1>
            <a href="{{ route('siswa.index') }}" class="btn">&larr; Kembali</a>
        </div>

        <form action="{{ route('siswa.update', $siswa) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nis">NIS <span style="color:var(--red)">*</span></label>
                <input type="text" name="nis" id="nis" class="form-control @error('nis') is-invalid @enderror"
                       value="{{ old('nis', $siswa->nis) }}" required>
                @error('nis')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="nama">Nama Lengkap <span style="color:var(--red)">*</span></label>
                <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror"
                       value="{{ old('nama', $siswa->nama) }}" required>
                @error('nama')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="kelas">Kelas <span style="color:var(--red)">*</span></label>
                <input type="text" name="kelas" id="kelas" class="form-control @error('kelas') is-invalid @enderror"
                       value="{{ old('kelas', $siswa->kelas) }}" required>
                @error('kelas')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="jurusan">Jurusan <span style="color:var(--red)">*</span></label>
                <input type="text" name="jurusan" id="jurusan" class="form-control @error('jurusan') is-invalid @enderror"
                       value="{{ old('jurusan', $siswa->jurusan) }}" required>
                @error('jurusan')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="perusahaan_id">Perusahaan <span style="color:var(--red)">*</span></label>
                <select name="perusahaan_id" id="perusahaan_id" class="form-control @error('perusahaan_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Perusahaan --</option>
                    @foreach ($perusahaan as $item)
                        <option value="{{ $item->id }}" {{ old('perusahaan_id', $siswa->perusahaan_id) == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_perusahaan }}
                        </option>
                    @endforeach
                </select>
                @error('perusahaan_id')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Kompetensi yang Diambil</label>
                <x-kompetensi-checkboxes :kompetensi="$kompetensi" :selected="old('kompetensi', $siswa->kompetensi->pluck('id')->all())" />
                @error('kompetensi')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="tanggal_mulai">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control @error('tanggal_mulai') is-invalid @enderror"
                       value="{{ old('tanggal_mulai', $siswa->tanggal_mulai?->format('Y-m-d')) }}">
                @error('tanggal_mulai')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="tanggal_selesai">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control @error('tanggal_selesai') is-invalid @enderror"
                       value="{{ old('tanggal_selesai', $siswa->tanggal_selesai?->format('Y-m-d')) }}">
                @error('tanggal_selesai')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('siswa.index') }}" class="btn btn-red">Batal</a>
            </div>
        </form>
    </div>
@endsection