# BlokForge — block constructor for Laravel

Typed content blocks with a **per-block live preview** editor, one identical admin
across projects, and a base front-end theme recoloured with CSS variables.

Status: **v0.1 scaffold** — package skeleton, contracts and the first block
definitions. Blocks are being ported from the reference implementation
(26 production types) one by one; see `docs/ROADMAP.md`.

## Install (private repository)

```json
"repositories": [{ "type": "vcs", "url": "https://github.com/Ktes21/blokforge" }],
"require": { "blokforge/blocks": "^0.1" }
```

## Core ideas

- One block = one definition class (`src/Blocks/`): field schema, editor form,
  front template, photo slots and a **data schema version** (`_v` in block JSON).
  The package must read every older data version; unknown block types are never
  deleted (see `src/Data/`).
- Admin views are **not published** into projects — the editor is identical
  everywhere and updates with the package.
- Front theme has two levels: CSS variables (`--cb-*`) and, when needed,
  per-block template overrides in the project.
- Buttons are structured actions, not raw URLs: `none|link|page|form|tel|anchor|file`.
- Forms live in **one registry** (`config/constructor.php` → `forms`, or
  `FormsRegistry::register()`). The package ships one base form, `lead`
  (name, phone, comment, consent; sent to the project e-mail from settings).
  A project developer adds a form definition to the same registry and it
  automatically appears in every "Form" select in the editor.

## License

Proprietary. All rights reserved — see `LICENSE.md`.
