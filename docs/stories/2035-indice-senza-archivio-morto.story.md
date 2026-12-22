---
title: "L'indice di Zero non punta a un archivio assente"
type: story
status: review
date: 2026-12-22
theme: Zero
related:
  - ../index.md
  - ../../../../Modules/Xot/docs/stories/4105-gemelli-resolve-tornati-accanto-ai-get.story.md
qmd: "bmad story theme zero index archivio morto link"
---

# L'indice di Zero non punta a un archivio assente

## Context and Problem Statement

`docs/index.md` del tema Zero rimandava a `_archive/index-legacy.md`. La cartella non esiste, e le cartelle di archivio sotto `docs/` sono vietate. Dove si recupera quel testo?

## Decision Drivers

- Un link morto manda l'agente su un percorso falso.
- La storia sta in git, non in una seconda alberatura.

## Considered Options

- Ricreare `_archive`.
- Togliere il link e dire che il testo si recupera da git.

## Decision Outcome

Chosen option: "togliere il link morto", because la cartella non c'è e non va ricreata.

### Consequences

- Good, because l'indice non promette un file assente.
- Neutral, because il contenuto storico resta recuperabile da git.

### Confirmation

- Il link `_archive/index-legacy.md` non compare più in `docs/index.md`.

## Acceptance Criteria

- [x] `docs/index.md` non cita `_archive/index-legacy.md`
- [x] Sprint key aggiornata

## Esito

- `docs/index.md` non punta più a `_archive/index-legacy.md`.
