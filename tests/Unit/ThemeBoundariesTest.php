<?php

declare(strict_types=1);

use function Safe\file_get_contents;

/*
 * ADR in docs/adr/: il tema Zero non contiene classi PHP (logica e modelli stanno nei moduli) e le pagine auth rendono il
 * LoginWidget del modulo User caricando il CSS compilato del pannello Filament. Test sul sorgente, senza app.
 */
test('the theme ships no PHP classes', function (): void {
    $php = [];
    foreach (['app', 'src'] as $folder) {
        $dir = dirname(__DIR__, 2).'/'.$folder;
        if (! is_dir($dir)) {
            continue;
        }
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS)) as $file) {
            if ($file instanceof SplFileInfo && $file->getExtension() === 'php') {
                $php[] = $file->getPathname();
            }
        }
    }

    expect($php)->toBe([]);
});

test('auth layout loads the Filament panel CSS for widgets rendered outside a panel', function (): void {
    $layout = file_get_contents(dirname(__DIR__, 2).'/resources/views/components/layouts/auth.blade.php');
    $login = file_get_contents(dirname(__DIR__, 2).'/resources/views/pages/auth/login.blade.php');

    expect($layout)->toContain('@filamentStyles')
        ->toContain("asset('css/filament/filament/app.css')")
        ->and($login)->toContain('Modules\User\Filament\Widgets\Auth\LoginWidget');
});

test('auth pages preserve their guest middleware and Folio route names', function (string $page, string $middleware): void {
    $view = file_get_contents(dirname(__DIR__, 2).'/resources/views/pages/auth/'.$page.'.blade.php');

    expect($view)->toStartWith('<?php');

    $header = explode('?>', $view, 2)[0];

    expect($header)->toContain("\n".$middleware, "\nname('{$page}');");
})->with([
    ['login', "middleware(['guest']);"],
    ['register', "middleware([EnsureRegistrationEnabled::class, 'guest']);"],
]);

test('localized auth pages preserve route names and widget focus targets', function (): void {
    $views = dirname(__DIR__, 2).'/resources/views';
    foreach (['login', 'register'] as $page) {
        $markup = file_get_contents($views.'/pages/auth/'.$page.'.blade.php');
        expect($markup)->toContain("name('".$page."');")
            ->toContain('id="'.$page.'-widget" tabindex="-1"');
    }

    $layout = file_get_contents($views.'/components/layouts/main.blade.php');
    expect($layout)->toContain("@stack('head')")
        ->toMatch('/@livewireScripts\s+@filamentScripts/');
});

test('the home registration link uses the public registration policy for guests', function (): void {
    $home = file_get_contents(dirname(__DIR__, 2).'/resources/views/pages/home.blade.php');
    $gate = '@if (auth()->guest() && app(\\Modules\\User\\Actions\\Auth\\IsPublicRegistrationEnabledAction::class)->execute())';

    expect(substr_count($home, '/auth/register'))->toBe(1)
        ->and($home)->toMatch('~'.preg_quote($gate, '~').'\s*<a[\s\S]*?/auth/register[\s\S]*?@endif~');
});
