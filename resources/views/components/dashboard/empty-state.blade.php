@props(['title', 'message', 'action' => null, 'href' => null])

<div {{ $attributes->merge(['class' => 'rounded-xl bg-slate-50 p-8 text-center']) }}>
    <h3 class="text-lg font-black text-slate-950">{{ $title }}</h3>
    <p class="mx-auto mt-2 max-w-xl text-sm leading-7 text-slate-500">{{ $message }}</p>
    @if ($action && $href)
        <a href="{{ $href }}" class="btn btn-primary mt-5">{{ $action }}</a>
    @endif
</div>
