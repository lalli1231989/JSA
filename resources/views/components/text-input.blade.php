@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'w-full rounded-lg border-slate-300 bg-white text-slate-800 shadow-sm focus:border-sky-500 focus:ring-sky-500']) }}>
