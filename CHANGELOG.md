# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.3.0] - 2026-12-14

### Added
- "Excluded tags" and "Excluded blocks" fields under Settings > French Typo > Show advanced options, and the matching `french_typo_excluded_tags` and `french_typo_excluded_blocks` filters, to leave some markup untouched (same idea as WordPress's `no_texturize_tags`). The Kadence Blocks table of contents compares the raw text of a heading with its rendered text, so non-breaking spaces left headings without an anchor: exclude the headings (`h1` to `h6`, or the `core/heading` block) to fix it (#45, #47)
- Optional superscript endings for French ordinals: with "Write the ending as superscript letters" ticked, `1ère` becomes `1ʳᵉ`, `3ème` becomes `3ᵉ` and `n-ième` becomes `nⁱᵉᵐᵉ`. Forms typed directly get the same treatment (`1er`, `1re`, `1res`, `2e` to `999e`, `3es`, `nième`), while `1e5`, `5e-3`, `#2e2e2e` and `0x4e` are left alone. The letters are plain text (Unicode modifier letters), so titles, attributes, feeds and the REST API stay valid, unlike a `<sup>` tag. On by default, like the other rules, and applied to existing sites on update (display only, nothing stored changes): untick "Write the ending as superscript letters" to keep plain letters. Some screen readers and fonts handle these letters poorly, and a text search for `1re` no longer matches
- A column next to the settings with four short cards: "About French Typo" (version, author, links to WordPress.org, GitHub, the documentation and the support forum, and a "Buy me a coffee" button), [Consistency](https://wordpress.org/plugins/consistency/), which fixes the typography as you type in the block editor while French Typo keeps working at display time, the typography rules of the French WordPress translation guide, and [SPTE](https://github.com/Association-WPFR/SPTE), which checks them as you translate. The Consistency card links to its WordPress.org page and, for users who can install plugins, adds an "Install Consistency" button that opens the plugin installer; nothing is installed automatically, and the button gives way to a note in bold once Consistency is active. The version number moved from the save bar to the first card, and the documentation and support links moved from the Help sidebar to it

### Changed
- Settings page redesigned: one page with panels in the admin colours instead of a narrow list, advanced options collapsed, a save bar that stays at the bottom of the screen, 44 px tap targets and a label on every field. The long explanations moved to the native contextual help (the Help button at the top right, four tabs), and every group of checkboxes or radio buttons is now a `fieldset` with a `legend`, so a screen reader announces what a group is about. Help texts reworded; the French catalog is updated (#14, #18, #27)
- Typographic characters are now output as literal characters (U+00A0, U+202F, ©, ®, ™) instead of HTML entities, so titles survive `rawurlencode()`, `json_encode()`, JSON-LD, Open Graph tags, `mailto:` links and other plain-text consumers (#34)
- REST API: the "REST API responses" setting now switches the typography of REST fields off when it is disabled, and the fields are no longer processed a second time after the display filters (#35)
- Safer defaults on a new install: the regular non-breaking space is on from the start (it used to do nothing until a choice was saved), and a site whose own language is French starts with the language restriction on "Auto", so English content is left alone. Sites that already saved their settings keep what they chose; a site that never saved the non-breaking space choice starts using the regular space (display only, nothing stored changes) (#42)
- `Tested up to` is declared in `readme.txt` only, as Plugin Check requires, and now reads 7.2

### Removed
- The direct link to the 5-star reviews, the unneeded `load_plugin_textdomain()` call and the orphan strings of the fr_FR catalog (#39)

### Changed (development)
- The admin side (settings page, notices, plugin list links) moved to `includes/admin.php`, loaded only in the admin area: a front-end request no longer reads about 650 lines of settings markup. The typography engine stays in `french-typo.php` (#14)
- One per-request memory, `french_typo_cache_store()`, replaces the scattered static caches. The processed options are reused only while the stored option is identical to the one they were built from, so there is nothing to invalidate; the two test switches (`FRENCH_TYPO_TEST_NO_OPTIONS_CACHE`, `FRENCH_TYPO_TEST_NO_LOCALE_CACHE`) are gone from the production code (#14)
- The POT check in CI pins WP-CLI 2.12.0, so the file header order no longer depends on the latest release

## [1.2.5] - 2026-11-03

### Added
- `uninstall.php`: deleting the plugin from the Plugins screen now removes its options (multisite included)

### Fixed
- Punctuation spacing no longer touches smileys (`:)`, `;-)`), `std::vector`, `C:\path`, IPv6 addresses, and no longer swallows line breaks (`Ligne\n!` stays on its own line)
- Raw-zone detection: a `<code>` or `<pre>` mentioned inside an HTML comment no longer disables typography for the rest of the text, and a raw tag that is never closed is ignored instead of silencing everything after it (a closing tag now also closes a raw tag left open inside it)
- Text starting with a shortcode or a bracket (`[Podcast] Quoi de neuf ?`, Divi / WPBakery `[et_pb_text]Bonjour : toi ![/et_pb_text]`) is now typographed instead of skipped; shortcode tags, including nested brackets, are protected from the first character
- Non-breaking spaces are now only normalised when glued to the targeted punctuation: `&nbsp;` and U+00A0 inside `<pre>`, `<code>`, `<script>`, `<textarea>` and HTML attributes, prices and thousands separators (`12,50&nbsp;€`, `1 000`) and `&nbsp;&nbsp;&nbsp;` spacers are left exactly as written, including in narrow-space mode 2
- ACF / Meta Box fields whose whole value is a URL, a `tel:` / `mailto:` link, CSS or JSON are no longer typographed (`tel:+33123`, `color: red; width: 100%`, `{"a": "b"}`); prose fields are unchanged
- Text containing invalid or truncated UTF-8 no longer disappears: when a processing step fails, the original text is now returned untouched instead of an empty string
- Settings page: the "Show advanced options" toggle no longer carries an `aria-label` that differs from its visible text (WCAG 2.5.3, label in name); the visible text is now its accessible name
- Multilingual-plugin notice: "Dismiss this notice" on a site that never saved its settings no longer switches every typography rule off. The flag now has its own option, and a flag stored by 1.2.2 to 1.2.4 is still honoured
- Multilingual-plugin notice: saving the settings no longer brings a dismissed notice back
- `(c)`, `(r)` and `(tm)` no longer produce a broken entity (`&#169&#160;;`) when a narrow space is enabled: the `;` of the symbol entity was mistaken for punctuation
- The Biography field of the profile screen (admin) no longer receives the typographic entities, so saving a profile no longer stores them in the database. The biography is also processed once on the public site instead of twice
- `?`, `!` and `%` glued to an HTML entity (typically the curly quotes `&#8220;Pourquoi ?&#8221;` or the ellipsis `?&#8230;` produced by wptexturize, or `«&#8239;Pourquoi ?&#8239;»` with narrow spaces) now get their non-breaking space: the internal placeholders started with a word character, which defeated the punctuation rules

### Changed
- Development tooling, no change for site visitors: the test scripts are now a PHPUnit suite (#17), `tests/HooksTest.php` checks that every filter is really attached with the right priority and argument count (#13), PHPStan level 5 runs in CI with a baseline (#16), and PHPCS configuration lives in `phpcs.xml.dist` with PHP compatibility checks for the supported floor (#15).
- CI runs the test suite on PHP 7.4 to 8.5, which backs the `Requires PHP: 7.4` header (#15).
- Faster processing of long HTML content (identical output): quicker tag and ordinal checks, a stronger cache key, and no caching of texts above 64 KB
- Internal cleanup, no change for site visitors: removed the settings sections and fields registered but never rendered (the settings page is drawn by hand), the shared symbols / ordinals / non-breaking-space sequence of `french_typo_replace()` now lives in one helper, `register_setting()` uses its array form, and the ordinal regexes use the `i` modifier instead of an inline `(?i)`
- Settings validation: input that is not an array now gives the default settings, and unknown keys are dropped before saving
- PHPStan baseline reduced from five entries to two (the other three were a false positive and a wrong argument type)

### Compatibility
- Tested up to WordPress 7.1.4

## [1.2.4]

### Fixed
- Settings page: the "Ordinal abbreviations" option is visible and can be toggled again
- Settings page: clearer labels for the "Language restriction" fields
- Shortcode attributes (e.g. `[gallery caption="Merci !"]`) are no longer altered by typography rules before the shortcode runs

### Compatibility
- Tested up to WordPress 7.1.2

## [1.2.3]

### Fixed
- Entités HTML cassées dans les titres en texte pur (ex. `Foo &#038; Bar`) : un espace insécable était inséré devant le `;` final de l'entité, qui était ensuite ré-échappée en aval (`&#038;#038 ;` visible dans les fils d'Ariane). La protection des entités, jusqu'ici limitée aux textes contenant des balises HTML, s'applique désormais à tout texte contenant `&`. ([#10](https://github.com/jaz-on/french-typo/issues/10))

### Compatibility
- Tested up to WordPress 7.0

## [1.2.2]

### Added
- Restriction par langue : modes **Désactivé** (défaut), **Auto** (locales `fr_*`) et **Personnalisé**. Détection Polylang puis WPML, fallback `get_locale()`. ([#5](https://github.com/jaz-on/french-typo/issues/5))
- Traduction française de référence ([`languages/french-typo-fr_FR.po`](languages/french-typo-fr_FR.po)) — glossaire Polyglots FR.

### Changed
- Donations : Ko-fi → Buy Me a Coffee (`https://buymeacoffee.com/jasonrouet`).
- README : `fr.wordpress.org` passé en HTTPS.

### Fixed
- Espaces insécables dupliquées avec **Elementor + Advanced Editor Tools** : détection de toutes les variantes NBSP (entités nommées/numériques/hex, U+00A0 / U+202F littéraux) et collapse des séquences multiples. Idempotence garantie même en cas de double passe du filtre. Merci à Guy Declercq pour le signalement. ([#8](https://github.com/jaz-on/french-typo/issues/8))

### Compatibility
- Tested up to WordPress 7.0

## [1.2.1]

### Fixed
- Settings screen: narrow-space and special-character help text inserted sprintf tag names inside angle brackets (`<script>`, `<style>`, `<textarea>`, etc.), which browsers parsed as real HTML and broke the settings form (missing controls, malformed layout). The same markup is now spelled with escaped brackets (`&lt;…&gt;`), consistent with the ordinal abbreviations help text.

### Changed
- i18n: regenerated [`languages/french-typo.pot`](languages/french-typo.pot) for the updated admin strings; removed committed `languages/french-typo-fr_FR.po` — locale files are maintained on [translate.wordpress.org](https://translate.wordpress.org/) only.
- i18n: settings help text refactored for translate.wordpress.org (raw-markup and Gutenberg snippets built in PHP; shorter translatable strings; RSS and REST guidance split into separate paragraphs), with [`languages/french-typo.pot`](languages/french-typo.pot) updated for the new msgids.
- Documentation: WordPress **Tested up to** messaging aligned with 7.0 for this release (see PR [#7](https://github.com/jaz-on/french-typo/pull/7)); development docs and Cursor i18n rule describe POT-only tracking in `languages/`.

### Compatibility
- Tested up to WordPress 7.0

## [1.2.0]

### Added
- French ordinal abbreviations ([issue #3](https://github.com/jaz-on/french-typo/issues/3), feedback [WordPress.org support thread](https://wordpress.org/support/topic/simple-efficent-and-very-useful-thanks/) via [Beryl](https://github.com/beryl-dlg)): optional normalization in running text (`1ère` → `1re`, `3ème` → `3e`, `n-ième` / `x-ième` with hyphen variants → `nième` / `xième`), same raw/stack boundaries as NBSP and `(c)` / `(r)` / `(tm)`. Settings section **Ordinal abbreviations**; option `ordinal_abbreviations` defaults to **on** when missing from saved options. English ordinals (`1st`, `2nd`) and non-standard `1ème` are left unchanged. Static cache key includes this toggle. Tests: `tests/french-typo-replace-test.php`, `tests/french-typo-replace-ordinal-off-test.php`, `tests/french-typo-replace-ordinal-only-test.php`. Shipped with release PR [#6](https://github.com/jaz-on/french-typo/pull/6).
- Plugins admin screen: row meta links (GitHub, WordPress.org support, Ko-fi, documentation on GitHub, 5-star review) for French Typo.
- i18n: regenerated [`languages/french-typo.pot`](languages/french-typo.pot); French ([`languages/french-typo-fr_FR.po`](languages/french-typo-fr_FR.po)) strings for those meta link labels and the 5-star `aria-label`.
- Stack-based raw-text boundaries for `<pre>`, `<code>`, `<script>`, `<style>`, and `<textarea>` (nested safe). Gutenberg Verse (`wp-block-verse`) remains typographic unless `wp-block-code` is also present on the same `<pre>`.
- Special characters: `(tm)` / `(TM)` → ™ (same option as © / ®).
- Documentation: streamlined root [README.md](README.md) and added [docs/test-post-content.md](docs/test-post-content.md) with copy-paste Gutenberg scenarios for manual QA (not an automated test suite).
- Documentation: [configuration.md](docs/configuration.md) troubleshooting for rare legacy `sanitized` option key; [FAQ](docs/faq.md) entry for where typography does not run; [architecture.md](docs/architecture.md) lists `textarea` in raw markup; admin-aligned copy in configuration for Posts and pages, RSS/REST toggles, and raw HTML regions.
- Credits: [Julio Potier](https://profiles.wordpress.org/juliobox/) (`juliobox`) added to plugin contributors on WordPress.org (`readme.txt`).

### Changed
- Settings screen: **Posts and pages** section label, help text for raw markup boundaries, NBSP until first save, special-character scope in raw regions, and RSS/REST combined-toggle guidance.

### Fixed
- Skip narrow non-breaking spaces **and** `(c)` / `(r)` / `(tm)` / `(TM)` replacements inside `<pre>`, `<code>`, `<script>`, `<style>`, and `<textarea>` (including inline SVG/CSS such as Elementor icon markup), so `:` / `;` in embedded CSS/JSON/JS and literals in code blocks stay unchanged; raw boundaries extended to `<textarea>`.
- Static cache key in `french_typo_replace()` now factors in narrow-space choice and special-character toggle to avoid stale output after settings change.
- Settings sanitization no longer persists a stray `sanitized` key or short-circuits validation via a static cache.

### Removed
- Root `TODO.md` file (outdated; task tracking lives elsewhere, e.g. `_todo/`).

### Compatibility
- Tested up to WordPress 7.0

## [1.1.0]

### Added
- New generic wrapper function `french_typo_replace_wrapper()` for optimized filter processing
- Enhanced static cache implementation with improved memory management
- Comprehensive hook mapping system for better performance

### Changed
- Consolidated multiple individual wrapper functions into single optimized function
- Improved code organization and maintainability
- Enhanced performance through reduced function calls and optimized hook handling
- Updated technical architecture documentation to reflect new optimizations

### Performance
- Significant reduction in function calls through consolidated wrapper approach
- Optimized static cache implementation for better memory usage
- Enhanced hook processing efficiency with static mapping array
- Improved overall plugin performance and resource utilization

### Compatibility
- Tested up to WordPress 6.9
- Maintained backward compatibility with all existing functionality
- Confirmed compatibility with PHP 7.4 through 8.3

### Code Quality
- Improved code organization with better separation of concerns
- Enhanced maintainability through consolidated function architecture
- Better documentation and inline comments for complex logic
- Maintained full compliance with WordPress Coding Standards

## [1.0.0]

### Added
- Initial release
- Complete rewrite from the original French Typo plugin
- Support for non-breaking spaces (regular and thin)
- Support for special character replacements (`(c)` → `©`, `(r)` → `®`)
- Configurable settings page with granular options
- Full Custom Post Types support
- Custom Fields support (ACF, Meta Box)
- Taxonomies support (categories, tags, custom taxonomies)
- Archives support (all types)
- Excerpts support
- Comments support (text and author names)
- Widgets and menus support
- RSS feeds support (titles, content, excerpts, comments)
- REST API support (posts, pages, attachments)
- User profiles support
- Breadcrumbs support (Yoast SEO, Rank Math, SEOPress)
- SEO meta descriptions support (Yoast SEO, Rank Math, SEOPress)
- Social tags support (Open Graph, Twitter Cards)
- Developer API: filter hook `french_typo_process_text` for custom content processing

### Changed
- Complete code rewrite from original plugin

### Fixed
- N/A (initial release)

### Security
- Proper data sanitization and validation throughout

### Performance
- Static cache for plugin options to reduce database queries
- Optimized regex patterns and early returns for better performance

### Accessibility
- Improved color contrast (WCAG 2.1 AA compliance)

### Code Quality
- WordPress Coding Standards: full compliance with WordPress-Extra standards
- Modern admin interface CSS with custom properties and simplified interactions

