# Changelog

## [2.1.1] — 2027-01-01

### Changed

- VVJ Core 2.1.1 or newer is required. Composer updates it together with this module.

### Fixed

- **Row class** works: the class is printed on each image tile. Tokens in it, and keeping it when the format settings are saved, need a VVJ Core release newer than 2.1.0. A site with its own copy of `views-view-vvjl.html.twig` must add the row attributes to that copy, as in the module's template.
- The format settings link to the example view only when the site has it, otherwise to the project page. The link also works on a site installed in a subfolder.
- Keyboard: the Left and Right arrow keys move between images in the open viewer without a Pattern too. A text field, player, tab or slider inside the viewer, and shortcuts such as Alt+Left, keep their own keys. While the viewer closes, the arrow keys do nothing.
- Right-to-left pages: a swipe in the viewer of a Pattern follows the reading direction, as the arrow keys do.

## [2.1.0] — 2026-11-27

First release from the new `2.1.x` branch. Covers everything since 2.0.2, the last published release.

### Added

- Help page: follows the drupal.org help text standard (translatable About and Uses sections) instead of printing README.md as raw text.
- Patterns: the bridge reads the shared roles for the Prints; the chips, rail and current number keep the stage tokens.
- Pattern colors: every hard-coded Pattern color is a `--vvjl-*` token in `vvjl-pattern-base.css`; new `pattern-bridge-solo` and `pattern-bridge-apex` libraries (`patterns/bridge/`) map the button, menu and print colors to a Solo or APEX theme. The black-and-white look is unchanged.
- Patterns: 5 ready-made designs (Mosaic, Contact sheet, Reel, Prints, Index) chosen in the format settings. They need the `vvj_patterns` sub-module of `drupal/vvj_core`.

### Fixed

- Accessibility: views without a Pattern show a visible focus ring on the expand, close, previous and next buttons; the lightbox dialog always takes focus when it opens (Pattern morph views too), returns it to the image that opened it, and drops its key listener on close; fades, scale and slide-in effects stop under reduced motion; Left and Right swap in the Pattern viewer on right-to-left pages. The expand button announces that it opens a dialog (`aria-haspopup="dialog"`) instead of carrying `aria-expanded` and an `aria-controls` that pointed at the grid; the image counter in views without a Pattern is a polite live region, so moving to another image is announced; every lightbox button is `type="button"`; the `.fade-in` and `.fade-out` rules only apply inside the lightbox.
- Patterns: Sheet's caption keeps its clearance from the open button.
- Patterns: Index, Mosaic, Reel and Sheet used two variables that were never defined (`--vvj-accent`, `--vvj-font-mono`), so their accent and monospace styling silently did not apply; both are now defined.
- Patterns: spacing, corner radius, type size, shadow and motion read shared `--vvj-*` variables with fallbacks, so a site or theme can adjust them in one place; a few odd values moved to the nearest step, under 10%.
- Patterns: each Pattern states its stage, ground, placement and the kinds of site it serves best in `pattern.yml`.
- Patterns: sizes that followed the screen width (`vw`) now follow the Pattern's own width (`cqi`), so a Pattern in a sidebar or narrow column keeps its proportions.
- Patterns: Prints and Mosaic fill their frames with the photo (a wide photo left an empty band); Reel's expand icon follows its button color (it was white on a white button); Index keeps its expand button 12 px from the step label on phones.
- Patterns: muted meta text (Prints under Solo and APEX, and the Sheet) uses 88% of the ink (was 70% and 80%), so it keeps a 4.5:1 contrast.
- Accessibility: the lightbox region has one name, its hidden heading; with a Pattern the heading reads the Pattern label (the unused `aria-label` is gone).
- Accessibility: every view's dialog is `aria-modal`; heading and counter ids carry the view id, so two lightboxes on one page no longer share ids; the open button's unused hidden text is removed.
- Accessibility: the copy of a photo shown in the viewer no longer carries the grid's open button, which Patterns made visible and focusable there although it did nothing.
- Viewer buttons: Pattern icons follow the button size and color instead of the module 60px white icon (Mosaic, Sheet and Reel showed oversized or white-on-white arrows). Mosaic: the bento repeats every six photos, so photos 8 and on no longer fall into 1/12-width slivers.
- Hover rules that must beat a rest rule are flattened with `:where()` so no new Pattern selector exceeds 0,2,0; the look is unchanged (check-vvj-cascade: winners changed 0).
- **Escape closes the open modal again**: the v2 focus-trap helper only handles
  Tab, so Escape-to-close (a v1 keyboard feature) had been silently dropped.
  Restored via a key handler on the element.

### Changed

- Text follows the drupal.org standards: the module description begins with a verb, "JavaScript" is spelled as the language spells it, settings titles are in sentence case, and the README has its project and issue queue links.
- Code style: JavaScript and CSS follow Drupal core's ESLint, Stylelint and Prettier rules, and the spell-check job passes with a project word file. Rendering and behavior are unchanged.
- Layout: Pattern layout now follows the width the Pattern itself gets (container queries on `vvj-region`) instead of the screen width, so Patterns lay out correctly in a narrow content column; overlays and the Pattern root keep screen-width queries.

### Removed

- `src/Twig/VVJLTwigExtension.php`: `safe_html` filter moved to `vvj_core`.
- Cross-cutting constants (token pattern, unique-ID range), moved to
  `vvj_core`'s `ValidationBounds`.

## [2.0.0 to 2.0.2] (last release 2026-10-07)

**Drop-in upgrade for 1.x sites.** v2 modernizes internals: extends the new
`vvj_core` foundation, ships a `<vvjl-lightbox>` custom element extending
`VvjElementBase`, ports all behavior to AbortController-tracked listeners with
View Transitions support, while preserving every CSS rule, every option key,
the plugin ID, the theme hook, the Twig template names, and the JS behavior key
from 1.x.

### Added

- `drupal/vvj_core` dependency. Composer pulls it automatically.
- `<vvjl-lightbox>` custom element (extends `VvjElementBase`). Lazy
  IntersectionObserver hydration; AbortController-tracked listeners; View
  Transitions wrapper around modal open/navigate; reduced-motion awareness.
- JS focus trap via `vvj_core/focus-trap` on the `role="dialog"` modal.

### Fixed

- Update 10002 converts v1 views to the v2 option shape (value types:
  strings and integers stored where v2 declares integer, boolean and float).
- Overlay Opacity slider regained its live numeric value readout in the Views
  options form (the `#suffix`/`oninput` mirror v1 shipped).

### Changed

- `vvjl.module` is a stub. Hooks live as OOP `#[Hook]` classes under
  `src/Hook/`.
- Plugin extends `\Drupal\vvj_core\Plugin\views\style\VvjStylePluginBase`.
  Shared boilerplate (form weights, warning, advanced section, token doc,
  render, validate, library list, unique-id) inherited from the foundation.
- Token resolution delegates to `vvj_core.token_resolver`. `[vvjl:field]`
  semantics preserved.

### Removed

- Procedural hooks in `vvjl.module`.

### Drupal core / PHP

- Requires Drupal `^11.3 || ^12` (was `^10 || ^11`).
- Requires PHP `>=8.3`.

### Migration guide

`composer update drupal/vvjl` + `drush cache:rebuild`. Existing views, theme
overrides, custom CSS, and custom JS continue working.
