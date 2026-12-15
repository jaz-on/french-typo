=== French Typo ===
Contributors: jaz_on, audrasjb, juliobox, beryldlg
Tags: typography, french, typographie, nbsp, text-formatting
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.3.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Donate link: https://buymeacoffee.com/jasonrouet

Apply French typography rules to your content automatically: non-breaking spaces, « », (c) to ©, 1ère to 1re.

== Description ==

French Typo applies French typography rules to your content **as it is displayed**. Your text stays exactly as you wrote it in the editor, only the rendered output is enriched.

Before: `Résultat : une 1ère place 100 % méritée !`
After: `Résultat : une 1ʳᵉ place 100 % méritée !` (non-breaking spaces before `:` `%` `!`, and `1ère` becomes `1re` with a superscript ending)

👉 Want to try French Typo? [Launch the Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/jaz-on/french-typo/main/.wordpress-org/blueprints/blueprint.json)

**What it does:**

* Adds non-breaking spaces before `: ; ! ? %` and inside `« »`
* Replaces `(c)` with `©`, `(r)` with `®`, `(tm)` / `(TM)` with `™`
* Normalizes French ordinals: `1ère` → `1re`, `3ème` → `3e`, `n-ième` → `nième`, with a superscript ending by default (`1ʳᵉ`, `3ᵉ`) that can be switched off
* Works across posts, pages, widgets, menus, comments, RSS, REST, ACF / Meta Box fields, and SEO output (Yoast, Rank Math, SEOPress)
* On multilingual sites, can apply rules to French content only (Polylang and WPML auto-detected)

**What it does not do:**

* Touch your raw HTML, code blocks, scripts, styles, or `<textarea>` content
* Modify what's stored in the database: deactivate the plugin and your content comes back unchanged

= Settings highlights =

* Regular (`&nbsp;`) or thin (`&#8239;`) non-breaking spaces
* Enable / disable each content area (title, content, excerpt, widgets, RSS, REST, etc.)
* Language restriction: off, auto French (the default on a French site), or pick specific locales
* Ordinals: on by default, with the superscript ending as a separate option
* Excluded tags and blocks (advanced options), for markup that must stay untouched

== Installation ==

1. Install through the WordPress plugins screen, or upload to `/wp-content/plugins/french-typo`.
2. Activate the plugin.
3. Configure in **Settings > French Typo**.

== Frequently Asked Questions ==

= Does this plugin modify my content? =

No. The text saved in the database is never altered. French Typo intercepts the output just before display and adds the typography rules there. Deactivate the plugin and your content comes back unchanged.

= Can my content be fixed as I type, in the database? =

