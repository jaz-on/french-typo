<?php
/**
 * Plugin Name: French Typo
 * Plugin URI: https://github.com/jaz-on/french-typo
 * Description: Automatically applies French typography rules to your content: non-breaking spaces before punctuation marks (; : ! ? % « »), optional French ordinal abbreviations (e.g. 1ère → 1re, 3ème → 3e), and special character replacements ((c) → ©, (r) → ®, (tm)/(TM) → ™).
 * Version: 1.3.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: Jason Rouet
 * Author URI: https://profiles.wordpress.org/jaz_on/
 * Contributors: jaz_on, audrasjb, juliobox, beryldlg
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: french-typo
 * Domain Path: /languages
 * GitHub Plugin URI: https://github.com/jaz-on/french-typo
 * Primary Branch: main
 *
 * @package French_Typo
 */

// Security check: prevent direct access to the file.
defined( 'ABSPATH' ) || die( 'Silence is golden.' );

define( 'FRENCH_TYPO_VERSION', '1.3.0' );
define( 'FRENCH_TYPO_FILE', __FILE__ );

/**
 * Initialize plugin hooks.
 *
 * Sets up filters for content processing and admin menu if in admin area.
 *
 * @since 1.0.0
 */
function french_typo_hooks() {
	// Apply typography rules to post titles and content.
	add_filter( 'the_title', 'french_typo_replace_wrapper' );
	add_filter( 'the_content', 'french_typo_replace_wrapper' );
	add_filter( 'the_excerpt', 'french_typo_replace_wrapper' );

	// Apply to widgets.
	add_filter( 'widget_text', 'french_typo_replace_wrapper' );
	add_filter( 'widget_text_content', 'french_typo_replace_wrapper' );
	add_filter( 'widget_block_content', 'french_typo_replace_wrapper' );
	add_filter( 'widget_title', 'french_typo_replace_wrapper' );
	add_filter( 'widget_text_title', 'french_typo_replace_wrapper' );
	add_filter( 'widget_block_title', 'french_typo_replace_wrapper' );

	// Apply to menu items.
	add_filter( 'wp_nav_menu_items', 'french_typo_replace_wrapper' );

	// Apply to taxonomies (categories, tags, custom taxonomies).
	add_filter( 'term_description', 'french_typo_replace_wrapper' );
	add_filter( 'single_term_title', 'french_typo_replace_wrapper' );
	add_filter( 'single_cat_title', 'french_typo_replace_wrapper' );
	add_filter( 'single_tag_title', 'french_typo_replace_wrapper' );
	add_filter( 'single_post_type_archive_title', 'french_typo_replace_wrapper' );

	// Apply to archive titles and descriptions.
	add_filter( 'get_the_archive_title', 'french_typo_replace_wrapper' );
	add_filter( 'get_the_archive_description', 'french_typo_replace_wrapper' );

	// Apply to comments.
	add_filter( 'comment_text', 'french_typo_replace_wrapper' );
	add_filter( 'get_comment_author', 'french_typo_replace_wrapper' );

	// Support for Advanced Custom Fields (ACF).
	if ( function_exists( 'get_field' ) ) {
		add_filter( 'acf/format_value/type=text', 'french_typo_replace_custom_field' );
		add_filter( 'acf/format_value/type=textarea', 'french_typo_replace_custom_field' );
		add_filter( 'acf/format_value/type=wysiwyg', 'french_typo_replace_custom_field' );
	}

	// Support for Meta Box plugin.
	if ( function_exists( 'rwmb_get_value' ) ) {
		add_filter( 'rwmb_the_value', 'french_typo_replace_custom_field' );
	}

	// Apply to RSS feeds.
	add_filter( 'the_title_rss', 'french_typo_replace_rss_title' );
	add_filter( 'the_content_feed', 'french_typo_replace_rss_content' );
	add_filter( 'the_excerpt_rss', 'french_typo_replace_rss_excerpt' );
	add_filter( 'comment_text_rss', 'french_typo_replace_rss_comment' );

	// Apply to user profiles.
	add_filter( 'get_user_metadata', 'french_typo_user_meta', 10, 5 );

	// Apply to breadcrumbs (Yoast, Rank Math, SEOPress).
	if ( defined( 'WPSEO_VERSION' ) ) {
		add_filter( 'wpseo_breadcrumb_links', 'french_typo_breadcrumbs' );
	}
	if ( defined( 'RANK_MATH_VERSION' ) ) {
		add_filter( 'rank_math/frontend/breadcrumb/items', 'french_typo_breadcrumbs' );
	}
	if ( defined( 'SEOPRESS_VERSION' ) ) {
		add_filter( 'seopress_breadcrumbs_items', 'french_typo_breadcrumbs' );
	}

	// Support for SEO plugins meta descriptions.
	// Yoast SEO.
	if ( defined( 'WPSEO_VERSION' ) ) {
		add_filter( 'wpseo_metadesc', 'french_typo_replace' );
		add_filter( 'wpseo_title', 'french_typo_replace' );
		add_filter( 'wpseo_opengraph_title', 'french_typo_replace' );
		add_filter( 'wpseo_opengraph_desc', 'french_typo_replace' );
		add_filter( 'wpseo_twitter_title', 'french_typo_replace' );
		add_filter( 'wpseo_twitter_description', 'french_typo_replace' );
	}
	// Rank Math.
	if ( defined( 'RANK_MATH_VERSION' ) ) {
		add_filter( 'rank_math/frontend/title', 'french_typo_replace' );
		add_filter( 'rank_math/frontend/description', 'french_typo_replace' );
		add_filter( 'rank_math/opengraph/title', 'french_typo_replace' );
		add_filter( 'rank_math/opengraph/description', 'french_typo_replace' );
		add_filter( 'rank_math/twitter/title', 'french_typo_replace' );
		add_filter( 'rank_math/twitter/description', 'french_typo_replace' );
	}
	// SEOPress.
	if ( defined( 'SEOPRESS_VERSION' ) ) {
		add_filter( 'seopress_titles_title', 'french_typo_replace' );
		add_filter( 'seopress_titles_desc', 'french_typo_replace' );
		add_filter( 'seopress_social_og_title', 'french_typo_replace' );
		add_filter( 'seopress_social_og_desc', 'french_typo_replace' );
		add_filter( 'seopress_social_twitter_title', 'french_typo_replace' );
		add_filter( 'seopress_social_twitter_desc', 'french_typo_replace' );
	}

	// Generic filter for custom fields and other content.
	add_filter( 'french_typo_process_text', 'french_typo_replace' );

	// Blocks listed in the settings or by the `french_typo_excluded_blocks` filter are left untouched.
	add_filter( 'render_block', 'french_typo_render_block', 10, 2 );
	// Last chance to remove the markers when typography did not run on that content (feature off, other language).
	add_filter( 'the_content', 'french_typo_strip_skip_markers', 9999 );
	add_filter( 'widget_block_content', 'french_typo_strip_skip_markers', 9999 );

	// Only load admin functionality when in WordPress admin area.
	if ( is_admin() ) {
		require_once __DIR__ . '/includes/admin.php';

		add_action( 'admin_menu', 'french_typo_admin_menu' );
		add_action( 'admin_init', 'french_typo_admin_init' );
		add_action( 'admin_init', 'french_typo_handle_mlp_notice_dismiss' );
		add_action( 'admin_notices', 'french_typo_mlp_notice' );
		add_action( 'admin_enqueue_scripts', 'french_typo_admin_enqueue_scripts' );
		add_filter( 'plugin_action_links_' . plugin_basename( FRENCH_TYPO_FILE ), 'french_typo_action_links' );
		add_filter( 'plugin_row_meta', 'french_typo_plugin_row_meta', 10, 2 );
	}
}
add_action( 'init', 'french_typo_hooks' );

