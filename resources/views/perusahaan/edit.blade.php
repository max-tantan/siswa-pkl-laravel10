@extends('layouts.app')

@section('title', 'Edit Perusahaan')

@section('content')
    <div class="card">
        <div class="card-head">
            <h1>Edit Perusahaan</h1>
            <a href="{{ route('perusahaan.index') }}" class="btn">&larr; Kembali</a>
        </div>

        <form action="{{ route('perusahaan.update', $perusahaan) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nama_perusahaan">Nama Perusahaan <span style="color:var(--red)">*</span></label>
                <input type="text" name="nama_perusahaan" id="nama_perusahaan" class="form-control @error('nama_perusahaan') is-invalid @enderror"
                       value="{{ old('nama_perusahaan', $perusahaan->nama_perusahaan) }}" required>
                @error('nama_perusahaan')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="alamat">Alamat <span style="color:var(--red)">*</span></label>
                <textarea name="alamat" id="alamat" rows="3" class="form-control @error('alamat') is-invalid @enderror"
                          required>{{ old('alamat', $perusahaan->alamat) }}</textarea>
                @error('alamat')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="no_telepon">No. Telepon</label>
                <input type="text" name="no_telepon" id="no_telepon" class="form-control @error('no_telepon') is-invalid @enderror"
                       value="{{ old('no_telepon', $perusahaan->no_telepon) }}">
                @error('no_telepon')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email', $perusahaan->email) }}">
                @error('email')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="pembimbing">Pembimbing</label>
                <input type="text" name="pembimbing" id="pembimbing" class="form-control @error('pembimbing') is-invalid @enderror"
                       value="{{ old('pembimbing', $perusahaan->pembimbing) }}">
                @error('pembimbing')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('perusahaan.index') }}" class="btn btn-red">Batal</a>
            </div>
        </form>
    </div>
@endsection