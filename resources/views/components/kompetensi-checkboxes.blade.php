@props(['kompetensi', 'selected' => []])

@php
    $labels = \App\Models\Kompetensi::labelKategori();
@endphp

@foreach ($kompetensi as $kategori => $items)
    <div class="kategori-group">
        <h3>{{ $labels[$kategori] ?? $kategori }}</h3>
        <div class="checkbox-grid">
            @foreach ($items as $item)
                <label class="checkbox-item" for="kompetensi-{{ $item->id }}">
                    <input type="checkbox" id="kompetensi-{{ $item->id }}" name="kompetensi[]" value="{{ $item->id }}"
                           {{ in_array($item->id, $selected) ? 'checked' : '' }}>
                    {{ $item->nama_kompetensi }}
                </label>
            @endforeach
        </div>
    </div>
@endforeach