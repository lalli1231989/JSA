@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center rounded-md bg-sky-100 px-3 py-2 text-sm font-semibold leading-5 text-sky-800 transition duration-150 ease-in-out'
            : 'inline-flex items-center rounded-md px-3 py-2 text-sm font-semibold leading-5 text-slate-600 hover:bg-slate-100 hover:text-slate-800 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
