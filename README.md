# Zero — tema frontend Laraxot

Tema frontend minimale dell’ecosistema Laraxot: base pulita con Tailwind, Vite, Flowbite e Alpine.js per applicazioni Laravel/Filament, senza partire da zero a ogni progetto.

## Perché esiste

Serve come punto di partenza leggero e coerente per il front-office delle app Laraxot: convenzioni, asset e struttura già pronti, da specializzare nel tema di progetto.

## Cosa fa

- Struttura tema con `resources/`, `public/`, `lang/`, `app/` e `theme.json`.
- Build asset con Vite, Tailwind e PostCSS (`vite.config.js`, `tailwind.config.js`, `postcss.config.js`).
- Integrazione dichiarata in `composer.json`: Flowbite e Alpine.js.
- Test e configurazione Testbench presenti in root (`tests/`, `testbench.yaml`).

## Confini — cosa non fa

- Non contiene logica di dominio: quella vive nei moduli Laraxot.
- Non è un tema civico/PA specializzato: per Design Comuni/AGID vedere il tema Sixteen.
- Contenuti, branding e pagine sono responsabilità dell’applicazione ospite.

## Stack e requisiti

- PHP/Laravel con Filament 5 (ecosistema Laraxot).
- Node per la build Vite/Tailwind.
- `composer.json`: `laraxot/theme_zero`, licenza MIT.

## Installazione e uso

Usato come tema dentro un’applicazione Laraxot (monorepo o base): si monta come tema del progetto e si compilano gli asset con la catena Vite del progetto ospite. Installazione standalone da verificare: il `composer.json` non dichiara dipendenze `require`.

## Documentazione

Indice in [`docs/README.md`](docs/README.md). Changelog in `CHANGELOG.md`.

## Sviluppo

- Branch di lavoro: `dev`.
- Prima di modificare: leggere `docs/` se presente e rispettare le convenzioni Laraxot (moduli grandi e chiari, niente duplicati di dominio).
- Contributi via issue e pull request su GitHub, con descrizione del cambiamento e verifica effettuata.

## Licenza

MIT (dichiarata in `composer.json` e file `LICENSE`).
