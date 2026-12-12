# Roadmap

- **Stage 1 — core extraction (in progress, 2026-12-12): all 35 definitions, the schema sync engine and the editor save are in; preview engine, media with slot warnings and the demo stand are in (2026-12-12); remaining — run the test suite and the demo on a real Laravel stand (no PHP in the authoring environment) and fix what the runs surface.**
  Original scope: registry, editor, preview engine, renderer,
  block storage + media with photo slots, data migrations. First definitions:
  `intro`, `text`, `contacts` (contacts = merged contacts+map / contacts+photo).
- **Stage 2 — pilot on the reference project:** visual must not change.
- **Stage 3 — second pilot** on a project without the reference project's
  entities.
- **Stage 4 — product site, documentation, editor demo.**

Block set: 23 base types (after the 2026-12 cleanup: `services_pro` and
`ext_int_slider` removed as project-specific) + new universal types
(`reviews`, `pricing`, `video`, `cta_form`, `gallery_slider`, `before_after`,
`team`, `cases`, `table`, `files`, `timeline`, `text`).
Spacing system (front): container 1400, title→content gap 30, element gap 20,
card padding 30 (small 20), radius 8; tablet — cards 2 per row, phone — 1 per row.
