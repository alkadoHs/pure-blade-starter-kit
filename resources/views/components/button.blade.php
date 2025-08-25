@props(["variant" => "primary"])

@php
    $styleClasses = \Illuminate\Support\Arr::toCssClasses([
    'w-full px-3 py-2 rounded-none focus:ring-2  focus:ring-offset-2 cursor-pointer',
    match ($variant) {
        'primary' => 'text-white bg-blue-500/70 hover:bg-blue-800/70 focus:bg-blue-800/70 focus:ring-blue-600/80 focus:ring-offset-zinc-900 dark:focus:ring-offset-zinc-900',
        'secondary' => 'text-zinc-900 bg-zinc-200/70 hover:bg-zinc-300/70 focus:bg-zinc-300 focus:ring-zinc-400 focus:ring-offset-zinc-900 dark:text-white dark:bg-zinc-700/60 dark:hover:bg-zinc-600 dark:focus:bg-zinc-600 dark:focus:ring-zinc-500 dark:focus:ring-offset-zinc-900',
        'danger' => 'text-white bg-red-500/70 hover:bg-red-800 focus:bg-red-800 focus:ring-red-600 focus:ring-offset-zinc-900 dark:focus:ring-offset-zinc-900',
        'outline' => 'text-zinc-900 border border-blue-400 bg-transparent hover:bg-zinc-100 focus:bg-zinc-100 focus:ring-blue-400 focus:ring-offset-blue-900 dark:text-white dark:border-blue-600 dark:hover:bg-zinc-700/60 dark:focus:bg-zinc-700/60 dark:focus:ring-zinc-500 dark:focus:ring-offset-zinc-900',
        'default' => 'text-zinc-900 bg-zinc-200/70 hover:bg-zinc-300 focus:bg-zinc-300 focus:ring-zinc-400 focus:ring-offset-zinc-900 dark:text-white dark:bg-zinc-700/60 dark:hover:bg-zinc-600 dark:focus:bg-zinc-600 dark:focus:ring-zinc-500 dark:focus:ring-offset-zinc-900',
        default => $variant,
    },
    ])
@endphp

<button type="submit" {{ $attributes->merge(["class" => $styleClasses]) }}>{{ $slot }}</button>