/**
 * Per-request memory of the plugin: one place for everything that is computed once and reused.
 *
 * Keys in use: `options` and `options_raw` (the processed settings and the stored value they come
 * from), `blocks` (excluded blocks), `replace` (results of french_typo_replace()) and `hash_algo`.
 * Nothing here needs a manual invalidation: the settings entries are rebuilt as soon as the stored
 * option differs from the one they were built from (see french_typo_get_options()).
 *
 * @since 1.3.0
 *
 * @param bool $flush Pass true to empty the store (tests, or code that must force a fresh read).
 * @return array Reference to the store.
 */
function &french_typo_cache_store( $flush = false ) {
	static $store = array();

	if ( $flush ) {
		$store = array();
	}
	return $store;
}

/**
 * Get plugin options with static cache and processed values.
 *
 * Retrieves plugin options from database, processes them, and caches them in memory
 * to avoid repeated processing. WordPress already caches options via get_option(), so reading the
 * stored value on every call is cheap, and it is what keeps the cache correct: the processed copy
 * is reused only while the stored option is identical to the one it was built from. Saving the
 * settings, switching site on a multisite or any other change therefore takes effect immediately,
 * with no hook and no flag to maintain.
 *
 * @since 1.0.0
 *
 * @return array Processed plugin options array with ready-to-use values.
 */
function french_typo_get_options() {
	$raw_options = get_option( 'french_typo_options', array() );
	$store       = &french_typo_cache_store();

	if ( isset( $store['options'] ) && $store['options_raw'] === $raw_options ) {
		return $store['options'];
	}

	// The stored option changed: everything derived from it is rebuilt.
	unset( $store['options'], $store['options_raw'], $store['blocks'] );

	// Default values for all options.
	$defaults = array(
		// Regular non-breaking space (1) from the start; 2 is the thin one, false switches the rule off.
		'narrow_space'                 => 1,
		'special_characters'           => true,
		'apply_to_titles'              => true,
		'apply_to_content'             => true,
		'apply_to_excerpts'            => true,
		'apply_to_widgets'             => true,
		'apply_to_menus'               => true,
		'apply_to_custom_fields'       => true,
		'apply_to_taxonomies'          => true,
		'apply_to_archives'            => true,
		'apply_to_comments'            => true,
		'apply_to_rss'                 => true,
		'apply_to_rest_api'            => true,
		'apply_to_user_profiles'       => true,
		'apply_to_breadcrumbs'         => true,
		'ordinal_abbreviations'        => true,
		// Ordinal suffix as superscript letters (1.3.0), on like the other typography rules: see french_typo_apply_ordinal_abbreviations().
		'ordinal_superscript'          => true,
		// Language restriction (1.2.2).
		// One of: off, auto_fr, custom. A site whose own locale is French starts on auto_fr, so English content is left alone.
		'language_restriction_mode'    => 0 === strpos( (string) get_locale(), 'fr' ) ? 'auto_fr' : 'off',
		'language_restriction_locales' => array(),
		// Exclusions (1.3.0): comma-separated tag names and block names left untouched.
		'excluded_tags'                => '',
		'excluded_blocks'              => '',
		'mlp_notice_dismissed'         => false,
	);

	// Merge raw options with defaults using wp_parse_args().
	$options = wp_parse_args( $raw_options, $defaults );
	if ( $options['narrow_space'] ) {
		// Literal characters, not entities: they survive rawurlencode(), json_encode() and plain-text consumers.
		$options['narrow_space'] = 1 === $options['narrow_space'] ? "\u{00A0}" : "\u{202F}";
	} else {
		$options['narrow_space'] = false;
	}

	$store['options']     = $options;
	$store['options_raw'] = $raw_options;
	return $options;
}

/**
 * Normalize HTML tag name to local lowercase (strip XML / SVG prefix).
 *
 * @since 1.2.0
 *
 * @param string $name Raw tag name from markup.
 * @return string Local tag name.
 */
function french_typo_markup_tag_local_name( $name ) {
	$name = strtolower( $name );
	if ( false !== strpos( $name, ':' ) ) {
		$parts = explode( ':', $name );
		return end( $parts );
	}
	return $name;
}

/**
 * Whether a pre opening tag is Gutenberg Verse without the Code block class.
 *
 * @since 1.2.0
 *
 * @param string $attr_region Text between the tag name and the closing '>'.
 * @return bool True when typography should still run inside (do not push pre on stack).
 */
function french_typo_markup_pre_is_verse_not_code( $attr_region ) {
	if ( ! preg_match( '#\bclass\s*=\s*("|\')([^"\']*)\1#iu', $attr_region, $m ) ) {
		return false;
	}
	$classes = $m[2];
	if ( ! preg_match( '#\bwp-block-verse\b#iu', $classes ) ) {
		return false;
	}
	if ( preg_match( '#\bwp-block-code\b#iu', $classes ) ) {
		return false;
	}
	return true;
}

/**
 * Update stack of raw-text elements (script, style, pre, code, textarea) from one wp_html_split() tag segment.
 *
 * Rules for malformed HTML:
 * - HTML comments are ignored: a raw tag written inside `<!-- ... -->` neither opens nor closes anything.
 * - A closing tag pops the nearest matching open tag, discarding any raw tag left open above it
 *   (`<pre><code>x</pre>` ends both).
 * - A closing tag with no matching open tag is ignored.
 * - An opening tag that is never closed is handled by the caller: french_typo_replace() ignores it
 *   (second pass, using the segment index stored with each stack entry) so it cannot silence the rest of the text.
 *
 * @since 1.2.0
 *
 * @param array      $stack       Stack of open raw tag local names (modified by reference).
 * @param string     $segment     Full tag segment starting with '<'.
 * @param int        $segment_idx Index of the segment in the wp_html_split() result.
 * @param array|null $stack_idx   Optional parallel stack of segment indexes (modified by reference).
 */
