# Changelog

All notable changes follow Semantic Versioning. Block template changes are
listed per block so projects can diff their template overrides.

## [Unreleased]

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
