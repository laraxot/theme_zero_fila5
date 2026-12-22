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

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Styles -->
    @livewireStyles
    @filamentStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'],'themes/Zero')
    
    <!-- Custom Styles -->
    @stack('styles')
</head>
<body class="h-full font-sans antialiased bg-gray-50">
    <!-- Skip to main content for accessibility -->
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 bg-blue-600 text-white px-4 py-2 rounded-md z-50">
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
    <footer class="bg-gray-800 text-white py-8 mt-auto">
        @if(isset($footer))
            {{ $footer }}
        @else
            <div class="container mx-auto px-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Company Info -->
                    <div>
                        <h3 class="text-lg font-semibold mb-4">{{ config('app.name', 'Laravel') }}</h3>
                        <p class="text-gray-300 text-sm">
                            {{ __('pub_theme::layout.footer.description.description') }}
                        </p>
                    </div>

                    <!-- Quick Links -->
                    <div>
                        <h3 class="text-lg font-semibold mb-4">{{ __('pub_theme::layout.footer.quick_links.title') }}</h3>
                        <ul class="space-y-2 text-sm">
                            <li><a href="{{ route('home') }}" class="text-gray-300 hover:text-white transition-colors">{{ __('pub_theme::layout.nav.home.label') }}</a></li>
                            {{-- WCAG 2.4.4 / 3.2.6 (#512): niente link a "#", solo rotte esistenti --}}
                            @if (Route::has('about'))
                                <li><a href="{{ route('about') }}" class="text-gray-300 hover:text-white transition-colors">{{ __('pub_theme::layout.nav.about.label') }}</a></li>
                            @endif
                            @if (Route::has('contact'))
                                <li><a href="{{ route('contact') }}" class="text-gray-300 hover:text-white transition-colors">{{ __('pub_theme::layout.nav.contact.label') }}</a></li>
                            @endif
                        </ul>
                    </div>

                    <!-- Contact Info -->
                    {{-- WCAG 3.2.6 (#512): l'aiuto e' vero o non c'e'. Contatti solo da
                         xra.public_contacts, mai inventati; stessa posizione in main e guest. --}}
                    @php
                        $publicEmail = config('xra.public_contacts.email');
                        $publicPhone = config('xra.public_contacts.phone');
                        $publicEmail = is_string($publicEmail) && filter_var($publicEmail, FILTER_VALIDATE_EMAIL) !== false ? $publicEmail : null;
                        $publicPhone = is_string($publicPhone) && trim($publicPhone) !== '' ? trim($publicPhone) : null;
                    @endphp
                    @if ($publicEmail !== null || $publicPhone !== null)
                        <div>
                            <h3 class="text-lg font-semibold mb-4">{{ __('pub_theme::layout.footer.contact.title') }}</h3>
                            <ul class="text-sm text-gray-300 space-y-2">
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

                <!-- Copyright -->
                <div class="border-t border-gray-700 mt-8 pt-8 text-center text-sm text-gray-300">
                    <p>&copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}. {{ __('pub_theme::layout.footer.rights.label') }}</p>
                </div>
            </div>
        @endif
    </footer>

    <!-- Scripts -->
    @filamentScripts(withCore: true)
    @stack('scripts')
    
    <!-- Alpine.js -->
    <!-- <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script> -->
    
    <!-- Custom Scripts -->
    @stack('custom-scripts')
</body>
</html> 