function french_typo_markup_stack_update( array &$stack, $segment, $segment_idx = 0, &$stack_idx = null, array $extra_tags = array() ) {
	static $raw_flip  = null;
	static $void_flip = null;

	if ( null === $raw_flip ) {
		$raw_flip  = array_flip( array( 'script', 'style', 'pre', 'code', 'textarea' ) );
		$void_flip = array_flip(
			array(
				'area',
				'base',
				'br',
				'col',
				'embed',
				'hr',
				'img',
				'input',
				'link',
				'meta',
				'param',
				'source',
				'track',
				'wbr',
			)
		);
	}

	// Extra skipped tags (`french_typo_excluded_tags` filter) behave like raw-text tags.
	$extra_flip = array();
	$fast_regex = '/script|style|pre|code|textarea|french-typo-skip/i';
	if ( ! empty( $extra_tags ) ) {
		$extra_flip = array_flip( $extra_tags );
		$fast_regex = '/script|style|pre|code|textarea|french-typo-skip|' . implode( '|', array_map( 'preg_quote', $extra_tags ) ) . '/i';
	}

	// Fast reject: a segment that never mentions one of the raw-text names (in any case, with
	// or without a namespace prefix) cannot open or close one, so skip the regexes below.
	if ( ! preg_match( $fast_regex, $segment ) ) {
		return;
	}

	// HTML comments (and wp:* block delimiters) never open or close a raw zone, except the two markers
	// that french_typo_render_block() puts around the output of an excluded block.
	if ( 0 === strncmp( $segment, '<!--', 4 ) ) {
		if ( '<!--french-typo-skip-->' === $segment ) {
			$stack[] = 'french-typo-skip';
			if ( is_array( $stack_idx ) ) {
				$stack_idx[] = $segment_idx;
			}
		} elseif ( '<!--/french-typo-skip-->' === $segment ) {
			for ( $k = count( $stack ) - 1; $k >= 0; $k-- ) {
				if ( 'french-typo-skip' === $stack[ $k ] ) {
					array_splice( $stack, $k );
					if ( is_array( $stack_idx ) ) {
						array_splice( $stack_idx, $k );
					}
					break;
				}
			}
		}
		return;
	}

	$events = array();

	if ( preg_match_all( '#</\s*([A-Za-z0-9:]+)\s*>#u', $segment, $m, PREG_OFFSET_CAPTURE ) ) {
		foreach ( $m[0] as $i => $hit ) {
			$nm = french_typo_markup_tag_local_name( $m[1][ $i ][0] );
			if ( isset( $raw_flip[ $nm ] ) || isset( $extra_flip[ $nm ] ) ) {
				$events[ $hit[1] ] = array( 'close', $nm );
			}
		}
	}

	if ( preg_match_all( '#<\s*(?!/)([A-Za-z0-9:]+)([^>]*)>#u', $segment, $m, PREG_OFFSET_CAPTURE ) ) {
		foreach ( $m[0] as $i => $hit ) {
			$nm   = french_typo_markup_tag_local_name( $m[1][ $i ][0] );
			$rest = $m[2][ $i ][0];
			if ( ! isset( $raw_flip[ $nm ] ) && ! isset( $extra_flip[ $nm ] ) ) {
				continue;
			}
			if ( isset( $void_flip[ $nm ] ) ) {
				continue;
			}
			if ( preg_match( '#/\s*$#u', $rest ) ) {
				continue;
			}
			if ( 'pre' === $nm && french_typo_markup_pre_is_verse_not_code( $rest ) ) {
				continue;
			}
			$events[ $hit[1] ] = array( 'open', $nm );
		}
	}

	ksort( $events, SORT_NUMERIC );
	foreach ( $events as $ev ) {
		if ( 'close' === $ev[0] ) {
			for ( $k = count( $stack ) - 1; $k >= 0; $k-- ) {
				if ( $stack[ $k ] === $ev[1] ) {
					array_splice( $stack, $k );
					if ( is_array( $stack_idx ) ) {
						array_splice( $stack_idx, $k );
					}
					break;
				}
			}
		} else {
			$stack[] = $ev[1];
			if ( is_array( $stack_idx ) ) {
				$stack_idx[] = $segment_idx;
			}
		}
	}
}

/**
 * Split a comma or space separated list of names and keep the valid, unique, lowercase ones.
 *
 * @since 1.3.0
 *
 * @param mixed  $value   Raw list (anything but a string is treated as empty).
 * @param string $pattern PCRE that every name must match.
 * @return string[] Valid names, in order.
 */
function french_typo_parse_name_list( $value, $pattern ) {
	if ( ! is_string( $value ) || '' === trim( $value ) ) {
		return array();
	}
	$names = array();
	foreach ( preg_split( '/[\s,]+/', strtolower( $value ), -1, PREG_SPLIT_NO_EMPTY ) as $name ) {
		if ( preg_match( $pattern, $name ) ) {
			$names[] = $name;
		}
	}
	return array_values( array_unique( $names ) );
}

/**
 * Tags whose content is left untouched in addition to the raw-text ones (script, style, pre, code, textarea).
 *
 * Same idea as core's `no_texturize_tags` filter. Some blocks (the table of contents of Kadence Blocks)
 * compare the raw heading text with the rendered one to anchor headings, and non-breaking spaces break
 * that comparison: a site can leave such tags (e.g. h1 to h6) alone, from the settings page or with the
 * `french_typo_excluded_tags` filter. Nothing is excluded by default.
 *
 * @since 1.3.0
 *
 * @return string[] Lowercase tag names.
 */
function french_typo_get_excluded_tags() {
	$options = french_typo_get_options();
	$tags    = french_typo_parse_name_list( isset( $options['excluded_tags'] ) ? $options['excluded_tags'] : '', '/^[a-z][a-z0-9]*$/' );
	if ( function_exists( 'apply_filters' ) ) {
		/**
		 * Filters the tags whose content French Typo leaves untouched.
		 *
		 * @since 1.3.0
		 *
		 * @param string[] $tags Lowercase tag names, e.g. array( 'h2', 'figcaption' ). Starts with the tags
		 *                       entered in the settings, empty by default.
		 */
		$tags = apply_filters( 'french_typo_excluded_tags', $tags );
	}
	$clean = array();
	foreach ( $tags as $tag ) {
		$tag = strtolower( trim( $tag ) );
		if ( preg_match( '/^[a-z][a-z0-9]*$/', $tag ) ) {
			$clean[] = $tag;
		}
	}
	return array_values( array_unique( $clean ) );
}

/**
 * Blocks whose whole output is left untouched.
 *
 * Counterpart of french_typo_get_excluded_tags() for blocks, from the settings page or the
 * `french_typo_excluded_blocks` filter. Nothing is excluded by default. The result is computed once
 * per request because it is read for every rendered block.
 *
 * @since 1.3.0
 *
 * @return string[] Block names such as `kadence/tableofcontents`.
 */
function french_typo_get_excluded_blocks() {
	// Read the options first: when the stored option changed, this also drops the cached list below.
	$options = french_typo_get_options();
	$store   = &french_typo_cache_store();
	if ( isset( $store['blocks'] ) ) {
		return $store['blocks'];
	}

	$pattern = '#^[a-z0-9-]+/[a-z0-9-]+$#';
	$blocks  = french_typo_parse_name_list( isset( $options['excluded_blocks'] ) ? $options['excluded_blocks'] : '', $pattern );
	if ( function_exists( 'apply_filters' ) ) {
		/**
		 * Filters the blocks whose output French Typo leaves untouched.
		 *
		 * @since 1.3.0
		 *
		 * @param string[] $blocks Block names, e.g. array( 'core/code', 'kadence/tableofcontents' ). Starts
		 *                         with the blocks entered in the settings, empty by default.
		 */
		$blocks = apply_filters( 'french_typo_excluded_blocks', $blocks );
	}
	$clean = array();
	foreach ( $blocks as $block ) {
		$block = strtolower( trim( $block ) );
		if ( preg_match( $pattern, $block ) ) {
			$clean[] = $block;
		}
	}
	$store['blocks'] = array_values( array_unique( $clean ) );
	return $store['blocks'];
}

