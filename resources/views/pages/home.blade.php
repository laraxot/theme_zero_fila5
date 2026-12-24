<x-layouts.main>
    <x-slot name="title">{{ __('pub_theme::layout.nav.home.label') }} · {{ config('app.name') }}</x-slot>
    <x-slot name="description">{{ __('pub_theme::layout.footer.description.description') }}</x-slot>
    <x-slot name="canonical">{{ url('/'.app()->getLocale()) }}</x-slot>

    <section class="mx-auto max-w-3xl px-4 py-12 sm:py-20">
        <h1 class="text-3xl font-bold text-gray-900 sm:text-5xl">{{ config('app.name') }}</h1>
        <p class="mt-4 text-lg text-gray-700">{{ __('pub_theme::layout.footer.description.description') }}</p>
        <div class="mt-8 flex flex-wrap items-center gap-4">
            <a class="inline-flex min-h-[44px] items-center rounded-lg bg-primary-700 px-5 py-3 font-semibold text-white hover:bg-primary-800"
                href="{{ auth()->check() ? url('/'.app()->getLocale().'/dashboard') : url('/'.app()->getLocale().'/auth/login') }}">
                {{ auth()->check() ? __('pub_theme::layout.auth.restricted_area.label') : __('pub_theme::auth.actions.login.label') }}
            </a>
            @if (auth()->guest() && app(\Modules\User\Actions\Auth\IsPublicRegistrationEnabledAction::class)->execute())
                <a class="inline-flex min-h-[44px] items-center font-semibold text-primary-800 underline underline-offset-4" href="{{ url('/'.app()->getLocale().'/auth/register') }}">
                    {{ __('pub_theme::auth.actions.register_now.label') }}
                </a>
            @endif
        </div>
    </section>

    @if (Route::has('contact.store'))
        <section id="contact" class="py-16 bg-gray-50">
            <div class="container mx-auto px-4">
                <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">
                    {{ __('pub_theme::home.contact.title.title') }}
                </h2>

                <div class="max-w-2xl mx-auto">
                    {{-- Errori accessibili (quaeris-tv/base_quaeris_fila5#521, WCAG
                         3.3.1/3.3.3/4.1.3): riepilogo annunciato (role=alert) con
                         link ai campi, messaggio associato al campo
                         (aria-invalid + aria-describedby), valori conservati con
                         old() per correggere senza perdere i dati. --}}
                    <form class="space-y-6" method="post" action="{{ route('contact.store') }}">
                        @csrf
                        @if ($errors->any())
                            <div role="alert" class="border border-red-700 bg-red-50 rounded-md p-4">
                                <p class="font-semibold text-red-800">{{ __('pub_theme::home.form.errors.title') }}</p>
                                <ul class="list-disc ml-5 mt-2 text-red-800">
                                    @foreach (['name', 'email', 'message'] as $field)
                                        @error($field)
                                            <li><a href="#{{ $field }}" class="underline">{{ $message }}</a></li>
                                        @enderror
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">{{ __('pub_theme::home.form.name.label') }} <span class="text-gray-600">{{ __('pub_theme::home.form.required') }}</span></label>
                                <input type="text" id="name" name="name" autocomplete="name" required value="{{ old('name') }}" @error('name') aria-invalid="true" aria-describedby="name-error" @enderror class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                @error('name')<p id="name-error" class="mt-2 text-sm text-red-700"><span aria-hidden="true">✗</span> {{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">{{ __('pub_theme::home.form.email.label') }} <span class="text-gray-600">{{ __('pub_theme::home.form.required') }}</span></label>
                                <input type="email" id="email" name="email" autocomplete="email" required value="{{ old('email') }}" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                @error('email')<p id="email-error" class="mt-2 text-sm text-red-700"><span aria-hidden="true">✗</span> {{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-2">{{ __('pub_theme::home.form.message.label') }} <span class="text-gray-600">{{ __('pub_theme::home.form.required') }}</span></label>
                            <textarea id="message" name="message" rows="4" required @error('message') aria-invalid="true" aria-describedby="message-error" @enderror class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('message') }}</textarea>
                            @error('message')<p id="message-error" class="mt-2 text-sm text-red-700"><span aria-hidden="true">✗</span> {{ $message }}</p>@enderror
                        </div>
                        <div class="text-center">
                            <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors">
                                {{ __('pub_theme::home.form.submit.label') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    @endif
</x-layouts.main>
