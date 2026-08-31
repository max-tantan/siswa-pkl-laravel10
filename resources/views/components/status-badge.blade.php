@props(['status'])

@php
    $labels = [
        'belum'  => 'Belum',
        'proses' => 'Dalam Proses',
        'tuntas' => 'Tuntas',
    ];

    $colors = [
        'belum'  => 'badge-gray',
        'proses' => 'badge-yellow',
        'tuntas' => 'badge-green',
    ];
@endphp

<span class="badge {{ $colors[$status] ?? 'badge-gray' }}">{{ $labels[$status] ?? $status }}</span>