/**
 * Mark the output of an excluded block so that french_typo_replace() skips it.
 *
 * The markers are HTML comments, removed again by french_typo_replace(). They are the only comments
 * that open or close a raw zone in french_typo_markup_stack_update().
 *
 * @since 1.3.0
 *
 * @param string $content Rendered block HTML.
 * @param array  $block   Parsed block.
 * @return string Block HTML, wrapped in the markers when the block is excluded.
 */
function french_typo_render_block( $content, $block ) {
	if ( '' === $content || empty( $block['blockName'] ) ) {
		return $content;
	}
	$excluded = french_typo_get_excluded_blocks();
	if ( empty( $excluded ) || ! in_array( $block['blockName'], $excluded, true ) ) {
		return $content;
	}
	return '<!--french-typo-skip-->' . $content . '<!--/french-typo-skip-->';
}

/**
 * Remove the markers put around excluded blocks by french_typo_render_block().
 *
 * french_typo_replace() already removes them when it processes the text. This runs at the very end of
 * the content filters for the cases where it did not (typography off for that area, or a language the
 * restriction leaves alone), so that no marker comment reaches the page.
 *
 * @since 1.3.0
 *
 * @param string $text Filtered content.
 * @return string Content without the markers.
 */
function french_typo_strip_skip_markers( $text ) {
	if ( false !== strpos( $text, 'french-typo-skip' ) ) {
		return str_replace( array( '<!--french-typo-skip-->', '<!--/french-typo-skip-->' ), '', $text );
	}
	return $text;
}

/**
 * Generic wrapper function for French typo filters.
 * Uses current_filter() to determine which option to check.
 * Optimized for performance - no closures, single function for all simple filters.
 *
 * @since 1.1
 *
 * @param string $text The text to process.
 * @return string The processed text.
 */
function french_typo_replace_wrapper( $text ) {
	// Map hooks to option keys (static for performance).
	static $hook_option_map = array(
		'the_title'                      => 'apply_to_titles',
		'the_content'                    => 'apply_to_content',
		'the_excerpt'                    => 'apply_to_excerpts',
		'widget_text'                    => 'apply_to_widgets',
		'widget_text_content'            => 'apply_to_widgets',
		'widget_block_content'           => 'apply_to_widgets',
		'widget_title'                   => 'apply_to_widgets',
		'widget_text_title'              => 'apply_to_widgets',
		'widget_block_title'             => 'apply_to_widgets',
		'wp_nav_menu_items'              => 'apply_to_menus',
		'term_description'               => 'apply_to_taxonomies',
		'single_term_title'              => 'apply_to_taxonomies',
		'single_cat_title'               => 'apply_to_taxonomies',
		'single_tag_title'               => 'apply_to_taxonomies',
		'single_post_type_archive_title' => 'apply_to_taxonomies',
		'get_the_archive_title'          => 'apply_to_archives',
		'get_the_archive_description'    => 'apply_to_archives',
		'comment_text'                   => 'apply_to_comments',
		'get_comment_author'             => 'apply_to_comments',
	);
	// Filters where get_the_ID() reliably yields the current post.
	static $post_level_filters = array(
		'the_title'   => true,
		'the_content' => true,
		'the_excerpt' => true,
	);

	$current = current_filter();

	// Get the option key for this hook.
	$option_key = $hook_option_map[ $current ] ?? null;

	// Check if processing is enabled for this content type.
	$options = french_typo_get_options();
	if ( $options[ $option_key ] ) {
		// Post fields served by the REST API follow the "REST API responses" setting.
		if ( isset( $post_level_filters[ $current ] ) && french_typo_rest_output_is_off( $options ) ) {
			return $text;
		}
		$post_id = null;
		if ( isset( $post_level_filters[ $current ] ) && function_exists( 'get_the_ID' ) ) {
			$resolved = get_the_ID();
			if ( is_int( $resolved ) && $resolved > 0 ) {
				$post_id = $resolved;
			}
		}
		return french_typo_replace( $text, $post_id );
	}

	return $text;
}

/**
 * Whether a custom field value looks like data rather than prose: URL, tel:/mailto: link, CSS or JSON.
 *
 * Judged on the shape of the whole value, so that prose merely mentioning a URL is still typographed.
 *
 * @since 1.2.5
 *
 * @param string $value Custom field value.
 * @return bool True when the value must be left untouched.
 */
function french_typo_value_is_technical( $value ) {
	$value = trim( $value );
	if ( '' === $value ) {
		return false;
	}

	// URL or link scheme (single line, no markup): https://…, tel:+33…, mailto:…, //cdn…, www.…
	if ( preg_match( '#^(?:(?:https?|ftps?|wss?|tel|sms|mailto|geo|webcal|callto|skype|whatsapp|data|file|javascript):|//|www\.)[^\r\n<>]*$#i', $value ) ) {
		return true;
	}

	// JSON object or array.
	$first = $value[0];
	if ( ( '{' === $first || '[' === $first ) && is_array( json_decode( $value, true ) ) ) {
		return true;
	}

	// CSS: declarations (`prop: value;` with the colon glued to the property, as no French prose does) or a rule set.
	if ( preg_match( '#^[a-z-]+:[^;{}<>]*;#i', $value ) || preg_match( '#^[.\#@a-z][^{}<>]*\{[^{}<>]*:[^{}<>]*\}$#i', $value ) ) {
		return true;
	}

	return false;
}

/**
 * Apply French typography rules to custom fields.
 *
 * Wrapper function that checks if custom field processing is enabled before applying rules.
 *
 * @since 1.0.0
 *
 * @param mixed  $value     The custom field value to process.
 * @return mixed The processed custom field value.
 */
function french_typo_replace_custom_field( $value ) {
	// Only process string values.
	if ( ! is_string( $value ) ) {
		return $value;
	}

	$options = french_typo_get_options();
	if ( $options['apply_to_custom_fields'] ) {
		if ( french_typo_value_is_technical( $value ) ) {
			return $value;
		}
		return french_typo_replace( $value );
	}
	return $value;
}


/**
 * Apply French typography rules to RSS feed titles.
 *
 * Wrapper function that checks if RSS processing is enabled before applying rules.
 *
 * @since 1.0.0
 *
 * @param string $text The RSS title text to process.
 * @return string The processed RSS title text.
 */
function french_typo_replace_rss_title( $text ) {
	$options = french_typo_get_options();
	if ( $options['apply_to_rss'] && $options['apply_to_titles'] ) {
		return french_typo_replace( $text );
	}
	return $text;
}

/**
 * Apply French typography rules to RSS feed content.
 *
 * Wrapper function that checks if RSS processing is enabled before applying rules.
 *
 * @since 1.0.0
 *
 * @param string $text The RSS content text to process.
 * @return string The processed RSS content text.
 */
function french_typo_replace_rss_content( $text ) {
	$options = french_typo_get_options();
	if ( $options['apply_to_rss'] && $options['apply_to_content'] ) {
		return french_typo_replace( $text );
	}
	return $text;
}

