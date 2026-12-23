---
title: "Story condensate"
type: digest
status: active
qmd: "story chiuse condensate decisione esito log"
---

# Story condensate

Voci condensate per il tetto di 100 `.md` (ADR Xot 0045). Testo integrale: `git show e3394e478b3d:docs/<file>` nel repo del pacchetto (serve la storia: `git fetch --unshallow`).

## Zero theme - Redesign UI/UX pagina login (/it/auth/login)

`stories/0001-auth-login-ui-ux-redesign.story.md` · done · 2026-09-17

**Context and Problem Statement**

**Decision Drivers**

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

**Considered Options**

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

**Decision Outcome**

**Contesto e motivazione**

Richiesta utente: migliorare UI/UX di `http://.../it/auth/login`, studiando e usando
gsap-skills, threejs-skills, design-dna, motion-design-skill, genjutsu, e uno skill
"ui-ux-pro-max" (poi risultato gia' installato). Processo seguito: skill `genjutsu:cast`
(pipeline motion/UX), che impone thesis validata prima di scrivere codice — thesis
proposta all'utente via domanda mood (risposta: combinare le opzioni, fiducia al
giudizio dell'agente).

**Bug reali trovati e risolti (non solo estetica)**

1. **Doppia istanza Alpine.js sitewide**: `resources/js/app.js` importava e avviava […]

## Docs zen: convenzioni .md del tema Zero

`stories/0002-docs-zen-conventions.story.md` · done · 2026-11-25

**Context and Problem Statement**

Story ombrello `laravel/Modules/Xot/docs/bmad/stories/docs-zen-conventions-swarm.story.md` (lane D).
Rumore nei docs (alias, copie, template inventati, nomi non conformi) degrada QMD e confonde gli agenti.

**Decision Drivers**

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

**Considered Options**

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

**Decision Outcome**

**Perche'**

Story ombrello `laravel/Modules/Xot/docs/bmad/stories/docs-zen-conventions-swarm.story.md` (lane D).
Rumore nei docs (alias, copie, template inventati, nomi non conformi) degrada QMD e confonde gli agenti.

**Prima / Dopo**

| Metrica | Prima | Dopo |
|---|---:|---:|
| file .md | 366 | 313 |
| copie esatte (md5) | 0 | 0 |
| nomi datati | 2 | 0 |
| nomi non kebab | 21 | 4 | […]

## Niente testi fissi nelle Blade del tema Zero (multilingua it/en/de/es)

`stories/0003-blade-i18n-no-hardcoded-text.story.md` · implemented · 2026-10-30

**Context and Problem Statement**

**Decision Drivers**

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

**Considered Options**

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

**Decision Outcome**

**GitHub (tracciamento)**

| Tipo | Repo | # | Stato |
|------|------|---|-------|
| Issue | `laraxot/base_techplanner_fila5` | 18 | solo riferimento, nulla pubblicato |
| Discussion | `laraxot/base_techplanner_fila5` | 54 | solo riferimento, nulla pubblicato |

**Story**

Come **visitatore del sito in italiano, inglese, tedesco o spagnolo**,
voglio **leggere ogni testo delle viste del tema Zero nella mia lingua**,
cosi' che **una frase scritta dentro una Blade non esca uguale in ogni lingua**.

**Scopo […]**

## Docs index audit — Theme Zero

`stories/0004-docs-index-audit.story.md` · done · 2026-10-08

**BMAD phase:** Build (docs-only maintenance, no application code).

Audit of `Themes/Zero/docs/` (213 `.md` files). Rewrote `docs/index.md` as the single
topic-organized entry point covering all 213 files, without deleting, renaming or moving
any existing file. Detected duplicate/superseded clusters (exact md5 duplicates, deprecated
snake_case stubs, uppercase/lowercase twins, redundant index files, historic conflict-resolution
family) and grouped them under "Storico / da consolidare" in the new index, each still linked
at its original path per `docs-archive-policy.md`. Verified via link-vs-filesystem diff that
all 213 files are reachable from `index.md`.

## Audit e organizzazione delle docs dei temi

`stories/0005-docs-temi-audit-organizzazione.story.md` · done · 2026-10-21

> **Aggiornamento 2026-10-21 (docs-temi).** Questa story resta valida per audit,
> segreti e moduli assenti. La scelta dell'indice è superata: `docs/index.md` è
> l'indice canonico, `README.md` l'ingresso umano e `index-pointer.md` un alias;
> `INDEX.md` è stato assorbito. `laravel/Themes` contiene anche One e Three
> (skeleton), non solo Zero. Esito e numeri finali:
> stories/2030-docs-organization.story.md.

Fase BMAD: Analisi, poi Build. Solo documentazione in `laravel/Themes/Zero/docs/`; nessun file PHP, Blade o JS toccato. Lane DOCS-TEMI di uno swarm: gli altri perimetri (moduli, prompt) non sono stati toccati.

## Audit e correzione docs/ — Theme Zero (2026-09-11)

`stories/0006-docs-theme-zero-audit.story.md` · done · 2026-09-11

**Context and Problem Statement**

Nessun epic tecnico reale esiste per `Themes/Zero` (stesso ragionamento gia'
verificato per i moduli in `Modules/Xot/docs/stories/_TEMPLATE.story.md`), e
non e' stata aperta una issue/discussion GitHub per questo lavoro specifico:
inventarne una violerebbe la regola "mai fabbricare precedenti/riferimenti non
verificati". La story resta identificata da `slug` (univoco per costruzione)
finche' non viene aperta una issue reale.

**Decision Drivers**

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

**Considered Options**

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

**Decision Outcome**

**Story**

Come manutentore del monorepo, voglio un audit reale (non assunto) di
`Themes/Zero/docs/`, cosi' che la documentazione del tema — mai toccata prima […]

## Cleanup marker di conflitto committati — Theme Zero (2026-09-22)

`stories/0008-zero-conflict-markers-cleanup.story.md` · done · 2026-09-22

Docs-only cleanup completato: 0 marker residui in `Themes/Zero`. 1 difetto
minore identificato ma non corretto (link morti in `README.md`, sezione
"Release automation" — reintrodotti da un rewrite concorrente successivo al
mio). 1 blocco di sync non risolvibile da questo fork (oggetto mancante verso
`provtv`). Lock dei 12 file rilasciati a fine story.

## Cleanup marker di conflitto committati — Theme Zero (2026-09-22)

`stories/0009-zero-conflict-markers-cleanup-2.story.md` · done · 2026-11-03

Docs-only cleanup completato: 0 marker residui in `Themes/Zero`. 1 difetto
minore identificato ma non corretto (link morti in `README.md`, sezione
"Release automation" — reintrodotti da un rewrite concorrente successivo al
mio). 1 blocco di sync non risolvibile da questo fork (oggetto mancante verso
`provtv`). Lock dei 12 file rilasciati a fine story.

## Salute della docs del tema Zero

`stories/0010-zero-docs-health.story.md` · done · 2026-10-08

Fase BMAD: Build, solo documentazione in `laravel/Themes/Zero/docs/`. Nessun codice toccato. Chiude i punti aperti di theme-docs-dedup-frontmatter.

## PHPStan quality gate — Themes/Zero (swarm run)

`stories/2027-quality-gates-phpstan-swarm.story.md` · done · 2026-09-23

```
Note: Using configuration file /var/www/_bases/base_ptvx_fila5/laravel/phpstan.neon.
 [OK] No errors
```

**0 errori.** Nessun fatal PHP durante l'analisi (nessun caso tipo
`#[\Override]` senza metodo parent). Il modulo Themes/Zero è già pulito al
level configurato nel `phpstan.neon` condiviso.

