@props(['status'])

@php
    $steps = [
        ['key' => 'draft', 'label' => 'Pending'],
        ['key' => 'published', 'label' => 'Open'],
        ['key' => 'submitted', 'label' => 'On Progress'],
        ['key' => 'approved', 'label' => 'Finished'],
    ];
    $currentIndex = match ($status) {
        'draft' => 0,
        'published' => 1,
        'submitted', 'reviewed' => 2,
        'approved' => 3,
        'archived', 'rejected' => -1,
        default => 0,
    };
@endphp

<div {{ $attributes->merge(['class' => 'grid gap-3 sm:grid-cols-4']) }}>
    @foreach ($steps as $index => $step)
        <div class="rounded-xl border p-3 {{ $currentIndex >= $index ? 'border-cyan-200 bg-cyan-50 text-cyan-900' : 'border-slate-200 bg-slate-50 text-slate-500' }}">
            <p class="text-xs font-black">{{ $index + 1 }}</p>
            <p class="mt-1 text-sm font-bold">{{ $step['label'] }}</p>
        </div>
    @endforeach
</div>
