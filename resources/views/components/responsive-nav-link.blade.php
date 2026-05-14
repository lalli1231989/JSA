@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full rounded-md bg-sky-100 px-4 py-2 text-start text-base font-semibold text-sky-800 transition duration-150 ease-in-out'
            : 'block w-full rounded-md px-4 py-2 text-start text-base font-semibold text-slate-600 hover:bg-slate-100 hover:text-slate-800 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