## clean.html ripristinato da master e protetto da un test

`stories/2029-clean-html-ripristinato-e-protetto-da-un-test.story.md` · done · 2026-12-16

Chosen option: "ripristinare il file da `origin/master` e aggiungere un test", because il file torna identico a quello in
produzione e il test rende visibile una nuova cancellazione. Spostarlo in Notify cambierebbe la posizione di un file in
uso senza bisogno, e Notify ha gia' una storia azzerata piu' volte.

- `resources/mail-layouts/clean.html` ripristinato con `git show origin/master:...`: blob `d72c4de5`, lo stesso che il
  tema aveva prima della cancellazione.
- `tests/Unit/MailLayoutsTest.php`: per `base.html`, `christmas-professional.html` e `clean.html` controlla che il file
  esista e che contenga esattamente un `{{{ body }}}`, il punto in cui il pacchetto delle e-mail inserisce il testo del
  modello.
- `docs/README.md`: `clean.html` nell'elenco dei layout; il link a `bmad/mail-layouts.md`, cancellata il 01/12
  (`9b6d52b5`), sostituito con questa story.

**Consequences […]**

## Organizzazione docs — Theme Zero

`stories/2030-docs-organization.story.md` · done · 2026-11-17

**Context and Problem Statement**

**Decision Drivers**

