@props([
    'title' => null,
    'subtitle' => null,
])

<section {{ $attributes->merge(['class' => 'surface-card']) }}>
    @if ($title || $subtitle)
        <div class="mb-6">
            @if ($title)
                <h2 class="text-xl font-black text-slate-950 sm:text-2xl">{{ $title }}</h2>
            @endif
            @if ($subtitle)
                <p class="mt-1.5 text-sm leading-6 text-slate-500">{{ $subtitle }}</p>
            @endif
        </div>
    @endif

    {{ $slot }}
</section>
