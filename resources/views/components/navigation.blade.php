<nav class="bg-white shadow-sm">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex min-h-16 flex-wrap items-center gap-x-6 gap-y-1 py-2">
            <a href="{{ route('home') }}"
                class="inline-flex min-h-[44px] min-w-0 max-w-full items-center rounded-md text-xl font-bold text-gray-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-700">
                <span class="min-w-0 break-words">{{ config('app.name', 'Laravel') }}</span>
            </a>

            <x-pub_theme::nav-link href="{{ route('home') }}" :active="request()->routeIs('home')">
                {{ __('pub_theme::layout.nav.home.label') }}
            </x-pub_theme::nav-link>

            @auth
                <x-pub_theme::nav-link href="{{ url('/'.app()->getLocale().'/dashboard') }}">
                    {{ __('pub_theme::layout.auth.restricted_area.label') }}
                </x-pub_theme::nav-link>
            @else
                @unless (request()->is('*/auth/login'))
                    <x-pub_theme::nav-link href="{{ url('/'.app()->getLocale().'/auth/login') }}">
                        {{ __('pub_theme::auth.actions.login.label') }}
                    </x-pub_theme::nav-link>
                @endunless
            @endauth
        </div>
    </div>
</nav>
