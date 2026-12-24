{{--
    Pagina del front office con intestazione facoltativa. Il documento (head, CSS, script, navigazione, main) e' di
    layouts.main: qui c'era un frammento senza documento, e le pagine che lo usano uscivano senza stile ne' script (#1293).
--}}
<x-pub_theme::layouts.main
    :title="$title ?? null"
    :description="$description ?? $metaDescription ?? null"
    :sensitive="$sensitive ?? null"
>
    @isset($header)
        <div class="border-b border-gray-200 bg-white">
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                {{ $header }}
            </div>
        </div>
    @endisset

    {{ $slot }}
</x-pub_theme::layouts.main>
