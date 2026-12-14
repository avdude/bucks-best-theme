# avd-apl-ui

The APL admin UI kit for avdude WordPress plugins: a clean, native-feeling design language with generous white space, pill-shaped controls, frosted glass and soft shadows, packaged as one stylesheet that is safe to load inside wp-admin. It includes 75 color tokens (including 6 brand colors and code and terminal backgrounds) with light and dark values, the type scale, spacing, radii, shadows, motion, and 26 components: button, text field, select, toggle, checkbox, radio, segmented control, form, navigation bar, tab bar, sidebar, breadcrumbs, card, list, badge, avatar, info bar, toast, progress and spinner, skeleton, tooltip, alert dialog, sheet, action sheet, hero and divider.

Open `demo.html` in a browser to see it in a wp-admin screen and every component with copyable markup, plus a light/dark switch.

## Files

| File | What |
|---|---|
| `avd-apl-ui.css` | The kit. Everything is scoped under `.avd-apl`; every class starts with `apl-` and every custom property with `--apl-`. |
| `avd-apl-ui.php` | The loader. It registers the style handle `avd-apl-ui` once, picking the newest copy when several plugins are active. |
| `demo.html` | A sample plugin screen plus every component with copy-ready markup. |

## Add it to a plugin

1. Copy this folder into the plugin, for example `assets/avd-apl-ui/`.
2. In the main plugin file:

```php
require_once __DIR__ . '/assets/avd-apl-ui/avd-apl-ui.php';
```

3. Enqueue it only on your own screens:

```php
add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( 'toplevel_page_serve-teams' !== $hook ) {
		return;
	}
	avd_apl_ui_enqueue();
} );
```

4. Wrap the screen's output:

```php
function serve_teams_render_page() {
	echo avd_apl_ui_open(); // <div class="avd-apl wrap">
	?>
	<h1 class="apl-large-title">Serve Teams</h1>
	<div class="apl-segmented" role="group">
		<button class="apl-segmented-item apl-active" aria-pressed="true">Schedule</button>
		<button class="apl-segmented-item">Teams</button>
	</div>
	<button type="submit" class="apl-btn apl-btn-primary">Save Changes</button>
	<?php
	echo '</div>';
}
```

The wrapper's theme can be `avd_apl_ui_open( 'light' )` (the default), `'dark'`, or `'auto'` to follow the OS dark-mode setting.

## Rules

- **Only inside `.avd-apl`.** Nothing in the kit touches WordPress's own screens, the admin bar or other plugins. Put the kit's classes on elements inside the wrapper, not on the wrapper itself.
- **Every class takes the prefix, state classes included:** `apl-btn apl-btn-primary`, and `apl-active`, `apl-positive`, `apl-negative`, `apl-loading` and so on. The design system's guidelines show names without the prefix; copying markup from `demo.html` avoids mistakes.
- **Brand colors:** `--apl-color-brand-accent` (#0070F3), `--apl-color-brand-accent-hover` (#005CC5), `--apl-color-brand-teal` (#06B6D4), `--apl-color-brand-deep-blue` (#1E3A8A), `--apl-color-brand-indigo` (#6366F1) and `--apl-color-brand-slate-900` (#0F172A). They are the same in light and dark mode. Brand Teal is too light for white text (2.4:1); use it for shapes, icons and highlights.
- **Use tokens in your own CSS:** `color: var(--apl-color-label-secondary); padding: var(--apl-space-4); border-radius: var(--apl-radius-card);`.
- **Fonts:** the kit uses the platform's system font. The stack lists `-apple-system` and "SF Pro" because those are the identifiers browsers use for that font; nothing is downloaded.
- **Style:** one `apl-btn-primary` per view, Title Case button labels, question-style dialog titles ("Delete Account?"), and generous spacing.
- **Updating:** bump the version in both the CSS header and `avd_apl_ui_offer()` in the PHP, then copy the folder into each plugin.
- **WordPress.org:** the kit is bundled in each plugin, loads nothing remote, and every function and global is prefixed `avd_`.
- **Two kits:** `avd-apl-ui` and `avd-fluent-ui` use different wrappers, prefixes and handles, so they never collide. Pick one per plugin.

## For Claude Code (paste into each repo's CLAUDE.md)

```md
## UI standard
- All admin (and front-end) UI uses the bundled avd-apl-ui kit in assets/avd-apl-ui/.
- Enqueue with avd_apl_ui_enqueue() on this plugin's screens only; wrap output in avd_apl_ui_open() … </div>.
- Use the kit's apl- classes, state classes included (apl-active), as shown in assets/avd-apl-ui/demo.html, and --apl-* tokens; do not add new colors, fonts or radii.
- One apl-btn-primary per view, Title Case button labels, generous spacing.
```

## Using this repo

- **Plugins:** copy `avd-apl-ui.css`, `avd-apl-ui.php`, `README.md` and `demo.html` into the plugin's `assets/avd-apl-ui/` folder. Bump the version in the CSS header and in `avd_apl_ui_offer()` for every release, and record it in `CHANGELOG.md`.
- **Claude skill:** `skill/SKILL.md` is the skill that makes this kit Claude's default design standard. To rebuild the `.skill` file, put `SKILL.md` and a `kit/` folder holding the four kit files in a folder named `avd-apl-ui`, then zip that folder as `avd-apl-ui.skill`.

## Make it the default on a computer (Claude Code)

On each machine, from this repo's folder in PowerShell:

```powershell
powershell -ExecutionPolicy Bypass -File .\setup\install-claude-standard.ps1
```

It clones or updates the kit in your dev folder (D:\Dev if present, else C:\DEV), installs the `avd-apl-ui` skill into `%USERPROFILE%\.claude\skills`, and adds a "Design standard" block to `%USERPROFILE%\.claude\CLAUDE.md` once. Run it again after the kit changes.
