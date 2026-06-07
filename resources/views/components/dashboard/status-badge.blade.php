@props(['status'])

@php
    $map = [
        'draft' => ['Pending', 'bg-slate-100 text-slate-700'],
        'published' => ['Open', 'bg-cyan-100 text-cyan-800'],
        'submitted' => ['On Progress', 'bg-indigo-100 text-indigo-800'],
        'reviewed' => ['Waiting Review', 'bg-yellow-100 text-yellow-800'],
        'approved' => ['Finished', 'bg-emerald-100 text-emerald-800'],
        'archived' => ['Rejected', 'bg-red-100 text-red-700'],
        'rejected' => ['Rejected', 'bg-red-100 text-red-700'],
    ];
    [$label, $class] = $map[$status] ?? [ucfirst((string) $status), 'bg-slate-100 text-slate-700'];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex rounded-xl px-3 py-1 text-xs font-black '.$class]) }}>{{ $label }}</span>