/**
 * Apply French typography rules to RSS feed excerpts.
 *
 * Wrapper function that checks if RSS processing is enabled before applying rules.
 *
 * @since 1.0.0
 *
 * @param string $text The RSS excerpt text to process.
 * @return string The processed RSS excerpt text.
 */
function french_typo_replace_rss_excerpt( $text ) {
	$options = french_typo_get_options();
	if ( $options['apply_to_rss'] && $options['apply_to_excerpts'] ) {
		return french_typo_replace( $text );
	}
	return $text;
}

/**
 * Apply French typography rules to RSS feed comments.
 *
 * Wrapper function that checks if RSS processing is enabled before applying rules.
 *
 * @since 1.0.0
 *
 * @param string $text The RSS comment text to process.
 * @return string The processed RSS comment text.
 */
function french_typo_replace_rss_comment( $text ) {
	$options = french_typo_get_options();
	if ( $options['apply_to_rss'] && $options['apply_to_comments'] ) {
		return french_typo_replace( $text );
	}
	return $text;
}

/**
 * Whether the display filters must stay silent because the current request is a REST API request
 * and the "REST API responses" setting is off.
 *
 * `title.rendered`, `content.rendered` and `excerpt.rendered` are built with `the_title`, `the_content`
 * and `the_excerpt`, which French Typo already filters: the setting only has to switch those filters
 * off for REST requests, and nothing needs to be processed a second time.
 *
 * @since 1.3.0
 *
 * @param array $options Processed plugin options from french_typo_get_options().
 * @return bool True when the text must be returned untouched.
 */
function french_typo_rest_output_is_off( $options ) {
	return defined( 'REST_REQUEST' ) && REST_REQUEST && empty( $options['apply_to_rest_api'] );
}

/**
 * Apply French typography rules to user metadata (biography).
 *
 * Hooks `get_user_metadata`, fetches the raw value without recursion, then returns
 * the processed value when the biography (`description`) field is read on the public
 * site. This is the only biography path (get_the_author_description would reread the same
 * meta and process it twice); it does nothing in the admin.
 *
 * @since 1.0.0
 *
 * @param mixed  $pre_value  Value to return if short-circuiting, or null to continue.
 * @param int    $object_id  User ID.
 * @param string $meta_key   Meta key.
 * @param bool   $single     Whether to return a single value.
 * @param string $meta_type  Object type (must be `user`).
 * @return mixed Filtered meta, or $pre_value to let WordPress load meta normally.
 */
function french_typo_user_meta( $pre_value, $object_id, $meta_key, $single, $meta_type ) {
	if ( 'user' !== $meta_type || 'description' !== $meta_key ) {
		return $pre_value;
	}

	// Never in the admin: the Biography textarea would receive the entities and saving would store them.
	if ( is_admin() ) {
		return $pre_value;
	}

	$options = french_typo_get_options();
	if ( ! $options['apply_to_user_profiles'] ) {
		return $pre_value;
	}

	remove_filter( 'get_user_metadata', 'french_typo_user_meta', 10 );
	$value = get_user_meta( $object_id, $meta_key, $single );
	add_filter( 'get_user_metadata', 'french_typo_user_meta', 10, 5 );

	if ( is_string( $value ) ) {
		return french_typo_replace( $value );
	}

	if ( is_array( $value ) ) {
		return array_map( 'french_typo_replace', $value );
	}

	return $pre_value;
}

/**
 * Apply French typography rules to breadcrumbs.
 *
 * Processes breadcrumb items from SEO plugins.
 *
 * @since 1.0.0
 *
 * @param array $items Array of breadcrumb items.
 * @return array Modified array of breadcrumb items.
 */
function french_typo_breadcrumbs( $items ) {
	$options = french_typo_get_options();
	if ( $options['apply_to_breadcrumbs'] ) {
		foreach ( $items as $key => $item ) {
			if ( isset( $item['text'] ) && is_string( $item['text'] ) ) {
				$items[ $key ]['text'] = french_typo_replace( $item['text'] );
			}
			if ( isset( $item['title'] ) && is_string( $item['title'] ) ) {
				$items[ $key ]['title'] = french_typo_replace( $item['title'] );
			}
		}
	}
	return $items;
}

/**
 * Normalize French ordinal abbreviations in a plain-text segment (1ère → 1re, 3ème → 3e, n-ième → nième).
 *
 * English forms (1st, 2nd) and non-standard 1ème are left unchanged. Uses UTF-8-safe patterns.
 * With `$superscript`, the ending of every French ordinal, converted or typed that way (1er, 1re, 1res,
 * 2e, 3es, nième), is written with Unicode modifier letters (1ʳᵉ, 3ᵉ, nⁱᵉᵐᵉ): plain text, so it is
 * safe in titles, attributes and feeds, unlike a `<sup>` tag.
 *
 * @since 1.2.0
 * @since 1.3.0 Added `$superscript`.
 *
 * @param string $segment     Text segment (no HTML tags).
 * @param bool   $superscript Whether to write the ending as superscript letters.
 * @return string|null Segment with ordinal abbreviations normalized, or null when a regex fails
 *                      (invalid UTF-8): the caller must then keep the original text.
 */
