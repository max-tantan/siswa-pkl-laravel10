@extends('layouts.app')

@section('title', 'Detail Perusahaan')

@section('content')
    <div class="card">
        <div class="card-head">
            <div>
                <span class="badge badge-yellow">Detail Perusahaan</span>
                <h1>{{ $perusahaan->nama_perusahaan }}</h1>
            </div>
            <div class="actions">
                <a href="{{ route('perusahaan.index') }}" class="btn">&larr; Kembali</a>
                <a href="{{ route('perusahaan.edit', $perusahaan) }}" class="btn btn-green">Edit</a>
            </div>
        </div>

        <dl class="detail-list">
            <li>
                <dt>Nama Perusahaan</dt>
                <dd>{{ $perusahaan->nama_perusahaan }}</dd>
            </li>
            <li>
                <dt>Alamat</dt>
                <dd>{{ $perusahaan->alamat }}</dd>
            </li>
            <li>
                <dt>No. Telepon</dt>
                <dd>{{ $perusahaan->no_telepon ?? '—' }}</dd>
            </li>
            <li>
                <dt>Email</dt>
                <dd>{{ $perusahaan->email ?? '—' }}</dd>
            </li>
            <li>
                <dt>Pembimbing</dt>
                <dd>{{ $perusahaan->pembimbing ?? '—' }}</dd>
            </li>
        </dl>
    </div>

    @if ($perusahaan->siswa->isNotEmpty())
        <div class="card">
            <h2>Siswa PKL di Perusahaan Ini</h2>
            <p class="muted">Total {{ $perusahaan->siswa->count() }} siswa.</p>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>NIS</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Jurusan</th>
                            <th>Periode</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($perusahaan->siswa as $siswa)
                            <tr>
                                <td>{{ $siswa->nis }}</td>
                                <td>{{ $siswa->nama }}</td>
                                <td>{{ $siswa->kelas }}</td>
                                <td>{{ $siswa->jurusan }}</td>
                                <td>
                                    {{ $siswa->tanggal_mulai ? $siswa->tanggal_mulai->format('d M Y') : '—' }}
                                    &ndash;
                                    {{ $siswa->tanggal_selesai ? $siswa->tanggal_selesai->format('d M Y') : '—' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection