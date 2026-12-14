# Technical Architecture

This document describes the technical architecture of the French Typo plugin, its structure, internal operation, and design decisions.

## Plugin Structure

The French Typo plugin has two PHP files and no autoloader. The typography engine lives in [`french-typo.php`](../french-typo.php). The admin side (settings page, notices, plugin list links) lives in [`includes/admin.php`](../includes/admin.php), loaded with `require_once` by `french_typo_hooks()` only in the admin area, so a front-end request never reads it. Admin styles load from [`admin.css`](../admin.css) on the settings screen (`settings_page_french-typo`).

### Main file responsibilities

- **`french-typo.php`**
  - Plugin header and constants (`FRENCH_TYPO_VERSION`, `FRENCH_TYPO_FILE`)
  - `french_typo_hooks()` — registers WordPress filters and, in admin, loads `includes/admin.php` and registers its hooks
  - Options and per-request memory: `french_typo_get_options()`, `french_typo_cache_store()`
  - Processing: `french_typo_replace()`, `french_typo_replace_wrapper()`, RSS/REST/breadcrumb/user-meta helpers
  - Markup helpers (v1.2.0): `french_typo_markup_*` — stack-aware boundaries for raw text in HTML
- **`includes/admin.php`** (admin only)
  - Settings page and its panels, `french_typo_options_validate()`, the contextual help tabs
  - Multilingual-plugin notice, menu entry, assets, plugin action links

### Code organization (by function)

1. **Bootstrap** — `french_typo_hooks` (attached to `init`). No `load_plugin_textdomain()`: WordPress.org loads translations since WP 4.6.
2. **Options** — `french_typo_get_options()` merges saved values with defaults via `wp_parse_args()` and normalizes the non-breaking space setting to an HTML entity or `false`. Boolean options include special characters, optional ordinal abbreviations (`ordinal_abbreviations`), and the various `apply_to_*` gates. A static variable avoids recomputing that merge on every call in the same request.
3. **Filtering** — `french_typo_replace_wrapper()` maps `current_filter()` to an `apply_to_*` option and calls `french_typo_replace()` only when enabled. RSS, REST, breadcrumbs, user meta, and custom fields use small dedicated functions with explicit checks.
4. **Core typography** — `french_typo_replace()` applies special-character replacements, optional French ordinal abbreviations (`french_typo_apply_ordinal_abbreviations()` in prose segments only), and/or narrow-space rules (these three steps are shared by the HTML and plain-text branches through `french_typo_apply_rules()`), with optional in-memory caching for longer strings; cache keys include the active narrow-space mode, special-character toggle, and ordinal setting so output cannot go stale after a settings change.
5. **Admin** — Settings API registration, validation, and `french_typo_admin_options()` output.

## Text processing flow

### `french_typo_replace()`

This is the core function. In order:

1. **Guards** — Ignore non-strings and very short strings.
2. **Options** — Read processed options (see caching below). If narrow spaces, special-character replacement, and ordinal abbreviations are all off, return unchanged.
3. **Caching** — For longer texts, a small static request-level cache may short-circuit repeated work; keys incorporate typography-related settings.
4. **NBSP normalisation** — Only inside text segments (never in raw zones or tag attributes) and only next to the targeted punctuation: a run of spaces glued to `? ! : ; % »` (or following `«`), whether ASCII/horizontal spaces, literal U+00A0 / U+202F or NBSP entities (`&nbsp;`, `&#160;`, `&#8239;` with optional zero padding, hex in either case), is replaced by a single dedicated marker. NBSP entities are protected under their own placeholder shape (`FT_NBS_n`) so the punctuation regexes can treat them as spaces; any other NBSP (prices, thousands separators, `&nbsp;` spacers) is left exactly as written. At the end of processing the marker (or a run of markers) is restored as the single configured `$nbs`, which keeps repeated invocations idempotent (e.g. Elementor's `widget_text` + `the_content`). Line breaks are never absorbed, and smileys (`:)`), `::` and `:\` are left alone.
5. **Plain text vs markup** — If the string contains `<` or `[`, segments come from `wp_html_split()`. Typography runs only on text segments, not on tag tokens. Shortcode-like `[` segments are skipped.
6. **Raw markup** — Inside HTML, `script`, `style`, `pre`, `code`, and `textarea` regions, plus any tag from the "Excluded tags" setting or the `french_typo_excluded_tags` filter (empty by default), and the output of the blocks from the "Excluded blocks" setting or the `french_typo_excluded_blocks` filter (wrapped in two comment markers by `french_typo_render_block()`), are tracked with a stack so literals and embedded CSS/JS are not altered. Gutenberg Verse (`wp-block-verse` on `pre` without `wp-block-code`) is treated as normal prose. HTML comments are ignored by the stack, a closing tag also closes raw tags left open inside it, and a raw tag never closed is ignored (a second pass) so it cannot silence the rest of the text. Shortcodes (including nested brackets) are protected by placeholders without word characters, so text starting with `[` is processed. Details: [CHANGELOG.md](../CHANGELOG.md) (v1.2.0).

When there is no HTML/shortcode signal, processing uses a simpler path with the same punctuation rules.

### WordPress hooks

`french_typo_hooks()` registers all content filters.

**Wrapper (`french_typo_replace_wrapper`)** — Maps each hook name to one `apply_to_*` flag via a static array, loads options once per call path, and delegates to `french_typo_replace()` when enabled.

**Main content:** `the_title`, `the_content`, `the_excerpt`

**Widgets and menus:** `widget_text`, `widget_text_content`, `widget_block_content`, `widget_title`, `widget_text_title`, `widget_block_title`, `wp_nav_menu_items`

**Taxonomies:** `term_description`, `single_term_title`, `single_cat_title`, `single_tag_title`, `single_post_type_archive_title`

**Archives:** `get_the_archive_title`, `get_the_archive_description`

**Comments:** `comment_text`, `get_comment_author`

**RSS:** `the_title_rss`, `the_content_feed`, `the_excerpt_rss`, `comment_text_rss` (each checks `apply_to_rss` plus the relevant content flag)

**REST API:** no dedicated hook since 1.3.0; `title.rendered`, `content.rendered` and `excerpt.rendered` come from `the_title`, `the_content` and `the_excerpt`, which stay silent during REST requests when the setting is off (`french_typo_rest_output_is_off()`)

**User profiles:** `get_user_metadata` (description only, never in the admin; see `french_typo_user_meta()`)

**Breadcrumbs (when SEO plugin present):** `wpseo_breadcrumb_links`, `rank_math/frontend/breadcrumb/items`, `seopress_breadcrumbs_items` — gated by `apply_to_breadcrumbs`.

**SEO title, description, Open Graph, Twitter (when plugin present):** Yoast, Rank Math, SEOPress filters call `french_typo_replace` **directly** (not the wrapper), so they are **not** tied to the “Titles / Content” toggles. See [api.md](api.md).

**Custom integration:** `french_typo_process_text` → `french_typo_replace`.

### Third-party integrations

- **ACF** — `function_exists( 'get_field' )` — `acf/format_value` for `text`, `textarea`, `wysiwyg` via `french_typo_replace_custom_field`.
- **Meta Box** — `function_exists( 'rwmb_get_value' )` — `rwmb_the_value`.
- **Yoast / Rank Math / SEOPress** — Constants `WPSEO_VERSION`, `RANK_MATH_VERSION`, `SEOPRESS_VERSION` — breadcrumbs plus meta/social filters as above.

## Caching

- **`french_typo_get_options()`** — One static copy of merged, normalized options per HTTP request (rebuilt when the function runs again in the same process after a cold start; WordPress persists options via `get_option()`).
- **`french_typo_replace()`** — Optional small static cache for long strings; keys include settings that affect output so results stay consistent after option changes.

No separate “options version” option or invalidation hook is used.

## Language restriction guard (since 1.2.2)

`french_typo_replace()` accepts an optional `$post_id` second parameter and short-circuits at the top of the function when the active **Language restriction** mode (`off` / `auto_fr` / `custom`) excludes the resolved locale. Detection lives in three pure helpers:

- `french_typo_get_known_locales()` — locales offered to the admin in the "Custom" mode UI (union of `get_available_languages()`, Polylang's `pll_languages_list()`, WPML's `wpml_active_languages`, plus common French locales).
- `french_typo_get_current_locale( $post_id )` — priority chain: Polylang per-post → WPML per-post → Polylang current language → WPML current language → `get_locale()`. The site-locale fallback is memoized statically per-request; per-post results are not, because different posts in the same request can have different locales (REST list endpoints, RSS).
- `french_typo_locale_is_allowed( $locale, $options )` — pure decision function.

The wrapper (`french_typo_replace_wrapper()`) resolves `get_the_ID()` only for the post-level filters (`the_title`, `the_content`, `the_excerpt`) and passes it as the second argument. Other filters (widgets, menus, taxonomies, RSS, REST) call `french_typo_replace()` with `$post_id = null`, letting the helper fall through to the request-level signals.

## Design decisions

### Two files, split at the admin boundary

The engine and the admin UI are separate responsibilities: changing a punctuation regex should not mean scrolling through 650 lines of settings markup. The split stops there on purpose (no autoloader, no further sub-files), and the admin file is loaded only when `is_admin()` is true. A front-end request pays nothing for it.

### Static in-request caches

Avoids repeated merging and repeated heavy transforms on duplicate long strings without external cache dependencies.

### HTML handling: split + stack, not a full DOM

`wp_html_split()` keeps tag boundaries stable; a stack tracks raw containers (`script`, `style`, `pre`, `code`) so typography does not corrupt code or SVG/CSS snippets. Regex alone is not enough for nested regions; the stack addresses that without pulling in a DOM parser.

## Processed content areas (overview)

Posts/pages/CPTs, taxonomies, archives, comments, widgets (classic and block), menus, RSS, REST, user bios, breadcrumbs (optional), ACF/Meta Box, and SEO plugin outputs where hooks are registered. Most areas respect their `apply_to_*` checkboxes; SEO title/description/social strings from Yoast, Rank Math, and SEOPress are an exception (see [api.md](api.md)).

## Where to look in code

Use `french_typo_hooks()`, `french_typo_replace()`, and `french_typo_get_options()` in [`french-typo.php`](../french-typo.php) as the main entry points; avoid citing line numbers in documentation because they drift.
