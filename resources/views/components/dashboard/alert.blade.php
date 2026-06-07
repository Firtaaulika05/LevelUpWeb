@props(['type' => 'success'])

@php
    $classes = $type === 'error'
        ? 'bg-red-50 text-red-700 border-red-100'
        : 'bg-cyan-50 text-cyan-800 border-cyan-100';
@endphp

<div {{ $attributes->merge(['class' => 'rounded-xl border px-4 py-3 text-sm font-bold '.$classes]) }}>
    {{ $slot }}
</div>
