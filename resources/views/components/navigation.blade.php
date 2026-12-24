<nav class="bg-white" aria-label="{{ __('pub_theme::navigation.main') }}">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex min-h-16 flex-wrap items-center gap-x-1 gap-y-1 sm:gap-x-4 py-2">
            <a href="{{ route('home') }}"
                class="inline-flex min-h-[44px] min-w-0 max-w-full items-center rounded-md text-xl font-bold text-gray-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-700">
                <span class="min-w-0 break-words">{{ config('app.name', 'Laravel') }}</span>
            </a>

            <x-pub_theme::nav-link href="{{ route('home') }}" :active="request()->routeIs('home')">
                {{ __('pub_theme::layout.nav.home.label') }}
            </x-pub_theme::nav-link>

            @auth
                <x-pub_theme::nav-link href="{{ url('/'.app()->getLocale().'/dashboard') }}" :active="request()->is('*/dashboard')">
                    {{ __('pub_theme::layout.auth.restricted_area.label') }}
                </x-pub_theme::nav-link>

                {{-- POST con CSRF: un'uscita via GET sarebbe esposta a richieste forgiate. --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-md px-3 py-2 text-sm font-medium leading-5 text-gray-700 hover:bg-gray-50 hover:text-gray-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-700">
                        {{ __('pub_theme::auth.actions.logout.label') }}
                    </button>
                </form>
            @else
                @unless (request()->is('*/auth/login'))
                    <x-pub_theme::nav-link href="{{ url('/'.app()->getLocale().'/auth/login') }}">
                        {{ __('pub_theme::auth.actions.login.label') }}
                    </x-pub_theme::nav-link>
                @endunless
            @endauth

            <ul class="flex items-center sm:ml-auto" aria-label="{{ __('pub_theme::ui.language_switcher') }}">
                @foreach (\Mcamara\LaravelLocalization\Facades\LaravelLocalization::getSupportedLocales() as $code => $locale)
                    <li>
                        <a href="{{ \Mcamara\LaravelLocalization\Facades\LaravelLocalization::getLocalizedURL($code, null, [], true) }}"
                            lang="{{ $code }}" hreflang="{{ $code }}" @if ($code === app()->getLocale()) aria-current="true" @endif
                            @class([
                                'inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-md px-2 text-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-700',
                                'font-semibold text-primary-800 underline decoration-2 underline-offset-4' => $code === app()->getLocale(),
                                'text-gray-700 hover:text-gray-900' => $code !== app()->getLocale(),
                            ])>
                            <span aria-hidden="true">{{ strtoupper($code) }}</span><span class="sr-only">{{ ucfirst($locale['native']) }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</nav>
