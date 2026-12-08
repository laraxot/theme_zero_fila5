---
title: "Contratti — Theme Zero"
type: index
owner: Zero
updated: 2026-11-24
qmd: "Theme Zero contract presentation-contract assenti viste Blade anonime"
---

# Contratti — Theme Zero

Standard: [contract-authoring-standard](../../../../Modules/Xot/docs/contracts/contract-authoring-standard.md) (sezione «Contratti non-Action»).

## Stato

**Nessun contract in Zero.** Motivo: il tema non ha Action di dominio (`app/` contiene solo `.gitkeep`) e le sue superfici sono viste Blade anonime (`resources/views/components/layouts/*`, `components/blocks/*`, `pages/*`) senza classe PHP: un `presentation-contract` richiede `contract: <FQCN>` e un `@see` dalla classe, che qui non esistono. I contratti applicativi stanno nei moduli. Il vecchio segnaposto `BC-T01` («Render layout autenticato», «da scrivere») è stato rimosso dall'indice perché non descriveva comportamento implementato.

Se una vista del tema diventasse un componente con classe (`View\Components\...`), scrivere allora un `presentation-contract` con `type: presentation-contract` e `contract: <FQCN>`.

## File presenti

- [INDEX.md](INDEX.md): registro operativo e backlog

<!-- harness:owner-map:v1 -->
## Harness — behavioral contracts e prove

Owner: **Themes/Zero** (repository Git potenzialmente indipendente). [Decisione root](https://github.com/festionali/base_restaurant_fila5/blob/dev/docs/adr/harness-adoption.md) · [Xot ADR harness 0018](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0018-agent-harness.md) · [Xot governance 0012](https://github.com/festionali/base_restaurant_fila5/blob/dev/laravel/Modules/Xot/docs/adr/0012-behavioral-contract-governance.md) · [#95](https://github.com/festionali/base_restaurant_fila5/issues/95) · [Indice gemello](../adr/README.md).

Per Action che persistono, chiamano servizi o producono side effect: `docs/contracts/<action>.md` con sei sezioni Input/Output/Invarianti/Effetti collaterali/Errori/Non fa, docblock `@see` + `@contract`, ID invarianti stabili e `->group('<ID>')` in Pest. Per un tema presentation-only usare solo contratti UI fondati sul codice; non creare Action fittizie.

Le viste Blade anonime non sono Action di dominio: non produrre falsi behavioral contract. Il README attuale già descrive l'assenza di Action con classe.

**Task contract:** Story BMAD dell'owner, con `scope`, `must_not_change`, `evidence`, `approval_required` nei task rischiosi. **Verifica documentale:** `php .harness/bin/verify` dal repository base; **prova funzionale:** test Pest dell'owner e browser E2E, indipendenti. Assenza di gruppo Pest oppure suite non eseguita = **NON DIMOSTRATO**, mai PASS presunto.
