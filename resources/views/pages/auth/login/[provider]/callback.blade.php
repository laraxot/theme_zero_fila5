<?php

declare(strict_types=1);

use Livewire\Volt\Component;
use Modules\User\Actions\Socialite\ProcessCallbackAction;

use function Laravel\Folio\name;

name('oauth.callback');

/*
 * Il callback OAuth e' una pagina Folio del tema attivo: la policy e la logica
 * restano nel modulo User, mentre il tema fornisce soltanto l'ingresso HTTP.
 */
new class extends Component {
    public function mount(string $provider): void
    {
        if (! in_array($provider, ['google', 'microsoft', 'github', 'auth0'], true)) {
            abort(404);
        }

        $lang = request()->route('lang');
        $response = app(ProcessCallbackAction::class)->execute(
            is_string($lang) ? $lang : (string) app()->getLocale(),
            $provider,
        );

        $this->redirect($response->getTargetUrl());
    }
};
?>

{{-- La pagina esegue il redirect nel mount e non deve renderizzare contenuto. --}}
@volt('auth.login.oauth-callback')
    <div aria-hidden="true"></div>
@endvolt
