@props(['title' => 'Belum ada data', 'message' => null])

<div class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-[#dbe4e0] bg-white px-6 py-12 text-center">
    <span class="grid h-12 w-12 place-items-center rounded-full bg-[#f1f5f4] text-[#98a7a9]">
        <x-icon name="leaf" class="h-6 w-6" />
    </span>
    <p class="mt-3 text-sm font-semibold text-[#203c3f]">{{ $title }}</p>
    @if ($message)
        <p class="mt-1 max-w-md text-[13px] text-[#738487]">{{ $message }}</p>
    @endif
    @if (! $slot->isEmpty())
        <div class="mt-4">{{ $slot }}</div>
    @endif
</div>