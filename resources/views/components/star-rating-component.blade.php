@if ($rating !== null && $rating > 0)
    <span class="text-amber-400">
        @for ($i = 1; $i <= 5; $i++)
            {{ $i <= round($rating) ? '★' : '☆' }}
        @endfor
    </span>
@else
    <span class="text-gray-400 text-sm">
        No rating yet
    </span>
@endif
