@props(['label', 'value', 'hint' => null])

<section {{ $attributes->merge(['class' => 'rounded-xl border border-slate-200 bg-white p-6 shadow-sm shadow-slate-200/70 sm:p-7']) }}>
    <p class="text-sm font-semibold text-slate-500">{{ $label }}</p>
    <p class="mt-3 text-4xl font-black text-indigo-800">{{ $value }}</p>
    @if ($hint)
        <p class="mt-2 text-sm text-slate-500">{{ $hint }}</p>
    @endif
</section>
