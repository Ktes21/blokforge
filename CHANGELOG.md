# Changelog

All notable changes follow Semantic Versioning. Block template changes are
listed per block so projects can diff their template overrides.

## [1.0.1] - 2026-12-22

- Hotfix: demo returned 500 — in three front views directives stood
  adjacent (`@endif@if`, `@endif@endforeach`) and Blade left an orphan
  `endif` (ParseError). Fixed with one space between the directives in
  `steps_new`, `timeline` and `pricing`; regression test added
  (`BladeDirectivesTest`) so no directive may follow a word character.

## [1.0.0] - 2026-12-22

- Editor UI is real: schema-generated block cards (content form + live
  preview, 700 ms debounce, rendered with project front templates),
  add modal with search over all 35 types, drag order, duplicate,
  collapse, enable/disable, delete, save via the schema sync engine;
  unknown-type and newer-data blocks are read-only and preserved.
- Media upload endpoint wired to the editor (visible errors, slot
  warnings); preview tokens (`cbpv.invalid`) rejected on save.
- Demo stand "all blocks" with three themes; CSS lint test; block
  definition contract tests (35 definitions, schema and slot validity).
- PHPUnit green: 18 tests, 1040 assertions (PHP 8.3, PHPUnit 11).

## [Unreleased]

- Stage 1 completed in code: preview engine (schema pipeline + fresh-photo
  token substitution `cbpv.invalid`, tokens rejected on save), media
  uploads with visible validation errors, path-based storage with URL
  resolver and photo-slot size warnings, demo stand "all blocks" with
  three test themes (default / dark / narrow) behind `constructor.demo`,
  CSS lint test (no global selectors in the front theme).

- Owner's per-block editor spec applied (2026-12-12): GrodnoSTO contributes
  only the data format — all styles are written from scratch in the base
  theme. Per-block editable fields redefined: intro button has its own
  color (photo_text's does not), tiles get section background with alpha,
  section description and automatic numbering toggle, promo supports two
  photos and up to 3 colored buttons, accent is color+title+text,
  info_photo gains text+background tags, info_accent background is a color
  or a gradient (default set, never required), steps gain per-step titles
  and a colored final step, tabs gain active/inactive colors, contacts is
  a constructor of icon entries (address/phone/email/hours, repeatable)
  plus socials, pricing gets one section accent color, action-only
  «Выбрать» buttons and a featured (accent) toggle per tariff, cta_form
  chooses its inputs (name/phone/email), consent on by default, and its
  registry destination; gallery stays photos+link (no colors);
  color_slider gains a show-colors toggle; team gains per-person contacts;
  cases are photo+title+link; files auto-detect the document format.
- Required/optional field semantics: schemas mark `required` fields
  (photo, title, ...); everything else is optional, fields with defaults
  are never required. Alt convention: an empty `<image>_alt` is filled
  from the sibling title automatically.

- All 35 block definitions ported to the definition contract (23 base types
  incl. the merged `contacts`; 12 universal types: `text`, `reviews`,
  `pricing`, `video`, `cta_form`, `gallery_slider`, `before_after`, `team`,
  `cases`, `table`, `files`, `timeline`), each with a base-theme front view.
- Schema-driven sync engine (`Editor/SchemaSync`): one engine converts form
  values <-> block data for every type from its field schema; unknown input
  keys are dropped, colors and button actions are validated, repeaters nest.
- Editor save implemented on the sync engine: blocks of unknown types and
  blocks with newer data versions are never deleted or rewritten;
  `Events/BlocksSynced` is fired for project side effects.
- `Storage/HasBlocks` trait + default carrier block model: a project model
  becomes a carrier with one `use HasBlocks;` line.

## [0.1.0] - 2026-12-12

- Package scaffold: service provider, config, block registry and definition
  contract with data schema versions, forms registry with the base `lead` form,
  structured button actions, base front theme variables, first block
  definitions (`intro`, `text`, `contacts`).