function french_typo_apply_ordinal_abbreviations( $segment, $superscript = false ) {
	// Fewer than 3 characters: return as is. Characters are at most 6 bytes in UTF-8 (even malformed),
	// so from 18 bytes on there are at least 3 of them and mb_strlen() can be skipped.
	$byte_length = strlen( $segment );
	if ( $byte_length < 3 || ( $byte_length < 18 && mb_strlen( $segment ) < 3 ) ) {
		return $segment;
	}

	// Safe entry gate: the conversions below all need an è / È (UTF-8 bytes C3 A8 / C3 88), and the
	// superscript pass a digit or an n / x. Without any of them nothing can match, so skip the patterns.
	// Invalid UTF-8 must still give null, as the patterns' `u` flag would.
	$may_convert = false !== strpos( $segment, "\xC3\xA8" ) || false !== strpos( $segment, "\xC3\x88" );
	if ( ! $may_convert && ! ( $superscript && 1 === preg_match( '/[0-9]|ième/', $segment ) ) ) {
		return false === preg_match( '//u', $segment ) ? null : $segment;
	}

	// Indefinite ordinals: n-ième / x-ième (hyphen, non-breaking hyphen, en dash).
	$segment = preg_replace_callback(
		'#(?<![\p{L}\p{N}])([nNxX])([\-\x{2011}\x{2013}])ième(?![\p{L}\p{N}])#iu',
		static function ( $m ) {
			return $m[1] . 'ième';
		},
		$segment
	);
	if ( null === $segment ) {
		return null;
	}

	// Feminine first: 1ère → 1re (not 11ère, 21ère, etc.).
	$segment = preg_replace_callback(
		'#(?<![0-9])1(?![0-9])(ère)#iu',
		static function ( $m ) {
			$s       = $m[1];
			$first   = mb_substr( $s, 0, 1, 'UTF-8' );
			$last    = mb_substr( $s, 2, 1, 'UTF-8' );
			$r_upper = ( mb_strtoupper( $first, 'UTF-8' ) === $first && preg_match( '/\p{L}/u', $first ) );
			$r_char  = $r_upper ? 'R' : 'r';
			$e_char  = ( mb_strtoupper( $last, 'UTF-8' ) === $last && preg_match( '/\p{L}/u', $last ) ) ? 'E' : 'e';
			return '1' . $r_char . $e_char;
		},
		$segment
	);
	if ( null === $segment ) {
		return null;
	}

	// Abbreviated ordinals ≥ 2: Nème → Ne for N in 2–999 (single digit 2–9 or 10–999).
	$segment = preg_replace_callback(
		'#(?<![0-9])((?:[2-9]|[1-9][0-9]{1,2}))(ème)(?![0-9])#iu',
		static function ( $m ) {
			$num  = $m[1];
			$suf  = $m[2];
			$last = mb_substr( $suf, -1, 1, 'UTF-8' );
			$e_ch = ( mb_strtoupper( $last, 'UTF-8' ) === $last && preg_match( '/\p{L}/u', $last ) ) ? 'E' : 'e';
			return $num . $e_ch;
		},
		$segment
	);
	if ( null === $segment || ! $superscript ) {
		return $segment; // Null on failure, see @return.
	}

	// Superscript: the ending of 1er / 1re / 1ers / 1res, of 2e to 999e (and their plural) and of nième / xième,
	// converted above or typed that way. Not 1e (a letter in 1e5), and not when a digit, a letter or a
	// number sign follows (5e-3, 1e5, 3e3e3e): only a real ordinal is touched.
	$map    = array(
		'r' => "\u{02B3}",
		'R' => "\u{1D3F}",
		'e' => "\u{1D49}",
		'E' => "\u{1D31}",
		's' => "\u{02E2}",
		'S' => "\u{02E2}",
		'i' => "\u{2071}",
		'I' => "\u{2071}",
		'è' => "\u{1D49}",
		'È' => "\u{1D31}",
		'm' => "\u{1D50}",
		'M' => "\u{1D50}",
	);
	$to_sup = static function ( $suffix ) use ( $map ) {
		$out = '';
		foreach ( preg_split( '//u', $suffix, -1, PREG_SPLIT_NO_EMPTY ) as $char ) {
			$out .= isset( $map[ $char ] ) ? $map[ $char ] : $char;
		}
		return $out;
	};
	$stop   = '(?![\p{L}\p{N}]|[\-\x{2011}\x{2013}\x{2212}+.,]\p{N})';

	return preg_replace_callback(
		'#(?<![\p{L}\p{N}])(?:(1)(er|re)(s?)|([2-9]|[1-9][0-9]{1,2})(e)(s?)|([nNxX])(ième))' . $stop . '#iu',
		static function ( $m ) use ( $to_sup ) {
			// Groups 1–3: first; 4–6: second and later; 7–8: n-ième / x-ième. Trailing groups that did not
			// take part in the match are absent from $m, so the last group present tells the branch.
			if ( isset( $m[8] ) ) {
				return $m[7] . $to_sup( $m[8] );
			}
			if ( isset( $m[5] ) ) {
				return $m[4] . $to_sup( $m[5] . $m[6] );
			}
			return $m[1] . $to_sup( $m[2] . $m[3] );
		},
		$segment
	); // Null on failure, see @return.
}

/**
 * Whether a multilingual plugin is currently active (Polylang or WPML).
 *
 * @since 1.2.2
 *
 * @return bool
 */
function french_typo_multilingual_plugin_detected() {
	return function_exists( 'pll_current_language' ) || defined( 'ICL_LANGUAGE_CODE' );
}

/**
 * Return the list of locales the admin can pick from in the "Custom" restriction mode.
 *
 * Union of:
 * - WordPress installed locales (get_available_languages())
 * - Site locale + en_US
 * - Polylang configured locales (when Polylang is active)
 * - WPML configured locales (when WPML is active)
 * - Common French locales (so admins can opt-in before installing a language pack)
 *
 * @since 1.2.2
 *
 * @return array<int, string> Locales (e.g. 'fr_FR', 'en_US'), unique, indexed from 0.
 */
function french_typo_get_known_locales() {
	$list = array( 'fr_FR', 'fr_BE', 'fr_CA', 'fr_CH', 'fr_LU', 'en_US' );

	if ( function_exists( 'get_locale' ) ) {
		$list[] = get_locale();
	}
	if ( function_exists( 'get_available_languages' ) ) {
		$installed = get_available_languages();
		if ( is_array( $installed ) ) {
			$list = array_merge( $list, $installed );
		}
	}
	if ( function_exists( 'pll_languages_list' ) ) {
		$pll = pll_languages_list( array( 'fields' => 'locale' ) );
		if ( is_array( $pll ) ) {
			$list = array_merge( $list, $pll );
		}
	}
	if ( function_exists( 'apply_filters' ) ) {
		$wpml = apply_filters( 'wpml_active_languages', null );
		if ( is_array( $wpml ) ) {
			foreach ( $wpml as $lang ) {
				if ( is_array( $lang ) && ! empty( $lang['default_locale'] ) ) {
					$list[] = (string) $lang['default_locale'];
				}
			}
		}
	}

	$list = array_filter(
		array_map( 'strval', $list ),
		static function ( $loc ) {
			return '' !== $loc;
		}
	);

	return array_values( array_unique( $list ) );
}

/**
 * Resolve the locale for the current filter context.
 *
 * Priority chain:
 *   1. Polylang per-post (when a post id is available and Polylang is active)
 *   2. WPML per-post (when a post id is available and WPML is active)
 *   3. Polylang current language (no post context)
 *   4. WPML current language (via ICL_LANGUAGE_CODE + wpml_active_languages mapping)
 *   5. Site locale (get_locale())
 *
 * Nothing is memoized here: different posts in the same request can have different
 * locales (REST list endpoints, RSS feeds, etc.), and get_locale() is already cheap.
 *
 * @since 1.2.2
 *
 * @param int|null $post_id Optional post id when known by the caller.
 * @return string Locale string (e.g. 'fr_FR'). Falls back to get_locale().
 */
function french_typo_get_current_locale( $post_id = null ) {
	if ( null === $post_id && function_exists( 'get_the_ID' ) ) {
		$resolved = get_the_ID();
		if ( is_int( $resolved ) && $resolved > 0 ) {
			$post_id = $resolved;
		}
	}

	if ( $post_id ) {
		if ( function_exists( 'pll_get_post_language' ) ) {
			$loc = pll_get_post_language( $post_id, 'locale' );
			if ( is_string( $loc ) && '' !== $loc ) {
				return $loc;
			}
		}
		if ( function_exists( 'apply_filters' ) ) {
			$wpml_post = apply_filters( 'wpml_post_language_details', null, $post_id );
			if ( is_array( $wpml_post ) && ! empty( $wpml_post['locale'] ) ) {
				return (string) $wpml_post['locale'];
			}
		}
	}

	if ( function_exists( 'pll_current_language' ) ) {
		$loc = pll_current_language( 'locale' );
		if ( is_string( $loc ) && '' !== $loc ) {
			return $loc;
		}
	}

	if ( defined( 'ICL_LANGUAGE_CODE' ) && function_exists( 'apply_filters' ) ) {
		$wpml_active = apply_filters( 'wpml_active_languages', null );
		if ( is_array( $wpml_active ) && isset( $wpml_active[ ICL_LANGUAGE_CODE ]['default_locale'] ) ) {
			return (string) $wpml_active[ ICL_LANGUAGE_CODE ]['default_locale'];
		}
	}

	// get_locale() is already memoized by WordPress and follows switch_to_locale().
	return function_exists( 'get_locale' ) ? (string) get_locale() : '';
}

