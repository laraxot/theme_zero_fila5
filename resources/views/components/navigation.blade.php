<nav class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-4 sm:px-6 lg:px-8">
    <a href="{{ url('/'.app()->getLocale()) }}" class="min-w-0 text-xl font-bold text-gray-900">
        {{ config('app.name') }}
    </a>
    @auth
        <a href="{{ url('/'.app()->getLocale().'/dashboard') }}" class="py-2 font-semibold text-blue-800 underline">
            {{ __('pub_theme::layout.auth.restricted_area.label') }}
        </a>
    @else
        @unless (request()->is('*/auth/login'))
            <a href="{{ url('/'.app()->getLocale().'/auth/login') }}" class="py-2 font-semibold text-blue-800 underline">
                {{ __('pub_theme::auth.actions.login.label') }}
            </a>
        @endunless
    @endauth
</nav>
