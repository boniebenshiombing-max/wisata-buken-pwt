@props(['amount' => 0])

@php
    $value = (int) ($amount ?? 0);
    $negative = $value < 0;
    $formatted = 'Rp ' . number_format(abs($value), 0, ',', '.');
@endphp

<span {{ $attributes }}>{{ $negative ? '- ' . $formatted : $formatted }}</span>