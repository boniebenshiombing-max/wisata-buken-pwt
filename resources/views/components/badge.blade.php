@props(['color' => 'slate'])

@php
    $classes = match ($color) {
        'amber' => 'bg-[#fff3e7] text-[#ae722e] ring-[#f6dfc8]',
        'sky', 'brand' => 'bg-[#e8f6f7] text-aqua-700 ring-aqua-200',
        'rose' => 'bg-rose-50 text-rose-700 ring-rose-200',
        'slate' => 'bg-[#f1f5f9] text-[#5b6b6d] ring-[#e2e8e6]',
        default => 'bg-[#f1f5f9] text-[#5b6b6d] ring-[#e2e8e6]',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-semibold ring-1 {$classes}"]) }}>
    {{ $slot }}
</span>