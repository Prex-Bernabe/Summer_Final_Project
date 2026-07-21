@php
    $labels = [1 => 'Guest', 2 => 'Stay', 3 => 'Documents', 4 => 'Confirm'];
@endphp
<ol class="sh-rail">
    @for ($i = 1; $i <= $totalSteps; $i++)
        <li class="sh-rail-item
            @if ($i < $step) is-complete
            @elseif ($i === $step) is-active
            @endif
        ">
            <span class="sh-rail-dot">{!! $i < $step ? '&#10003;' : $i !!}</span>
            <span class="sh-rail-label">{{ $labels[$i] ?? "Step {$i}" }}</span>
        </li>
    @endfor
</ol>