/**
 * Whether typography should run for the given locale, given the current restriction settings.
 *
 * @since 1.2.2
 *
 * @param string $locale  Locale string (e.g. 'fr_FR', 'en_US'). Empty string treated as "unknown".
 * @param array  $options Processed plugin options array (from french_typo_get_options()).
 * @return bool True when typography should run.
 */
function french_typo_locale_is_allowed( $locale, $options ) {
	$mode = isset( $options['language_restriction_mode'] ) ? $options['language_restriction_mode'] : 'off';

	if ( 'off' === $mode ) {
		return true;
	}

	if ( '' === (string) $locale ) {
		// Unknown locale: when restriction is on, do not apply (safer default for non-French sites).
		return false;
	}

	if ( 'auto_fr' === $mode ) {
		return 'fr' === $locale || 0 === strpos( $locale, 'fr_' );
	}

	if ( 'custom' === $mode ) {
		$locales = isset( $options['language_restriction_locales'] ) && is_array( $options['language_restriction_locales'] )
			? $options['language_restriction_locales']
			: array();
		return in_array( $locale, $locales, true );
	}

	return true;
}

/**
 * Apply the enabled rules to one text run: symbols, ordinal abbreviations, then non-breaking spaces.
 *
 * Shared by the HTML (per text segment) and plain text branches of french_typo_replace().
 *
 * @since 1.2.5
 *
 * @param string $text               Text run, entities and shortcodes already protected.
 * @param array  $options            Processed plugin options.
 * @param array  $symbol_map         Symbol replacements ((c), (r), (tm)) for the current mode.
 * @param string $nbs_marker         Marker standing for a non-breaking space.
 * @param string $nbs_marker_quoted  The marker, preg_quote()d for use in a pattern.
 * @return string|null Processed text, or null when a regex failed (typically invalid UTF-8).
 */
function french_typo_apply_rules( $text, $options, $symbol_map, $nbs_marker, $nbs_marker_quoted ) {
	if ( $options['special_characters'] ) {
		$text = strtr( $text, $symbol_map );
	}
	if ( ! empty( $options['ordinal_abbreviations'] ) ) {
		$text = french_typo_apply_ordinal_abbreviations( $text, ! empty( $options['ordinal_superscript'] ) );
		if ( null === $text ) {
			return null;
		}
	}
	if ( $options['narrow_space'] ) {
		// A space is any horizontal space (U+00A0 and U+202F included), an already inserted marker, or a
		// protected NBSP entity (`&nbsp;`, `&#160;`, `&#8239;`…, see french_typo_replace()). Only the run of
		// spaces glued to the punctuation is replaced, by one marker: NBSPs anywhere else in the text
		// (prices, thousands, spacers) are never touched.
		$space = '(?:\h|\x{E000}FT_NBS_\d+\x{E006}|' . $nbs_marker_quoted . ')';
		// Add non-breaking space before punctuation (a run of spaces already there is normalised to one).
		// Line breaks are never absorbed, and `:)` `;-)` `::` `:\` (smileys, C++, IPv6, paths) are left alone.
		$text = preg_replace( '#(?<![\r\n\h\x{E003}\x{E006}])' . $space . '*(?![:;](?:-?[()]|:|\\\\))(?<!:)([?!:;%»])(?!\w)(?!/{2})#u', $nbs_marker . '$1', $text );
		if ( null === $text ) {
			return null;
		}
		// Add non-breaking space after « (a run of spaces already there is normalised to one).
		$text = preg_replace( '#([«])' . $space . '*#u', '$1' . $nbs_marker, $text );
	}
	return $text;
}

/**
 * Apply French typography rules to text content.
 *
 * Processes text to add non-breaking spaces before/after punctuation and replaces
 * special character sequences. Optionally normalizes French ordinal abbreviations (1ère → 1re, etc.).
 * Skips HTML tag segments, shortcode segments (leading `[`),
 * and raw text inside script, style, pre, code, and textarea (stack-aware, including nesting).
 *
 * @since 1.0.0
 *
 * @param string   $text    The text content to process.
 * @param int|null $post_id Optional post id used for per-post language detection (Polylang / WPML).
 * @return string The processed text with French typography rules applied.
 */
