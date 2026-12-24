<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Meta Tags Dinamici -->
    <title>{{ $title ?? config('app.name', 'Laravel') }}</title>
    @if(isset($description))
        <meta name="description" content="{{ $description }}">
    @endif
    @if(isset($keywords))
        <meta name="keywords" content="{{ $keywords }}">
    @endif

    @isset($sensitive)
        <meta name="referrer" content="no-referrer">
        <meta name="robots" content="noindex, nofollow">
    @else
        <!-- Open Graph Meta Tags -->
        @if(isset($og_image))
            <meta property="og:image" content="{{ $og_image }}">
        @endif
        <meta property="og:title" content="{{ $title ?? config('app.name', 'Laravel') }}">
        @if(isset($description))
            <meta property="og:description" content="{{ $description }}">
        @endif
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ request()->url() }}">

        <!-- Canonical URL -->
        @if(isset($canonical))
            <link rel="canonical" href="{{ $canonical }}">
        @else
            <link rel="canonical" href="{{ request()->url() }}">
        @endif
    @endisset

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    {{-- Il banner cookie si sposta in cima o in basso da uno script a fine pagina: senza attendere la fine del
         documento il primo disegno mostra il contenuto e poi lo fa scendere (CLS 0,23 a 320 px). --}}
    <link rel="expect" href="#document-end" blocking="render">

    <!-- Styles -->
    @livewireStyles
    {{-- Solo i pacchetti Filament e il banner cookie: i CSS e JS registrati dai pannelli admin (Chart da solo pesa 780 KB) qui non servono (#1296). --}}
    @php
        $filamentPackages = ['filament/filament', 'filament/support', 'filament/actions', 'filament/forms', 'filament/schemas', 'filament/tables', 'filament/notifications', 'gdpr'];
    @endphp
    @filamentStyles($filamentPackages)
    @stack('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'],'themes/Zero')

    <!-- Custom Styles -->
    @stack('styles')
</head>
<body class="min-h-full flex flex-col break-words font-sans antialiased bg-gray-50">
    <!-- Skip to main content for accessibility -->
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 bg-primary-700 text-white px-4 py-2 rounded-md z-50">
        {{ __('pub_theme::layout.skip_link.main_content.label') }}
    </a>

    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        @if(isset($header))
            {{ $header }}
        @else
            <x-navigation />
        @endif
    </header>

    <!-- Main Content -->
    <main id="main-content" tabindex="-1" class="flex-1">
        @if(isset($slot))
            {{ $slot }}
        @else
            <!-- Default content area -->
            <div class="container mx-auto px-4 py-8">
                @yield('content')
            </div>
        @endif
    </main>

    <!-- Footer -->
    <footer class="site-footer mt-auto bg-gray-800 py-8 text-white">
        @if(isset($footer))
            {{ $footer }}
        @else
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col gap-6 md:flex-row md:items-start md:justify-between">
                    <p class="text-lg font-semibold">{{ config('app.name', 'Laravel') }}</p>

                    <nav aria-label="{{ __('pub_theme::layout.footer.quick_links.title') }}">
                        <ul class="flex flex-wrap gap-x-6 gap-y-1 text-sm">
                            <li><a href="{{ url('/'.app()->getLocale()) }}" class="inline-flex min-h-[44px] items-center text-gray-200 underline-offset-4 hover:text-white hover:underline">{{ __('pub_theme::layout.nav.home.label') }}</a></li>
                            {{-- WCAG 2.4.4 / 3.2.6 (#512): niente link a "#", solo rotte esistenti --}}
                            @foreach (['about', 'contact'] as $page)
                                @if (Route::has($page))
                                    <li><a href="{{ route($page) }}" class="inline-flex min-h-[44px] items-center text-gray-200 underline-offset-4 hover:text-white hover:underline">{{ __('pub_theme::layout.nav.'.$page.'.label') }}</a></li>
                                @endif
                            @endforeach
                            {{-- Aggancio dello script del banner (Gdpr cookie-consent): riapre le preferenze. --}}
                            <li><a href="{{ url('/'.app()->getLocale().'/cookie-policy') }}" data-cookie-preferences class="inline-flex min-h-[44px] items-center text-gray-200 underline-offset-4 hover:text-white hover:underline">{{ __('cookie-consent::texts.reopen_label') }}</a></li>
                        </ul>
                    </nav>

                    {{-- WCAG 3.2.6 (#512): l'aiuto e' vero o non c'e'. Contatti solo da
                         xra.public_contacts, mai inventati; stessa posizione in ogni pagina. --}}
                    @php
                        $publicEmail = config('xra.public_contacts.email');
                        $publicPhone = config('xra.public_contacts.phone');
                        $publicEmail = is_string($publicEmail) && filter_var($publicEmail, FILTER_VALIDATE_EMAIL) !== false ? $publicEmail : null;
                        $publicPhone = is_string($publicPhone) && trim($publicPhone) !== '' ? trim($publicPhone) : null;
                    @endphp
                    @if ($publicEmail !== null || $publicPhone !== null)
                        <div>
                            <h2 class="text-base font-semibold">{{ __('pub_theme::layout.footer.contact.title') }}</h2>
                            <ul class="mt-2 space-y-2 text-sm text-gray-200">
                                @if ($publicEmail !== null)
                                    <li>{{ __('pub_theme::layout.footer.email.label', ['email' => '']) }}<a href="mailto:{{ $publicEmail }}" class="underline hover:text-white">{{ $publicEmail }}</a></li>
                                @endif
                                @if ($publicPhone !== null)
                                    <li>{{ __('pub_theme::layout.footer.phone.label', ['phone' => '']) }}<a href="tel:{{ preg_replace('/[^0-9+]/', '', $publicPhone) }}" class="underline hover:text-white">{{ $publicPhone }}</a></li>
                                @endif
                            </ul>
                        </div>
                    @endif
                </div>

                <p class="mt-6 border-t border-gray-600 pt-6 text-sm text-gray-200">&copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}. {{ __('pub_theme::layout.footer.rights.label') }}</p>
            </div>
        @endif
    </footer>

    <!-- Scripts -->
    @livewireScripts
    @filamentScripts($filamentPackages, withCore: true)
    @stack('scripts')

    <!-- Custom Scripts -->
    @stack('custom-scripts')
    <span id="document-end" hidden></span>
</body>
</html>
