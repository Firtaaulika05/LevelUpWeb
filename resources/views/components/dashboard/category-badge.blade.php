@props(['category' => null])

@php
    $name = $category?->name ?? 'Umum';
    $slug = $category?->slug ?? str($name)->slug()->toString();

    $styles = [
        'design' => ['DS', 'bg-indigo-50 text-indigo-700 ring-1 ring-indigo-100'],
        'social-media' => ['SM', 'bg-cyan-50 text-cyan-700 ring-1 ring-cyan-100'],
        'website-technology' => ['WT', 'bg-sky-50 text-sky-700 ring-1 ring-sky-100'],
        'business-ideas' => ['BI', 'bg-yellow-50 text-yellow-800 ring-1 ring-yellow-100'],
        'data-administration' => ['DA', 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-100'],
        'education-training' => ['ET', 'bg-violet-50 text-violet-700 ring-1 ring-violet-100'],
    ];

    [$icon, $class] = $styles[$slug] ?? ['LV', 'bg-slate-100 text-slate-700 ring-1 ring-slate-200'];
    $icon = $category?->icon ?: $icon;
    $inlineStyle = ($category?->badge_color && $category?->text_color)
        ? 'background-color: '.$category->badge_color.'; color: '.$category->text_color.';'
        : null;
@endphp

<span {{ $attributes->merge(['class' => 'category-badge '.($inlineStyle ? 'ring-1 ring-slate-100' : $class), 'style' => $inlineStyle]) }}>
    <span class="grid h-5 min-w-5 place-items-center rounded-lg bg-white/80 px-1 text-[10px] font-black leading-none">{{ $icon }}</span>
    <span>{{ $name }}</span>
</span>
