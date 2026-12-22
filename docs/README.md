---
created: 2026-01-20
title: "Theme Zero — scopo"
type: readme
theme: Zero
status: active
updated: 2026-12-22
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

Il [manifest](../theme.json) registra Zero come tema pubblico attivo. L’[indice](index.md) raccoglie le guide e le story.

## Verifiche nel monorepo

Il [controllo PHPStan completo](../../../../docs/wiki/concepts/phpstan-toolchain-integrity.md) include `Themes` nei [percorsi configurati](../../../phpstan.neon). Con `analyse Modules` si escludono i temi.

Prima di Pest verificare le connessioni secondo la [guida ai test](../../../../docs/rules/eseguire-i-test-rule.md). Per controllare i [confini del tema](../tests/Unit/ThemeBoundariesTest.php) e i [layout delle email](../tests/Unit/MailLayoutsTest.php) dalla radice del monorepo eseguire

```bash
cd laravel
./vendor/bin/pest --test-directory=Themes/Zero/tests Themes/Zero/tests
```

## Componenti

| Parte | Contenuto | Dove |
|---|---|---|
| Layout | `layouts.main`, `layouts.guest`, `layouts.auth`, `layouts.app` + `layouts/app.blade.php` | `resources/views/components/layouts/`, `resources/views/layouts/` |
| Pagine Folio | `index`, `home`, `auth/login` | `resources/views/pages/` |
| Blocchi | hero, cta, features, stats, testimonials, links, navigation, sidebar | `resources/views/components/blocks/` |
| Componenti | `navigation`, `nav-link`, `responsive-nav-link`, `ui/logo` | `resources/views/components/` |
| Override Filament | vista del widget di login | `resources/views/filament/widgets/auth/login.blade.php` |
| Asset | Tailwind 3.4, Alpine 3, Flowbite (`^1.8.1`), Vite 8; build in `public/` | `resources/css/app.css`, `resources/js/app.js`, `vite.config.js` |
| Mail | `base.html`, `christmas-professional.html`, `clean.html` (usato dagli inviti in produzione) | `resources/mail-layouts/`, test `tests/Unit/MailLayoutsTest.php` |
| Lingue | it, en, de (completi), es (parziale) | `lang/` |
| PHP | nessuno: `app/` contiene solo `.gitkeep` | test `tests/Unit/ThemeBoundariesTest.php` |

## Documenti chiave

- [Decisioni su autenticazione, asset e confini del tema](adr/README.md)
- [Layout delle email](stories/2029-clean-html-ripristinato-e-protetto-da-un-test.story.md)
- [Grafici](wiki/concepts/jpgraph-guide.md)
- [Regole per la documentazione](../../../../docs/rules/convenzione-file-md-rule.md) e [istruzioni per la wiki](wiki/AGENTS.md)

## Story

- In `stories/`: [audit e organizzazione delle docs dei temi](stories/0005-docs-temi-audit-organizzazione.story.md), [salute della docs](stories/0010-zero-docs-health.story.md), [audit documentazione](stories/0006-docs-theme-zero-audit.story.md), [audit indice](stories/0004-docs-index-audit.story.md), [pulizia marker di conflitto](stories/0008-zero-conflict-markers-cleanup.story.md), [restyling login](stories/0001-auth-login-ui-ux-redesign.story.md), [testi blade senza stringhe fisse](stories/0003-blade-i18n-no-hardcoded-text.story.md), [HTML pulito delle e-mail](stories/2029-clean-html-ripristinato-e-protetto-da-un-test.story.md).
- Gate e organizzazione: [gate PHPStan e swarm](stories/2027-quality-gates-phpstan-swarm.story.md), [run themes-zero](stories/2031-quality-gates-phpstan-swarm-gate-themes-zero-run.story.md), [dedup e frontmatter](stories/2028-theme-docs-dedup-frontmatter.story.md), [organizzazione docs](stories/2030-docs-organization.story.md).

## Regole in breve

1. Solo presentazione: Blade, CSS/JS, mail-layouts, traduzioni. Niente Action/modelli in `app/`.
2. Comportamento Filament nuovo: prima il mirror `XotBase*` in Xot, poi l'override di vista qui.
3. Niente testo hardcoded: `__('pub_theme::<file>.<chiave>')`.
4. Lo stack reale e' Tailwind **3.4** + Alpine + Flowbite: non documentare Tailwind 4 / Flux.
