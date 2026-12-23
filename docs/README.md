---
created: 2026-01-20
title: "Theme Zero — scopo"
type: readme
theme: Zero
status: active
updated: 2026-12-23
qmd: "theme zero scopo tema pubblico attivo pub_theme adm_theme vestito blade tailwind alpine flowbite vite nessun php folio login widget mail layouts"
merged_from:
  - bmad/scopo.md
  - bmad/purpose.md
  - bmad/README.md
  - bmad/readme-en.md
  - bmad/theme-overview.md
  - bmad/philosophy.md
  - bmad/comprehensive-theme-analysis.md
  - analisi-completa-tema.md
  - bmad/theme-documentation.md
  - bmad/themes-system-complete-guide.md
  - wiki/concepts/theme-zero-operating-focus.md
  - wiki/overview.md
  - wiki/overviews/overview.md
  - wiki/README.md
  - glossary.md
  - concepts/README.md
  - architecture/README.md
---

# Theme Zero — scopo

## Perche' esiste

**Zero e' il "vestito" del front office**: markup Blade, token di stile, pipeline Vite,
layout email e testi di interfaccia. Non decide cosa e' una pagina ne' quale dato mostrare:
dati e interazioni arrivano dai moduli (in primis il `LoginWidget` del modulo User).
Filosofia in una riga: **tema = vestito, moduli = corpo, Xot = ossatura**.

Il [manifest](../theme.json) registra Zero come tema pubblico attivo. Il tenant deve abilitare la registrazione del tema pubblico perché il CMS risolva il namespace `pub_theme`.

## Pagine pubbliche e accesso

Le pagine Folio sono montate da [Cms](../../../Modules/Cms/app/Providers/FolioVoltServiceProvider.php) con il prefisso della lingua.
`/{lingua}` e `/{lingua}/home` condividono la [pagina di accesso al servizio](../resources/views/pages/home.blade.php).
Chi ha già una sessione segue il collegamento all'area riservata attraverso [la rotta di ingresso](../../../routes/web.php).
La pagina mostra il modulo di contatto solo se l'applicazione fornisce la rotta `contact.store`.

Login e registrazione applicano `guest`. Il [layout principale](../resources/views/components/layouts/main.blade.php)
rende gli stili inseriti nello stack `head` e carica Livewire prima degli script Filament.
Livewire inizializza Alpine. La build Vite deve pubblicare manifest e asset sotto `themes/Zero` nella radice web.

### Recupero password

Le due rotte Folio sono definite nel modulo User. `password.request` monta
[ForgotPasswordWidget](../../../Modules/User/app/Filament/Widgets/Auth/ForgotPasswordWidget.php)
su `/{lingua}/auth/password/reset`. Il messaggio di invio è uguale per tutti gli indirizzi.
`password.reset` passa il segmento del link al
[ResetPasswordWidget](../../../Modules/User/app/Filament/Widgets/Auth/ResetPasswordWidget.php).
Lo slot `sensitive` del layout omette gli URL canonici e Open Graph e imposta
`no-referrer` e `noindex` sulla pagina che contiene il token.
Per le prove usare esclusivamente link sintetici ed evitare di registrare gli URL dei destinatari.

## Verifiche nel monorepo

Il [controllo PHPStan completo](../../../../docs/wiki/concepts/phpstan-toolchain-integrity.md) include `Themes` nei [percorsi configurati](../../../phpstan.neon). Con `analyse Modules` si escludono i temi.

Prima di Pest verificare le connessioni secondo la [guida ai test](../../../../docs/rules/eseguire-i-test-rule.md). Per controllare i [confini del tema](../tests/Unit/ThemeBoundariesTest.php) e i [layout delle email](../tests/Unit/MailLayoutsTest.php) dalla radice del monorepo eseguire

```bash
cd laravel
./vendor/bin/pest --test-directory=Themes/Zero/tests Themes/Zero/tests
```

- In `stories/`: [salute della docs, 2026-10-08](stories/zero-docs-health.story.md), [audit documentazione](stories/docs-theme-zero-audit.story.md), [audit indice](stories/docs-index-audit.story.md), [pulizia marker di conflitto](stories/zero-conflict-markers-cleanup.story.md), [restyling login](stories/auth-login-ui-ux-redesign.story.md).
- In `bmad/stories/`: [gate PHPStan e swarm](bmad/stories/quality-gates-phpstan-swarm.story.md), [dedup e frontmatter](bmad/stories/theme-docs-dedup-frontmatter.story.md).

## Componenti

| Parte | Contenuto | Dove |
|---|---|---|
| Layout | `layouts.main`, `layouts.guest`, `layouts.auth`, `layouts.app` + `layouts/app.blade.php` | `resources/views/components/layouts/`, `resources/views/layouts/` |
| Pagine Folio | `index`, `home`, `auth/login`, `auth/register` | `resources/views/pages/` |
| Blocchi | hero, cta, features, stats, testimonials, links, navigation, sidebar | `resources/views/components/blocks/` |
| Componenti | `navigation`, `nav-link`, `responsive-nav-link`, `ui/logo` | `resources/views/components/` |
| Override Filament | vista del widget di login | `resources/views/filament/widgets/auth/login.blade.php` |
| Asset | Tailwind 3.4, Alpine 3, Flowbite (`^1.8.1`), Vite 8; build in `public/` | `resources/css/app.css`, `resources/js/app.js`, `vite.config.js` |
| Mail | `base.html`, `christmas-professional.html`, `clean.html` (usato dagli inviti in produzione) | `resources/mail-layouts/`, test `tests/Unit/MailLayoutsTest.php` |
| Lingue | it, en, de (completi), es (parziale) | `lang/` |
| PHP | nessuno: `app/` contiene solo `.gitkeep` | test `tests/Unit/ThemeBoundariesTest.php` |

## Documenti chiave

- [Decisioni su autenticazione, asset e confini del tema](adr/README.md)
- [Layout delle email](digests/stories-log.md)
- [Grafici](wiki/concepts/jpgraph-guide.md)
- [Regole per la documentazione](../../../../docs/rules/convenzione-file-md-rule.md) e [istruzioni per la wiki](wiki/AGENTS.md)

## Story

- In `stories/`: [audit e organizzazione delle docs dei temi](digests/stories-log.md), [salute della docs](digests/stories-log.md), [audit documentazione](digests/stories-log.md), [audit indice](digests/stories-log.md), [pulizia marker di conflitto](digests/stories-log.md), [restyling login](digests/stories-log.md), [testi blade senza stringhe fisse](digests/stories-log.md), [HTML pulito delle e-mail](digests/stories-log.md).
- Gate e organizzazione: [gate PHPStan e swarm](digests/stories-log.md), [run themes-zero](digests/stories-log.md), [dedup e frontmatter](stories/2028-theme-docs-dedup-frontmatter.story.md), [organizzazione docs](digests/stories-log.md).

## Regole in breve

1. Solo presentazione: Blade, CSS/JS, mail-layouts, traduzioni. Niente Action/modelli in `app/`.
2. Comportamento Filament nuovo: prima il mirror `XotBase*` in Xot, poi l'override di vista qui.
3. Niente testo hardcoded: `__('pub_theme::<file>.<chiave>')`.
4. Lo stack reale e' Tailwind **3.4** + Alpine + Flowbite: non documentare Tailwind 4 / Flux.