Not by French Typo, which only works at display time. [Consistency](https://wordpress.org/plugins/consistency/), by Loïc Antignac, fixes the typography as you type in the block editor and stores it. The two work together: French Typo keeps the non-breaking spaces Consistency inserts and displays them with the kind of space you chose, and it still covers titles, menus, widgets, custom fields, SEO tags, comments, feeds and older content.

= Regular or thin non-breaking spaces? =

Regular (U+00A0) is universally supported. Thin (U+202F) is typographically purer before `: ; ! ?` but may render too narrow or as a missing glyph on older fonts and browsers. Test it on your site before enabling it.

= Can I limit rules to French content only? =

Yes. In **Settings > French Typo > Languages**, choose **Auto** to apply only to `fr_*` locales, or **Custom** to pick specific locales. Polylang and WPML are detected per post; otherwise the site locale is used.

= Will it run inside code blocks, scripts, or `<textarea>`? =

No. Typography is skipped inside `<script>`, `<style>`, `<pre>`, `<code>` (nested), `<textarea>`, and embedded CSS (e.g. inline SVG). Gutenberg's Verse block stays typographic unless it is also a Code block.

= Can I exclude some tags or blocks from typography, for example headings? =

Yes. Under Settings > French Typo > Show advanced options, the "Excluded tags" field takes tag names separated by commas and the "Excluded blocks" field takes block names (for example `core/code`). In code, use the `french_typo_excluded_tags` and `french_typo_excluded_blocks` filters (same idea as WordPress's `no_texturize_tags`). Nothing is excluded by default. It helps when a block compares a heading's raw text with its rendered text, like the Kadence Blocks table of contents: non-breaking spaces break the match, the heading gets no anchor and the table of contents link goes nowhere. In that case exclude the headings (`h2`, `h3`, ... or the `core/heading` block), not the table of contents block. To apply it only to content that uses that block, add this to a child theme or a code snippets plugin:

    add_filter( 'french_typo_excluded_tags', function ( $tags ) {
        if ( has_block( 'kadence/tableofcontents' ) ) {
            $tags = array_merge( $tags, array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' ) );
        }
        return $tags;
    } );

The real fix belongs to Kadence, which should ignore non-breaking spaces in that comparison; this filter is a workaround until then.

= Does it change English ordinals (`1st`, `2nd`)? =

No. Only the French forms are converted (`1ère`, `1er`, `3ème`, `2e`, `nième`...). Numbers such as `1e5`, `5e-3` or `#2e2e2e` are left alone.

= How do I turn off the superscript in `1ʳᵉ`? =

Untick "Write the ending as superscript letters" in Settings > French Typo. Ordinals then stay plain letters (`1re`, `3e`). It is on by default, like the other rules, and it only changes what visitors see.

= Is the superscript accessible? =

The letters are plain Unicode characters, not a `<sup>` tag, so they work in titles, feeds and the REST API. Some screen readers read them poorly, a font without these letters shows a fallback glyph, and a text search for `1re` no longer matches. Untick the option if that matters on your site.

= What happens to my settings when I delete the plugin? =

Deleting it from the Plugins screen removes its options (multisite included). Your content is never touched.

= My theme or editor already inserts non-breaking spaces. Will French Typo duplicate them? =

No (since 1.2.2). All non-breaking space variants (`&nbsp;`, `&#160;`, `&#xA0;`, `&#8239;`, `&#x202F;`, and literal U+00A0 / U+202F) are detected and merged into one character, the one you chose in the settings.

= Where is the full documentation? =

In the [project wiki](https://github.com/jaz-on/french-typo/wiki) (in French): rules with before/after examples, every setting, the full FAQ and the public filters.

== Screenshots ==

1. Settings: non-breaking spaces, characters and ordinals
2. Settings: where to apply the rules, and the language restriction
3. Advanced options: other areas, excluded tags and excluded blocks
4. The same sentence without and with French Typo

== Upgrade Notice ==

= 1.3.0 =
Ordinals such as 1ère now display with a superscript ending (1ʳᵉ) by default. Untick "Write the ending as superscript letters" in Settings > French Typo to keep plain letters. New installs start with the regular non-breaking space on. Display only: nothing stored changes.

== Changelog ==

Full history for all versions: [CHANGELOG.md](https://github.com/jaz-on/french-typo/blob/main/CHANGELOG.md) on GitHub.

= 1.3.0 =
* Added: Optional superscript endings for French ordinals (`1ère` → `1ʳᵉ`, `1er` → `1ᵉʳ`, `3ème` → `3ᵉ`), also for forms typed directly, written as plain-text letters so titles and feeds stay valid; on by default like the other rules, and it can be unticked because some screen readers and fonts handle these letters poorly
* Added: "Excluded tags" and "Excluded blocks" fields under Settings > French Typo > Show advanced options, and the matching `french_typo_excluded_tags` and `french_typo_excluded_blocks` filters, to leave some markup untouched (same idea as WordPress's `no_texturize_tags`). The Kadence Blocks table of contents compares the raw text of a heading with its rendered text, so non-breaking spaces left headings without an anchor: exclude the headings (`h1` to `h6`, or the `core/heading` block) to fix it
* Added: A column next to the settings with four short cards: about the plugin (version, author, links, "Buy me a coffee" button), Consistency for typing in the block editor (nothing is installed automatically), the French translation guide and SPTE
* Changed: Settings page redesigned: one page with panels in the admin colours instead of a narrow list, advanced options collapsed, a save bar that stays at the bottom of the screen, 44 px tap targets and a label on every field. The long explanations moved to the native contextual help (the Help button at the top right), and every group of options is a fieldset with a legend for screen readers
* Changed: Typographic characters are now output as literal characters (U+00A0, U+202F, ©, ®, ™) instead of HTML entities, so titles survive `rawurlencode()`, `json_encode()`, JSON-LD, Open Graph tags and `mailto:` links
* Changed: REST API: the "REST API responses" setting now switches the typography of REST fields off when it is disabled, and the fields are no longer processed a second time
* Changed: Safer defaults on a new install: the regular non-breaking space is on from the start, and a site whose language is French starts with the language restriction on Auto, so English content is left alone. Sites that saved their settings keep their choices; display only, nothing stored changes
* Removed: The direct link to the 5-star reviews, the unneeded `load_plugin_textdomain()` call and the orphan strings of the French catalog

= 1.2.5 =
* Added: `uninstall.php`: deleting the plugin from the Plugins screen now removes its options (multisite included)
* Fixed: Punctuation spacing no longer touches smileys (`:)`, `;-)`), `std::vector`, `C:\path`, IPv6 addresses, and no longer swallows line breaks (`Ligne\n!` stays on its own line)
* Fixed: Raw-zone detection: a `<code>` or `<pre>` mentioned inside an HTML comment no longer disables typography for the rest of the text, and a raw tag that is never closed is ignored instead of silencing everything after it (a closing tag now also closes a raw tag left open inside it)
* Fixed: Text starting with a shortcode or a bracket (`[Podcast] Quoi de neuf ?`, Divi / WPBakery `[et_pb_text]Bonjour : toi ![/et_pb_text]`) is now typographed instead of skipped; shortcode tags, including nested brackets, are protected from the first character
* Fixed: Non-breaking spaces are now only normalised when glued to the targeted punctuation: `&nbsp;` and U+00A0 inside `<pre>`, `<code>`, `<script>`, `<textarea>` and HTML attributes, prices and thousands separators (`12,50&nbsp;€`, `1 000`) and `&nbsp;&nbsp;&nbsp;` spacers are left exactly as written, including in narrow-space mode 2
* Fixed: ACF / Meta Box fields whose whole value is a URL, a `tel:` / `mailto:` link, CSS or JSON are no longer typographed (`tel:+33123`, `color: red; width: 100%`, `{"a": "b"}`); prose fields are unchanged
* Fixed: Text containing invalid or truncated UTF-8 no longer disappears: when a processing step fails, the original text is now returned untouched instead of an empty string
* Fixed: Settings page: the "Show advanced options" toggle no longer carries an `aria-label` that differs from its visible text (WCAG 2.5.3, label in name); the visible text is now its accessible name
* Fixed: Multilingual-plugin notice: "Dismiss this notice" on a site that never saved its settings no longer switches every typography rule off. The flag now has its own option, and a flag stored by 1.2.2 to 1.2.4 is still honoured
* Fixed: Multilingual-plugin notice: saving the settings no longer brings a dismissed notice back
* Fixed: `(c)`, `(r)` and `(tm)` no longer produce a broken entity (`&#169&#160;;`) when a narrow space is enabled: the `;` of the symbol entity was mistaken for punctuation
* Fixed: The Biography field of the profile screen (admin) no longer receives the typographic entities, so saving a profile no longer stores them in the database. The biography is also processed once on the public site instead of twice
* Fixed: `?`, `!` and `%` glued to an HTML entity (typically the curly quotes `&#8220;Pourquoi ?&#8221;` or the ellipsis `?&#8230;` produced by wptexturize, or `«&#8239;Pourquoi ?&#8239;»` with narrow spaces) now get their non-breaking space: the internal placeholders started with a word character, which defeated the punctuation rules
* Changed: Development tooling, no change for site visitors: the test scripts are now a PHPUnit suite (#17), `tests/HooksTest.php` checks that every filter is really attached with the right priority and argument count (#13), PHPStan level 5 runs in CI with a baseline (#16), and PHPCS configuration lives in `phpcs.xml.dist` with PHP compatibility checks for the supported floor (#15).
* Changed: CI runs the test suite on PHP 7.4 to 8.5, which backs the `Requires PHP: 7.4` header (#15).
* Changed: Faster processing of long HTML content (identical output): quicker tag and ordinal checks, a stronger cache key, and no caching of texts above 64 KB
* Changed: Internal cleanup, no change for site visitors: removed the settings sections and fields registered but never rendered (the settings page is drawn by hand), the shared symbols / ordinals / non-breaking-space sequence of `french_typo_replace()` now lives in one helper, `register_setting()` uses its array form, and the ordinal regexes use the `i` modifier instead of an inline `(?i)`
* Changed: Settings validation: input that is not an array now gives the default settings, and unknown keys are dropped before saving
* Changed: PHPStan baseline reduced from five entries to two (the other three were a false positive and a wrong argument type)

== Author & Credits ==

**Jason Rouet**
* Website: [jasonrouet.com](https://jasonrouet.com)
* Email: [bonjour@jasonrouet.com](mailto:bonjour@jasonrouet.com)
* WordPress.org: [profiles.wordpress.org/jaz_on/](https://profiles.wordpress.org/jaz_on/)

You can support this project on [Buy Me a Coffee](https://buymeacoffee.com/jasonrouet) or [GitHub Sponsors](https://github.com/sponsors/jaz-on).

This plugin is a fork of **French Typo** created by Gilles Marchand (master_shiva), completely rebuilt since March 2024 with the help of [Jean-Baptiste Audras](https://profiles.wordpress.org/audrasjb/). Inspired by [TypoFR](https://wordpress.org/plugins/typofr/), [Orthotypo](https://wordpress.org/plugins/orthotypo-orthotypographie-automatique/), and [Consistency](https://wordpress.org/plugins/consistency/).
