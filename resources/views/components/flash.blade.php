@if (session('status'))
    <div class="mb-4 flex items-start gap-3 rounded-2xl border border-brand-200 bg-brand-50 px-4 py-3 text-sm text-brand-800">
        <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-brand-600" />
        <p class="font-medium">{{ session('status') }}</p>
    </div>
@endif

@if ($errors->any())
    <div class="mb-4 flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
        <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0" />
        <div>
            <p class="font-semibold">Ada yang perlu diperbaiki:</p>
            <ul class="mt-1 list-disc space-y-0.5 pl-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif