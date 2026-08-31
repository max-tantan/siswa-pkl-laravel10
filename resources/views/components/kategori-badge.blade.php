@props(['kategori'])

@php
    $colors = [
        'pplg'      => 'badge-blue',
        'hotel'     => 'badge-red',
        'akuntansi' => 'badge-green',
        'softskill' => 'badge-yellow',
    ];
@endphp

<span class="badge {{ $colors[$kategori] ?? 'badge-gray' }}">{{ \App\Models\Kompetensi::labelKategori($kategori) }}</span>