- Richiesta utente / acceptance criteria della story
- Vincoli BMAD, second brain, Pest gate e dati sacri

**Considered Options**

- Status quo (non fare)
- Implementare come descritto nel Decision Outcome

**Decision Outcome**

**Obiettivo**

Riportare la docs del tema Zero a uno stato navigabile e verificabile: risolvere
i conflitti Git committati, scegliere un solo indice canonico, archiviare i
duplicati senza perdere contenuto, completare frontmatter/qmd e ridurre i link
rotti.

**Baseline verificata**

- 65 file `.md` contenevano 123 blocchi di conflitto Git, già committati nel repo
  annidato (`HEAD` 4bb1b3e): la docs non era leggibile né indicizzabile.
- Coppie case-only: `bmad/readme.md`/`bmad/README.md`, `INDEX.md`/`index.md`.
- Ingressi duplicati: `wiki/readme.md`/`wiki/README.md`, […]

## PHPStan quality gate — Themes/Zero (swarm run)

`stories/2031-quality-gates-phpstan-swarm-gate-themes-zero-run.story.md` · done · 2026-09-23

```
Note: Using configuration file /var/www/_bases/base_ptvx_fila5/laravel/phpstan.neon.
 [OK] No errors
```

**0 errori.** Nessun fatal PHP durante l'analisi (nessun caso tipo
`#[\Override]` senza metodo parent). Il modulo Themes/Zero è già pulito al
level configurato nel `phpstan.neon` condiviso.

## PHPStan quality gate — Themes/Zero (swarm run)

`stories/2032-quality-gates-phpstan-swarm.story.md` · done · 2026-09-23

```
Note: Using configuration file /var/www/_bases/base_ptvx_fila5/laravel/phpstan.neon.
 [OK] No errors
```

**0 errori.** Nessun fatal PHP durante l'analisi (nessun caso tipo
`#[\Override]` senza metodo parent). Il modulo Themes/Zero è già pulito al
level configurato nel `phpstan.neon` condiviso.

## Audit qualita' — tema Zero

`stories/2034-audit-qualita.story.md` · done · 2026-11-19

**Fase BMAD**: Dev + QA. **Issue**: [#64](https://github.com/laraxot/base_techplanner_fila5/issues/64).
Audit parallelo dei temi (nomi `.md` senza date, indice unico della docs, file morti, PHPStan, test).

**Risultati**

- Nomi `.md` datati: 7 file erano copie superate di file gia' rinominati senza data (5 story, `phpstan-dry-kiss-theme-guidelines`,
  `dry-kiss-best-practices`): rimossi i datati, link aggiornati.
- Duplicati esatti rimossi (link aggiornati): `analisi-completa-tema.md` (= `comprehensive-theme-analysis.md`),
  `dry-kiss-best-practices-historic.md`, `dual-label-chart-widget-implementation.md` (= `simplechartwidget-quality-analysis.md`),
  `phpstan-dry-kiss-theme-guidelines-historic.md` (= `phpstan-dry-kiss-guidelines.md`).
- Indici: rimossi `readme.md` (gemello minuscolo generico), `INDEX.md`, `index-pointer.md` (stub superati) e `00-INDEX.md` […]
