@props(['livre'])

@if ($livre->couverture)
    <img
        src="{{ $livre->couverture }}"
        alt="Couverture de {{ $livre->titre }}"
        class="book-cover-image"
        loading="lazy"
    >
@else
    <div class="book-title">{{ $livre->titre }}</div>
@endif
