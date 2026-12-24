@props(['active' => false])

@php
$baseClasses = 'inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-md px-3 py-2 text-sm font-medium leading-5 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-700';
$stateClasses = $active
    ? 'bg-primary-50 text-primary-800 underline decoration-2 underline-offset-4'
    : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900';
@endphp

<a @if ($active) aria-current="page" @endif {{ $attributes->except('aria-current')->merge(['class' => $baseClasses.' '.$stateClasses]) }}>
    {{ $slot }}
</a>
