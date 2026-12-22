# BlokForge — block constructor for Laravel

Typed content blocks with a **per-block live preview** editor, one identical admin
across projects, and a base front-end theme recoloured with CSS variables.

Status: **1.0.0** — full package: 35 block definitions, schema-driven
editor UI with live preview, forms registry, preview engine, media
uploads with slot checks, demo stand. See `docs/ROADMAP.md` and
`CHANGELOG.md`.

## Install (private repository)

```json
"repositories": [{ "type": "vcs", "url": "https://github.com/Ktes21/blokforge" }],
"require": { "blokforge/blocks": "^0.1" }
```

## Editor

The editor is served by the package at `{prefix}/{carrier}/{id}/blocks`
(see `config/constructor.php` → `admin`): one card per block — content
form on the left (generated from the block's field schema, with required
fields marked), live preview on the right, refreshed 700 ms after the
last change and rendered with the project's own front templates. Cards
support drag order, duplicate, collapse, enable/disable and delete;
the add modal lists all 35 types with search. Photos upload through the
package media endpoint (visible validation errors, slot-size warnings);
fresh photos appear in the preview before saving. Unknown-type blocks
and blocks with data newer than the package are shown read-only and are
never deleted or rewritten on save.

## Demo stand

Enable `constructor.demo.enabled` and open `/blokforge-demo`: every
block rendered from sample data, with three switchable test themes
(default / dark accent / narrow). Development only.

## Tests

```bash
vendor/bin/phpunit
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
