@php
    $rating = round((float) $rating, 1);
    $full = (int) floor($rating);
    $half = $rating - $full >= 0.5;
@endphp
<span class="rating" title="{{ $rating }} sur 5">
    @for ($i = 1; $i <= 5; $i++)
        @if ($i <= $full)
            <i class="bi bi-star-fill"></i>
        @elseif ($i === $full + 1 && $half)
            <i class="bi bi-star-half"></i>
        @else
            <i class="bi bi-star"></i>
        @endif
    @endfor
    <span class="ms-1">{{ number_format($rating, 1, ',', '') }}</span>
</span>
