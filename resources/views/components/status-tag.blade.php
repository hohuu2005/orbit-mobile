@props(['status'])
@php
    $class = match ($status->value) {
        'pending' => 'tag-warn', 'confirmed' => 'tag-primary', 'shipping' => 'tag-teal',
        'completed' => 'tag-ok', 'cancelled' => 'tag-danger', default => '',
    };
@endphp
<span class="tag {{ $class }}">{{ $status->label() }}</span>