function french_typo_replace( $text, $post_id = null ) {
	$store = &french_typo_cache_store();
	if ( ! isset( $store['hash_algo'] ) ) {
		$store['hash_algo'] = in_array( 'xxh128', hash_algos(), true ) ? 'xxh128' : '';
	}
	$hash_algo = $store['hash_algo'];

	// Early return for empty or very short text to avoid unnecessary processing.
	// Fewer than 3 characters: characters are at most 6 bytes in UTF-8 (even malformed), so from
	// 18 bytes on there are at least 3 of them and mb_strlen() can be skipped.
	$byte_length = is_string( $text ) ? strlen( $text ) : 0;
	if ( $byte_length < 3 || ( $byte_length < 18 && mb_strlen( $text ) < 3 ) ) {
		return $text;
	}

	$cache_max_size  = 50; // Limit cache to 50 entries to prevent memory issues.
	$cache_threshold = 100; // Only cache texts of at least this many bytes.
	$cache_max_bytes = 65536; // Never cache larger texts (the cache would keep two copies of each in memory).

	$text_length = $byte_length;
	$use_cache   = ( $text_length >= $cache_threshold && $text_length <= $cache_max_bytes );
	$cache_key   = null;

	// Get processed plugin options (already cached and ready to use).
	$options = french_typo_get_options();

	// Language restriction guard: short-circuit when the current locale is not allowed.
	// Covers both wrapper-routed filters and direct callers (SEO meta hooks, custom code).
	$lang_mode = isset( $options['language_restriction_mode'] ) ? $options['language_restriction_mode'] : 'off';
	if ( 'off' !== $lang_mode ) {
		$current_locale = french_typo_get_current_locale( $post_id );
		if ( ! french_typo_locale_is_allowed( $current_locale, $options ) ) {
			return $text;
		}
	}

	// Any failing regex (null, typically invalid UTF-8) aborts with the untouched input: never empty or half-process the text.
	$original = $text;

	$has_typo = $options['narrow_space'] || $options['special_characters'] || ! empty( $options['ordinal_abbreviations'] );
	if ( ! $has_typo ) {
		return $text;
	}

	$narrow_key    = $options['narrow_space'] ? (string) crc32( (string) $options['narrow_space'] ) : '0';
	$special_key   = $options['special_characters'] ? '1' : '0';
	$ordinal_key   = ! empty( $options['ordinal_abbreviations'] ) ? ( ! empty( $options['ordinal_superscript'] ) ? '2' : '1' ) : '0';
	$lang_key      = 'off' === $lang_mode ? 'a' : 'b';
	$excluded_tags = french_typo_get_excluded_tags();
	$excluded_key  = empty( $excluded_tags ) ? '0' : (string) crc32( implode( ',', $excluded_tags ) );

	if ( $use_cache ) {
		// 128-bit xxHash when available (PHP 8.1+), MD5 otherwise: far fewer collisions than crc32.
		$cache_key = ( $hash_algo ? hash( $hash_algo, $text ) : md5( $text ) ) . '_' . $text_length . '_' . $narrow_key . '_' . $special_key . '_' . $ordinal_key . '_' . $lang_key . '_' . $excluded_key;

		if ( isset( $store['replace'][ $cache_key ] ) ) {
			return $store['replace'][ $cache_key ];
		}
	}

	// Règles issues du guide du traducteur WP FR (source de référence commune avec SPTE,
	// l'extension de vérif typo pour translate.wordpress.org) :
	// https://fr.wordpress.org/team/handbook/guide-du-traducteur/les-regles-typographiques-utilisees-pour-la-traduction-de-wp-en-francais/
	// Literal characters, not entities: titles feed plain-text consumers (JSON-LD, rawurlencode(), mailto:).
	$symbol_map = array(
		'(TM)' => "\u{2122}",
		'(c)'  => "\u{00A9}",
		'(r)'  => "\u{00AE}",
		'(tm)' => "\u{2122}",
	);
	$nbs        = $options['narrow_space'] ? $options['narrow_space'] : '';
	// Private-use delimiters: the marker must not start with a word character, or `?`/`!`/`%` glued to
	// an already-present NBSP would fail the `(?!\w)` guard below.
	$nbs_marker = "\u{E002}FT_NBSP\u{E003}";
	// Matches every NBSP entity we may encounter: named, decimal and hex numeric, with optional zero padding.
	// (Literal U+00A0 / U+202F are plain horizontal spaces for french_typo_apply_rules().)
	$nbs_entity = '/^(?:&nbsp;|&#0*160;|&#0*8239;|&#[xX]0*[aA]0;|&#[xX]0*202[fF];)$/';

	$nbs_marker_quoted = preg_quote( $nbs_marker, '#' );

	$has_markup = ( false !== strpos( $text, '<' ) || false !== strpos( $text, '[' ) );

	// Protect HTML entities before narrow-space regexes. The trailing `;` of an
	// entity (e.g. `&#038;`, `&amp;`, `&#160;`) is NOT French punctuation and
	// must not trigger the nbsp-before-`;` rule. This protection runs whenever
	// the text contains `&`, regardless of whether tags / shortcodes are also
	// present — plain titles like "Foo &amp; Bar" (post `convert_chars`) take
	// the plain-text path and were previously unprotected.
	$entities     = array();
	$placeholders = array();
	if ( $options['narrow_space'] && false !== strpos( $text, '&' ) ) {
		preg_match_all( '/&#?[a-zA-Z0-9]{1,31};/', $text, $matches );
		if ( ! empty( $matches[0] ) ) {
			$entities = array_unique( $matches[0] );
			foreach ( $entities as $index => $entity ) {
				// Delimited by private-use characters, not word characters: a leading `_` would defeat
				// the `(?!\w)` guard of the punctuation regexes for `?`, `!` or `%` glued to an entity.
				// NBSP entities get their own placeholder shape so that the punctuation regexes can
				// recognise them as spaces and normalise only the ones glued to the punctuation.
				if ( preg_match( $nbs_entity, $entity ) ) {
					$placeholders[] = "\u{E000}FT_NBS_" . $index . "\u{E006}";
				} else {
					$placeholders[] = "\u{E000}FT_ENT_" . $index . "\u{E001}";
				}
			}
			$text = str_replace( $entities, $placeholders, $text );
		}
	}

	if ( $has_markup ) {
		$segments = wp_html_split( $text );
		$ignored  = array(); // Segment indexes of raw tags that are never closed (second pass only).

		$again = true;
		while ( $again ) {
			$again     = false;
			$processed = '';
			$stack     = array();
			$stack_idx = array();

			foreach ( $segments as $seg_idx => $segment ) {
				if ( ! empty( $segment ) && '<' === $segment[0] && ! isset( $ignored[ $seg_idx ] ) ) {
					french_typo_markup_stack_update( $stack, $segment, $seg_idx, $stack_idx, $excluded_tags );
				}
				if ( ! empty( $segment ) && '<' !== $segment[0] ) {
					if ( empty( $stack ) ) {
						// Protect shortcode tags (e.g. [gallery caption="Merci !"]) before typography
						// runs: wp_html_split() only knows HTML tags, not shortcodes, so a segment can
						// contain one, or even start with one (Divi, WPBakery): its attributes must not
						// be rewritten before do_shortcode() parses them. The placeholders hold no word
						// character, so they never defeat the `(?!\w)` guards of the punctuation regexes.
						$shortcodes = array();
						if ( false !== strpos( $segment, '[' ) ) {
							// One level of nested brackets is allowed: [chart data='[1,2]'].
							$segment = preg_replace_callback(
								'/\[(?:[^\[\]]++|\[[^\[\]]*+\])*+\]/',
								static function ( $sc_match ) use ( &$shortcodes ) {
									$shortcodes[] = $sc_match[0];
									return "\u{E004}FT_SC_" . ( count( $shortcodes ) - 1 ) . "\u{E005}";
								},
								$segment
							);
							if ( null === $segment ) {
								return $original;
							}
						}

						$segment = french_typo_apply_rules( $segment, $options, $symbol_map, $nbs_marker, $nbs_marker_quoted );
						if ( null === $segment ) {
							return $original;
						}

						if ( ! empty( $shortcodes ) ) {
							$sc_restore = array();
							foreach ( $shortcodes as $sc_index => $shortcode ) {
								$sc_restore[ "\u{E004}FT_SC_" . $sc_index . "\u{E005}" ] = $shortcode;
							}
							$segment = strtr( $segment, $sc_restore );
						}
					}
				}
				$processed .= $segment;
			}

			// A raw tag left open at the end of the text is stray markup: ignore it and process again,
			// so that it does not silently disable typography for everything after it.
			if ( empty( $ignored ) && ! empty( $stack ) ) {
				foreach ( $stack_idx as $open_idx ) {
					$ignored[ $open_idx ] = true;
				}
				$again = true;
			}
		}
		$text = $processed;
	} else {
		$text = french_typo_apply_rules( $text, $options, $symbol_map, $nbs_marker, $nbs_marker_quoted );
		if ( null === $text ) {
			return $original;
		}
	}

	if ( ! empty( $entities ) ) {
		$text = str_replace( $placeholders, $entities, $text );
	}

	if ( $options['narrow_space'] ) {
		// Restore the marker as the configured NBSP form, collapsing accidental runs (e.g. double
		// insertion from layered filters) to a single canonical NBSP.
		$text = preg_replace( '#(?:' . $nbs_marker_quoted . ')+#u', $nbs, $text );
		if ( null === $text ) {
			return $original;
		}
	}

	// Remove the markers put around excluded blocks by french_typo_render_block().
	$text = french_typo_strip_skip_markers( $text );

	if ( $use_cache ) {
		if ( ! isset( $store['replace'] ) ) {
			$store['replace'] = array();
		}
		if ( count( $store['replace'] ) >= $cache_max_size ) {
			$store['replace'] = array_slice( $store['replace'], 10, null, true );
		}

		$store['replace'][ $cache_key ] = $text;
	}

	return $text;
}
