@props(['currentStep' => 2])

@php
    $steps = [
        1 => 'Pilih',
        2 => 'Isi Data',
        3 => 'Bayar di Tempat',
        4 => 'Selesai',
    ];
@endphp

<div class="flex w-full max-w-[896px] items-center" aria-label="Tahapan Reservasi">
    @foreach ($steps as $number => $label)
        @php
            $isCompleted = $number < $currentStep || ($currentStep === 4 && $number === 4);
            $isActive = $number === $currentStep && ! ($currentStep === 4 && $number === 4);
        @endphp

        <div class="flex shrink-0 items-center gap-2.5">
            @if ($isCompleted)
                <span class="flex size-7 items-center justify-center rounded-full bg-[#286343] shadow-xs">
                    <img src="{{ asset('icons/check-step.svg') }}" alt="Selesai" class="size-4">
                </span>
                <span class="text-[14px] font-semibold leading-5 text-[#1f2937]">{{ $label }}</span>
            @elseif ($isActive)
                <span class="flex size-7 items-center justify-center rounded-full bg-[#16b8c4] text-[12px] font-bold text-white shadow-[0_0_0_4px_#cffafe]">
                    {{ $number }}
                </span>
                <span class="text-[14px] font-bold leading-5 text-[#111827]">{{ $label }}</span>
            @else
                <span class="flex size-7 items-center justify-center rounded-full border-2 border-[#d1d5db] text-[12px] font-bold text-[#9ca3af]">
                    {{ $number }}
                </span>
                <span class="hidden sm:inline text-[14px] font-medium leading-5 text-[#9ca3af]">{{ $label }}</span>
            @endif
        </div>

        @if (! $loop->last)
            <div class="mx-4 h-[2px] flex-1 {{ $number < $currentStep ? 'bg-[#16b8c4]' : 'bg-[#e5e7eb]' }}"></div>
        @endif
    @endforeach
</div>
