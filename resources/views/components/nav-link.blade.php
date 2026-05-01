@props(['active', 'variant' => 'default'])

@php
    $isSidebar = $variant === 'sidebar';

    $classes = $isSidebar
        ? ($active ?? false
            ? 'group flex w-full items-center justify-between border border-slate-900 bg-slate-900 px-3 py-2 text-sm font-medium text-white transition duration-150 ease-in-out hover:bg-slate-800 active:scale-[0.99] focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-500 focus-visible:ring-offset-2 focus-visible:ring-offset-white'
            : 'group flex w-full items-center justify-between border border-transparent px-3 py-2 text-sm font-medium text-slate-600 transition duration-150 ease-in-out hover:border-slate-200 hover:bg-slate-100 hover:text-slate-900 active:scale-[0.99] focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-300 focus-visible:ring-offset-2 focus-visible:ring-offset-white')
        : ($active ?? false
            ? 'inline-flex items-center border-b-2 border-indigo-400 px-1 pt-1 text-sm font-medium leading-5 text-gray-900 focus:outline-none focus:border-indigo-700 transition duration-150 ease-in-out'
            : 'inline-flex items-center border-b-2 border-transparent px-1 pt-1 text-sm font-medium leading-5 text-gray-500 hover:border-gray-300 hover:text-gray-700 focus:outline-none focus:border-gray-300 focus:text-gray-700 transition duration-150 ease-in-out');
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    <span>{{ $slot }}</span>

    @if ($isSidebar)
        <svg class="h-4 w-4 shrink-0 text-current opacity-60 transition-transform duration-150 ease-in-out group-hover:translate-x-1 group-hover:opacity-100"
            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd"
                d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 111.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                clip-rule="evenodd" />
        </svg>
    @endif
</a>
