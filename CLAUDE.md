# Bucks Best Theme

Block theme built on the avd-apl-ui design standard.

## UI standard
- All front-end and admin UI uses the bundled avd-apl-ui kit in assets/avd-apl-ui/ (wrapper `.avd-apl` on `<body>`; classes `apl-…`; tokens `--apl-…`).
- `assets/css/apl-tokens.css` repeats the kit's tokens on `:root` so theme.json presets can use them; regenerate it when the kit is updated.
- Theme styles in `assets/css/theme.css` use `--apl-*` tokens only; no new colors, fonts, radii or shadows.
- Patterns and templates must be valid block markup; Title Case button labels; one primary button per view.

## Commits
- Author: avdude <4325500+avdude@users.noreply.github.com>. No Claude co-author or session trailers.
