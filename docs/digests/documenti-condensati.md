---
title: "Documenti condensati"
type: digest
status: active
qmd: "documenti condensati tetto 100 md"
---

# Documenti condensati

Voci condensate per il tetto di 100 `.md` (ADR Xot 0045). Testo integrale: `git show e3394e478b3d:docs/<file>` nel repo del pacchetto (serve la storia: `git fetch --unshallow`).

## Changelog

`bmad/changelog.md` · superseded · 2026-10-08

Tutte le variazioni importanti di Zero saranno generate automaticamente da semantic-release.

---

<!-- Merged from changelog.md, which collided with this file on case-insensitive filesystems. -->

Version history for Zero theme. Follows Semantic Versioning (MAJOR.MINOR.PATCH).

**Release Strategy**

- **Semantic Versioning**: MAJOR.MINOR.PATCH (e.g., 1.2.3)
- **Source**: Git tags + conventional commits
- **Auto-generation**: Potential via `.releaserc.json` (commitizen)
- **Documentation**: Maintained in this file + root changelog.md
- **Breaking changes**: Always marked with ⚠️ emoji […]
