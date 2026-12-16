<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Log;
use Livewire\Volt\Component;
use Modules\User\Actions\Socialite\ProcessCallbackAction;
use Modules\User\Actions\Socialite\RedirectToLoginAction;
use Modules\User\Exceptions\ProviderNotConfigured;

use function Laravel\Folio\name;

name('oauth.callback');

/*
 * Ritorno dall'SSO (module_quaeris_fila5#122, REQ-03 della gara Viveracqua).
 * Stessa pagina del tema Sixteen: la logica sta in ProcessCallbackAction del modulo User,
 * la pagina e' solo l'ingresso. I provider sono gli stessi ammessi da `oauth.redirect`
 * (Modules/User/routes/socialite.php): un provider inventato e' un 404.
 */
new class extends Component
{
    public function mount(string $provider): void
    {
        if (! in_array($provider, ['google', 'microsoft', 'github', 'auth0'], true)) {
            abort(404);
        }

        $lang = request()->route('lang');
        $lang = is_string($lang) ? $lang : (string) app()->getLocale();

        try {
            $response = app(ProcessCallbackAction::class)->execute($lang, $provider);
        } catch (ProviderNotConfigured $e) {
            // Ha gia' la sua resa: guida in debug, messaggio gentile in produzione.
            throw $e;
        } catch (\Throwable $e) {
            // Fail-safe della pagina di ritorno (#122): un guasto inatteso a
            // valle (database, collegamento, ruoli) non diventa un 500 con
            // dettagli ne' lascia la sessione a meta': si torna al login con
            // l'errore generico e nei log va solo la classe dell'eccezione
            // (il messaggio puo' contenere dati dell'utente o dell'IdP).
            Log::warning('SSO callback: errore inatteso', [
                'provider' => $provider,
                'exception' => $e::class,
            ]);
            $response = app(RedirectToLoginAction::class)->execute('auth.login-failed');
        }

        $this->redirect($response->getTargetUrl());
    }
};
?>

{{-- Pagina di solo redirect: la politica OAuth e' del modulo User, il tema ospita la rotta. --}}
@volt('auth.login.oauth-callback')
    <div aria-hidden="true"></div>
@endvolt
