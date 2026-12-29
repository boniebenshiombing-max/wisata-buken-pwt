@props(['currentStep' => 2])

@php
    $steps = [1, 2, 3, 4];
@endphp

<div class="flex w-full max-w-[896px] items-center" aria-label="Tahapan Reservasi">
    @foreach ($steps as $number)
        @php
            $isCompleted = $number < $currentStep || ($currentStep === 4 && $number === 4);
            $isActive = $number === $currentStep && ! ($currentStep === 4 && $number === 4);
        @endphp

        <div class="flex shrink-0 items-center gap-2.5">
            <span class="flex size-7 items-center justify-center rounded-full text-[12px] font-bold shadow-xs {{ $isCompleted ? 'bg-[#286343] text-white' : '' }} {{ $isActive ? 'bg-[#16b8c4] text-white shadow-[0_0_0_4px_#cffafe]' : '' }} {{ ! $isCompleted && ! $isActive ? 'border-2 border-[#d1d5db] text-[#9ca3af]' : '' }}">
                {{ $number }}
            </span>
        </div>

        @if (! $loop->last)
            <div class="mx-2 h-[2px] flex-1 sm:mx-4 {{ $number < $currentStep ? 'bg-[#16b8c4]' : 'bg-[#e5e7eb]' }}"></div>
        @endif
    @endforeach
</div>
