<?php

declare(strict_types=1);

use function Safe\file_get_contents;

test('Zero navigation keeps the named home route visible without JavaScript', function (): void {
    $view = file_get_contents(dirname(__DIR__, 2).'/resources/views/components/navigation.blade.php');

    expect($view)->toContain('flex-wrap', 'min-h-16', 'min-w-0', 'break-words', 'min-h-[44px]')
        ->toContain("route('home')", "request()->routeIs('home')", '<x-pub_theme::nav-link')
        ->toContain('focus-visible:outline-primary-700')
        ->not->toContain('hidden sm:', "url('/')");
});

test('Zero nav links expose only the current page and keep a visible focus indicator', function (): void {
    $view = file_get_contents(dirname(__DIR__, 2).'/resources/views/components/nav-link.blade.php');

    expect($view)->toContain("@props(['active' => false])")
        ->toContain('@if ($active) aria-current="page" @endif')
        ->toContain("->except('aria-current')")
        ->toContain('min-h-[44px]', 'min-w-[44px]', 'focus-visible:outline-primary-700')
        ->toContain('bg-primary-50 text-primary-800 underline', 'text-gray-700')
        ->not->toContain('focus:outline-none');
});
