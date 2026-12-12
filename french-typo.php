<?php
/**
 * Plugin Name: French Typo
 * Plugin URI: https://github.com/jaz-on/french-typo
 * Description: Automatically applies French typography rules to your content: non-breaking spaces before punctuation marks (; : ! ? % « »), optional French ordinal abbreviations (e.g. 1ère → 1re, 3ème → 3e), and special character replacements ((c) → ©, (r) → ®, (tm)/(TM) → ™).
 * Version: 1.2.5
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Tested up to: 7.2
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

define( 'FRENCH_TYPO_VERSION', '1.2.5' );

/**
 * Load plugin text domain for translations.
 *
 * @since 1.2.0
 */
function french_typo_load_textdomain() {
	load_plugin_textdomain(
		'french-typo',
		false,
		dirname( plugin_basename( __FILE__ ) ) . '/languages'
	);
}
add_action( 'init', 'french_typo_load_textdomain', 0 );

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

	// Apply to REST API responses.
	add_filter( 'rest_prepare_post', 'french_typo_rest_api_post' );
	add_filter( 'rest_prepare_page', 'french_typo_rest_api_post' );
	add_filter( 'rest_prepare_attachment', 'french_typo_rest_api_post' );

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

	// Only load admin functionality when in WordPress admin area.
	if ( is_admin() ) {
		add_action( 'admin_menu', 'french_typo_admin_menu' );
		add_action( 'admin_init', 'french_typo_admin_init' );
		add_action( 'admin_init', 'french_typo_handle_mlp_notice_dismiss' );
		add_action( 'admin_notices', 'french_typo_mlp_notice' );
		add_action( 'admin_enqueue_scripts', 'french_typo_admin_enqueue_scripts' );
		add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'french_typo_action_links' );
		add_filter( 'plugin_row_meta', 'french_typo_plugin_row_meta', 10, 2 );
	}
}
add_action( 'init', 'french_typo_hooks' );

/**
 * Get plugin options with static cache and processed values.
 *
 * Retrieves plugin options from database, processes them, and caches them in memory
 * to avoid repeated processing. WordPress already caches options via get_option().
 *
 * @since 1.0.0
 *
 * @return array Processed plugin options array with ready-to-use values.
 */
function french_typo_get_options() {
	static $cached_processed_options = null;

	// Test seam: force a fresh read when the test suite needs to mutate options between assertions.
	if ( defined( 'FRENCH_TYPO_TEST_NO_OPTIONS_CACHE' ) && FRENCH_TYPO_TEST_NO_OPTIONS_CACHE ) {
		$cached_processed_options = null;
	}

	// If cache is empty, load and process options.
	if ( null === $cached_processed_options ) {
		$raw_options = get_option( 'french_typo_options', array() );

		// Default values for all options.
		$defaults = array(
			'narrow_space'                 => false,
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
			// Language restriction (1.2.2).
			'language_restriction_mode'    => 'off',  // One of: off, auto_fr, custom.
			'language_restriction_locales' => array(),
			'mlp_notice_dismissed'         => false,
		);

		// Merge raw options with defaults using wp_parse_args().
		$cached_processed_options = wp_parse_args( $raw_options, $defaults );
		if ( $cached_processed_options['narrow_space'] ) {
			$cached_processed_options['narrow_space'] = 1 === $cached_processed_options['narrow_space'] ? '&#160;' : '&#8239;';
		} else {
			$cached_processed_options['narrow_space'] = false;
		}
	}
	return $cached_processed_options;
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

	// Extra skipped tags (`french_typo_skip_tags` filter) behave like raw-text tags.
	$extra_flip = array();
	$fast_regex = '/script|style|pre|code|textarea/i';
	if ( ! empty( $extra_tags ) ) {
		$extra_flip = array_flip( $extra_tags );
		$fast_regex = '/script|style|pre|code|textarea|' . implode( '|', array_map( 'preg_quote', $extra_tags ) ) . '/i';
	}

	// Fast reject: a segment that never mentions one of the raw-text names (in any case, with
	// or without a namespace prefix) cannot open or close one, so skip the regexes below.
	if ( ! preg_match( $fast_regex, $segment ) ) {
		return;
	}

	// HTML comments (and wp:* block delimiters) never open or close a raw zone.
	if ( 0 === strncmp( $segment, '<!--', 4 ) ) {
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
 * Tags whose content is left untouched in addition to the raw-text ones (script, style, pre, code, textarea).
 *
 * Same idea as core's `no_texturize_tags` filter. Some blocks (the table of contents of Kadence Blocks)
 * compare the raw heading text with the rendered one to anchor headings, and non-breaking spaces break
 * that comparison: the `french_typo_skip_tags` filter lets a site leave such tags (e.g. h1 to h6) alone.
 * Nothing is skipped by default.
 *
 * @since 1.3.0
 *
 * @return string[] Lowercase tag names.
 */
function french_typo_get_skip_tags() {
	$tags = array();
	if ( function_exists( 'apply_filters' ) ) {
		/**
		 * Filters the tags whose content French Typo leaves untouched.
		 *
		 * @since 1.3.0
		 *
		 * @param string[] $tags Lowercase tag names, e.g. array( 'h2', 'figcaption' ). Empty by default.
		 */
		$tags = apply_filters( 'french_typo_skip_tags', $tags );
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
 * Apply French typography rules to REST API responses.
 *
 * Processes post/page/attachment data in REST API responses.
 *
 * @since 1.0.0
 *
 * @param WP_REST_Response $response  The response object.
 * @return WP_REST_Response Modified response object.
 */
function french_typo_rest_api_post( $response ) {
	$options = french_typo_get_options();

	if ( $options['apply_to_rest_api'] ) {
		$data = $response->get_data();

		// Process title if enabled.
		if ( isset( $data['title']['rendered'] ) && $options['apply_to_titles'] ) {
			$data['title']['rendered'] = french_typo_replace( $data['title']['rendered'] );
		}

		// Process content if enabled.
		if ( isset( $data['content']['rendered'] ) && $options['apply_to_content'] ) {
			$data['content']['rendered'] = french_typo_replace( $data['content']['rendered'] );
		}

		// Process excerpt if enabled.
		if ( isset( $data['excerpt']['rendered'] ) && $options['apply_to_excerpts'] ) {
			$data['excerpt']['rendered'] = french_typo_replace( $data['excerpt']['rendered'] );
		}

		$response->set_data( $data );
	}

	return $response;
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
 *
 * @since 1.2.0
 *
 * @param string $segment Text segment (no HTML tags).
 * @return string|null Segment with ordinal abbreviations normalized, or null when a regex fails
 *                      (invalid UTF-8): the caller must then keep the original text.
 */
function french_typo_apply_ordinal_abbreviations( $segment ) {
	// Fewer than 3 characters: return as is. Characters are at most 6 bytes in UTF-8 (even malformed),
	// so from 18 bytes on there are at least 3 of them and mb_strlen() can be skipped.
	$byte_length = strlen( $segment );
	if ( $byte_length < 3 || ( $byte_length < 18 && mb_strlen( $segment ) < 3 ) ) {
		return $segment;
	}

	// Safe entry gate: the three patterns below all need an è / È (UTF-8 bytes C3 A8 / C3 88). Without one,
	// nothing can match, so skip them. Invalid UTF-8 must still give null, as the patterns' `u` flag would.
	if ( false === strpos( $segment, "\xC3\xA8" ) && false === strpos( $segment, "\xC3\x88" ) ) {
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

	return $segment; // Null on failure, see @return.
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
 * The fallback site-locale result is memoized statically per-request; per-post
 * results are not memoized because different posts in the same request can have
 * different locales (REST list endpoints, RSS feeds, etc.).
 *
 * @since 1.2.2
 *
 * @param int|null $post_id Optional post id when known by the caller.
 * @return string Locale string (e.g. 'fr_FR'). Falls back to get_locale().
 */
function french_typo_get_current_locale( $post_id = null ) {
	static $site_locale_cache = null;

	// Test seam: force fresh site-locale read between assertions.
	if ( defined( 'FRENCH_TYPO_TEST_NO_LOCALE_CACHE' ) && FRENCH_TYPO_TEST_NO_LOCALE_CACHE ) {
		$site_locale_cache = null;
	}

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

	if ( null === $site_locale_cache ) {
		$site_locale_cache = function_exists( 'get_locale' ) ? (string) get_locale() : '';
	}
	return $site_locale_cache;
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
		$text = french_typo_apply_ordinal_abbreviations( $text );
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
	static $cache     = array();
	static $hash_algo = null;

	if ( null === $hash_algo ) {
		$hash_algo = in_array( 'xxh128', hash_algos(), true ) ? 'xxh128' : '';
	}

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

	$narrow_key  = $options['narrow_space'] ? (string) crc32( (string) $options['narrow_space'] ) : '0';
	$special_key = $options['special_characters'] ? '1' : '0';
	$ordinal_key = ! empty( $options['ordinal_abbreviations'] ) ? '1' : '0';
	$lang_key    = 'off' === $lang_mode ? 'a' : 'b';
	$skip_tags   = french_typo_get_skip_tags();
	$skip_key    = empty( $skip_tags ) ? '0' : (string) crc32( implode( ',', $skip_tags ) );

	if ( $use_cache ) {
		// 128-bit xxHash when available (PHP 8.1+), MD5 otherwise: far fewer collisions than crc32.
		$cache_key = ( $hash_algo ? hash( $hash_algo, $text ) : md5( $text ) ) . '_' . $text_length . '_' . $narrow_key . '_' . $special_key . '_' . $ordinal_key . '_' . $lang_key . '_' . $skip_key;

		if ( isset( $cache[ $cache_key ] ) ) {
			return $cache[ $cache_key ];
		}
	}

	static $static_replacements = array(
		'(TM)' => '&#8482;',
		'(c)'  => '&#169;',
		'(r)'  => '&#174;',
		'(tm)' => '&#8482;',
	);

	// With narrow_space, the `;` of these entities would be taken for punctuation by the regexes
	// below: swap them for inert tokens and restore the entities once the punctuation is done.
	static $symbol_tokens = array(
		'(TM)' => '___FT_SYM_8482___',
		'(c)'  => '___FT_SYM_169___',
		'(r)'  => '___FT_SYM_174___',
		'(tm)' => '___FT_SYM_8482___',
	);
	// Règles issues du guide du traducteur WP FR (source de référence commune avec SPTE,
	// l'extension de vérif typo pour translate.wordpress.org) :
	// https://fr.wordpress.org/team/handbook/guide-du-traducteur/les-regles-typographiques-utilisees-pour-la-traduction-de-wp-en-francais/
	$symbol_map = $options['narrow_space'] ? $symbol_tokens : $static_replacements;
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
					french_typo_markup_stack_update( $stack, $segment, $seg_idx, $stack_idx, $skip_tags );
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

	if ( $options['narrow_space'] && $options['special_characters'] ) {
		$text = str_replace(
			array( '___FT_SYM_169___', '___FT_SYM_174___', '___FT_SYM_8482___' ),
			array( '&#169;', '&#174;', '&#8482;' ),
			$text
		);
	}

	if ( $options['narrow_space'] ) {
		// Restore the marker as the configured NBSP form, collapsing accidental runs (e.g. double
		// insertion from layered filters) to a single canonical NBSP.
		$text = preg_replace( '#(?:' . $nbs_marker_quoted . ')+#u', $nbs, $text );
		if ( null === $text ) {
			return $original;
		}
	}

	if ( $use_cache ) {
		if ( count( $cache ) >= $cache_max_size ) {
			$cache = array_slice( $cache, 10, null, true );
		}

		$cache[ $cache_key ] = $text;
	}

	return $text;
}

/**
 * Display an admin notice on the French Typo settings page when a multilingual
 * plugin (Polylang or WPML) is detected and the language-restriction mode is
 * still "off". Lets the admin discover the new feature without forcing any
 * change of behavior.
 *
 * @since 1.2.2
 */
function french_typo_mlp_notice() {
	if ( ! is_admin() || ! function_exists( 'current_user_can' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'settings_page_french-typo' !== $screen->id ) {
		return;
	}
	if ( ! french_typo_multilingual_plugin_detected() ) {
		return;
	}
	$options = french_typo_get_options();
	if ( 'off' !== ( $options['language_restriction_mode'] ?? 'off' ) ) {
		return;
	}
	if ( french_typo_mlp_notice_dismissed( $options ) ) {
		return;
	}

	$dismiss_url = wp_nonce_url(
		add_query_arg( 'french_typo_dismiss_mlp_notice', '1' ),
		'french_typo_dismiss_mlp_notice'
	);
	?>
	<div class="notice notice-info is-dismissible">
		<p>
			<?php
			esc_html_e(
				'French Typo detected a multilingual plugin (Polylang or WPML). You can restrict the typography rules to specific languages in the "Language restriction" section below.',
				'french-typo'
			);
			?>
		</p>
		<p>
			<a href="<?php echo esc_url( $dismiss_url ); ?>" class="button button-secondary">
				<?php esc_html_e( 'Dismiss this notice', 'french-typo' ); ?>
			</a>
		</p>
	</div>
	<?php
}

/**
 * Whether the multilingual-plugin notice was dismissed.
 *
 * The flag lives in its own option so dismissing never rewrites the settings array
 * (which, on a site that never saved its settings, would write every rule as off).
 * Before 1.2.5 the flag was stored inside french_typo_options, so that location still counts.
 *
 * @since 1.2.5
 *
 * @param array $options Processed plugin options from french_typo_get_options().
 * @return bool
 */
function french_typo_mlp_notice_dismissed( $options ) {
	return (bool) get_option( 'french_typo_mlp_notice_dismissed', false ) || ! empty( $options['mlp_notice_dismissed'] );
}

/**
 * Handle the "dismiss" action for the multilingual-plugin admin notice.
 *
 * @since 1.2.2
 */
function french_typo_handle_mlp_notice_dismiss() {
	if ( ! is_admin() ) {
		return;
	}
	if ( empty( $_GET['french_typo_dismiss_mlp_notice'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}
	if ( ! function_exists( 'current_user_can' ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	check_admin_referer( 'french_typo_dismiss_mlp_notice' );

	update_option( 'french_typo_mlp_notice_dismissed', true, false );
}

/**
 * Add settings page to WordPress admin menu.
 *
 * @since 1.0.0
 */
function french_typo_admin_menu() {
	add_options_page(
		__( 'French Typo Settings', 'french-typo' ),
		__( 'French Typo', 'french-typo' ),
		'manage_options',
		'french-typo',
		'french_typo_admin_options'
	);
}

/**
 * Enqueue admin styles for settings page.
 *
 * @since 1.0.0
 *
 * @param string $hook_suffix Current admin page hook suffix.
 */
function french_typo_admin_enqueue_scripts( $hook_suffix ) {
	// Only load CSS on the plugin's settings page.
	if ( 'settings_page_french-typo' !== $hook_suffix ) {
		return;
	}

	$css_file = plugin_dir_path( __FILE__ ) . 'admin.css';
	$version  = file_exists( $css_file ) ? filemtime( $css_file ) : '1.0.0';

	wp_enqueue_style(
		'french-typo-admin',
		plugin_dir_url( __FILE__ ) . 'admin.css',
		array(),
		$version
	);
}

/**
 * Add settings link to plugin action links.
 *
 * @since 1.0.0
 *
 * @param array $links Existing plugin action links.
 * @return array Modified plugin action links.
 */
function french_typo_action_links( $links ) {
	$settings_link = sprintf(
		'<a href="%s">%s</a>',
		esc_url( admin_url( 'options-general.php?page=french-typo' ) ),
		esc_html__( 'Settings', 'french-typo' )
	);
	array_unshift( $links, $settings_link );
	return $links;
}

/**
 * Add GitHub, Support, Donate, documentation, and review links to the plugin meta row.
 *
 * @since 1.2.0
 *
 * @param array  $plugin_meta An array of plugin row meta links.
 * @param string $plugin_file Path to the plugin file relative to the plugins directory.
 * @return array Plugin row meta links, possibly with French Typo entries appended.
 */
function french_typo_plugin_row_meta( $plugin_meta, $plugin_file ) {
	if ( plugin_basename( __FILE__ ) !== $plugin_file ) {
		return $plugin_meta;
	}

	$review_url = 'https://wordpress.org/support/plugin/french-typo/reviews/?filter=5';
	$star_span  = '<span class="dashicons dashicons-star-filled" style="font-size:16px;width:16px;height:16px" aria-hidden="true"></span>';
	$stars_html = wp_kses(
		str_repeat( $star_span, 5 ),
		array(
			'span' => array(
				'class'       => true,
				'style'       => true,
				'aria-hidden' => true,
			),
		)
	);

	$new_links = array(
		sprintf(
			'<a href="%1$s" target="_blank" rel="noopener noreferrer">%2$s</a>',
			esc_url( 'https://github.com/jaz-on/french-typo' ),
			esc_html__( 'GitHub', 'french-typo' )
		),
		sprintf(
			'<a href="%1$s" target="_blank" rel="noopener noreferrer">%2$s</a>',
			esc_url( 'https://wordpress.org/support/plugin/french-typo/' ),
			esc_html__( 'Support', 'french-typo' )
		),
		sprintf(
			'<a href="%1$s" target="_blank" rel="noopener noreferrer">%2$s</a>',
			esc_url( 'https://buymeacoffee.com/jasonrouet' ),
			esc_html__( 'Donate', 'french-typo' )
		),
		sprintf(
			'<a href="%1$s" target="_blank" rel="noopener noreferrer">%2$s</a>',
			esc_url( 'https://github.com/jaz-on/french-typo/tree/main/docs' ),
			esc_html__( 'Documentation', 'french-typo' )
		),
		sprintf(
			'<a href="%1$s" target="_blank" rel="noopener noreferrer" style="color:#ffb900" aria-label="%2$s">%3$s</a>',
			esc_url( $review_url ),
			esc_attr__( 'Rate French Typo 5 stars on WordPress.org', 'french-typo' ),
			$stars_html
		),
	);

	return array_merge( $plugin_meta, $new_links );
}

/**
 * Register the plugin setting (the settings page is rendered by hand in french_typo_admin_options()).
 *
 * @since 1.0.0
 */
function french_typo_admin_init() {
	register_setting(
		'french_typo_settings',
		'french_typo_options',
		array(
			'type'              => 'object',
			'sanitize_callback' => 'french_typo_options_validate',
			'default'           => array(),
		)
	);
}

/**
 * HTML fragment listing raw markup regions where typography does not run (settings UI). Not translated.
 *
 * @since 1.2.1
 *
 * @return string Markup fragment using encoded angle brackets.
 */
function french_typo_settings_raw_markup_exclusions_html() {
	return '&lt;script&gt;, &lt;style&gt;, nested &lt;pre&gt;/&lt;code&gt;, and &lt;textarea&gt;';
}

/**
 * Gutenberg Verse vs Code block markup tokens for settings UI. Not translated.
 *
 * @since 1.2.1
 *
 * @return string Comma-separated terms wrapped in code tags.
 */
function french_typo_settings_gutenberg_verse_code_terms_html() {
	return implode(
		', ',
		array(
			'<code>pre</code>',
			'<code>wp-block-verse</code>',
			'<code>wp-block-code</code>',
		)
	);
}

/**
 * Character replacement examples for settings UI. Not translated.
 *
 * @since 1.2.1
 *
 * @return string HTML summary of (c)/(r)/(tm) mappings.
 */
function french_typo_settings_character_replacements_html() {
	return implode(
		'; ',
		array(
			'<code>(c)</code> &rarr; <code>&#169;</code>',
			'<code>(r)</code> &rarr; <code>&#174;</code>',
			'<code>(tm)</code> / <code>(TM)</code> &rarr; <code>&#8482;</code>',
		)
	);
}

/**
 * Ordinal abbreviation examples for settings UI. Not translated.
 *
 * @since 1.2.1
 *
 * @return string HTML summary of normalized forms.
 */
function french_typo_settings_ordinal_examples_html() {
	return implode(
		'; ',
		array(
			'<code>1ère</code> &rarr; <code>1re</code>',
			'<code>3ème</code> &rarr; <code>3e</code>',
			'<code>n-ième</code> &rarr; <code>nième</code>',
		)
	);
}

/**
 * Display description text for the non-breaking spaces section.
 *
 * @since 1.0.0
 */
function french_typo_narrow_space_text() {
	?>
	<p>
		<?php
		echo wp_kses_post(
			sprintf(
			/* translators: %1$s and %2$s are URL attributes (escaped). %3$s is a list of punctuation characters. */
				__( 'This plugin automatically handles <a href="%1$s" target="_blank" rel="noopener noreferrer">non-breaking spaces</a> or <a href="%2$s" target="_blank" rel="noopener noreferrer">thin non-breaking spaces</a> for the characters %3$s.', 'french-typo' ),
				esc_url( 'https://en.wikipedia.org/wiki/Non-breaking_space' ),
				esc_url( 'https://en.wikipedia.org/wiki/Non-breaking_space#Narrow_non-breaking_space' ),
				wp_sprintf_l( '%l', array( '<code>;</code>', '<code>:</code>', '<code>!</code>', '<code>?</code>', '<code>%</code>', '<code>«</code>', '<code>»</code>' ) )
			)
		);
		?>
	</p>
	<p>
		<?php
		echo wp_kses_post(
			sprintf(
				/* translators: %s: list of raw markup regions where narrow spaces are not inserted (encoded tag names, not translated). */
				__( 'Narrow spaces are <strong>not</strong> inserted inside raw markup: %s', 'french-typo' ),
				french_typo_settings_raw_markup_exclusions_html()
			)
		);
		?>
	</p>
	<p>
		<?php
		esc_html_e(
			'In the block editor, Verse blocks still receive typography unless the same paragraph is also treated as a Code block.',
			'french-typo'
		);
		?>
	</p>
	<p>
		<?php echo wp_kses_post( french_typo_settings_gutenberg_verse_code_terms_html() ); ?>
	</p>
	<?php
}

/**
 * Render the non-breaking spaces settings field.
 *
 * @since 1.0.0
 */
function french_typo_narrow_space() {
	$options = french_typo_get_options();
	?>
	<div class="french-typo-checkbox-group">
		<label>
			<input type="radio" name="french_typo_options[narrow_space]" value="0" <?php checked( $options['narrow_space'], false ); ?> />
			<?php esc_html_e( 'Disable', 'french-typo' ); ?>
		</label>
		<label>
			<input type="radio" name="french_typo_options[narrow_space]" value="1" <?php checked( $options['narrow_space'], '&#160;' ); ?> />
			<?php
			printf(
				/* translators: %s are both HTML entity codes */
				esc_html__( 'Enable and use regular non-breaking spaces (HTML entity %1$s or %2$s)', 'french-typo' ),
				'<code>&amp;nbsp;</code>',
				'<code>&amp;#160;</code>'
			);
			?>
		</label>
		<label>
			<input type="radio" name="french_typo_options[narrow_space]" value="2" <?php checked( $options['narrow_space'], '&#8239;' ); ?> />
			<?php
			printf(
				/* translators: %s is an HTML entity code */
				esc_html__( 'Enable and use thin non-breaking spaces (HTML entity %s)', 'french-typo' ),
				'<code>&amp;#8239;</code>'
			);
			?>
		</label>
	</div>
	<p class="description">
		<?php esc_html_e( 'Non-breaking spaces stay off until you pick regular or thin above and save your settings at least once (or they remain off if you keep disabling this feature).', 'french-typo' ); ?>
	</p>
	<p class="description">
		<?php esc_html_e( 'Note: The thin non-breaking space may not display correctly. This depends on the font, browser version, and operating system used.', 'french-typo' ); ?>
	</p>
	<?php
}

/**
 * Display description text for the special characters section.
 *
 * @since 1.0.0
 */
function french_typo_special_characters_text() {
	?>
	<p>
		<?php
		echo wp_kses_post(
			sprintf(
				/* translators: %s: HTML list of character-to-symbol mappings built in PHP (not translated). */
				__( 'The following character sequences are replaced: %s', 'french-typo' ),
				french_typo_settings_character_replacements_html()
			)
		);
		?>
	</p>
	<p>
		<?php
		echo wp_kses_post(
			sprintf(
				/* translators: %s: list of raw markup regions (encoded tag names, not translated). */
				__( 'These replacements use the same raw-markup rules as narrow spaces: they do not run inside %s.', 'french-typo' ),
				french_typo_settings_raw_markup_exclusions_html()
			)
		);
		?>
	</p>
	<?php
}

/**
 * Render the special characters settings field.
 *
 * @since 1.0.0
 */
function french_typo_special_characters() {
	$options = french_typo_get_options();
	?>
	<div class="french-typo-checkbox-group">
		<label>
			<input type="checkbox" name="french_typo_options[special_characters]" value="1" <?php checked( $options['special_characters'], 1 ); ?> />
			<?php esc_html_e( 'Replace special characters', 'french-typo' ); ?>
		</label>
	</div>
	<?php
}

/**
 * Display description text for the ordinal abbreviations section.
 *
 * @since 1.2.0
 */
function french_typo_ordinal_abbreviations_text() {
	?>
	<p>
		<?php
		esc_html_e(
			'Normalizes common French ordinal abbreviations in running text. Typical normalizations:',
			'french-typo'
		);
		?>
	</p>
	<p>
		<?php echo wp_kses_post( french_typo_settings_ordinal_examples_html() ); ?>
	</p>
	<p>
		<?php
		esc_html_e(
			'English forms such as 1st and 2nd are left as-is; non-standard 1ème is unchanged.',
			'french-typo'
		);
		?>
	</p>
	<p>
		<?php
		echo wp_kses_post(
			sprintf(
				/* translators: %s: list of raw markup regions (encoded tag names, not translated). */
				__( 'These rules use the same raw-markup boundaries as narrow spaces and special characters: they do not run inside %s.', 'french-typo' ),
				french_typo_settings_raw_markup_exclusions_html()
			)
		);
		?>
	</p>
	<p class="description">
		<?php esc_html_e( 'Enabled by default when the option has never been saved. After upgrading, turn this off here if you prefer to keep forms like 3ème in displayed text.', 'french-typo' ); ?>
	</p>
	<?php
}

/**
 * Render the ordinal abbreviations settings field.
 *
 * @since 1.2.0
 */
function french_typo_ordinal_abbreviations() {
	$options = french_typo_get_options();
	?>
	<div class="french-typo-checkbox-group">
		<label>
			<input type="checkbox" name="french_typo_options[ordinal_abbreviations]" value="1" <?php checked( ! empty( $options['ordinal_abbreviations'] ) ); ?> />
			<?php esc_html_e( 'Normalize French ordinal abbreviations', 'french-typo' ); ?>
		</label>
	</div>
	<?php
}

/**
 * Validate and sanitize plugin options before saving.
 *
 * @since 1.0.0
 *
 * @param mixed $input The input data from the form (anything but an array is treated as empty).
 * @return array Sanitized options array.
 */
function french_typo_options_validate( $input ) {
	// The settings form has no field for the notice flag: keep the value stored before 1.2.5, do not reset it.
	$existing = get_option( 'french_typo_options', array() );

	// Default values for all options.
	$defaults = array(
		'narrow_space'           => false,
		'special_characters'     => false,
		'ordinal_abbreviations'  => false,
		'apply_to_titles'        => false,
		'apply_to_content'       => false,
		'apply_to_excerpts'      => false,
		'apply_to_widgets'       => false,
		'apply_to_menus'         => false,
		'apply_to_custom_fields' => false,
		'apply_to_taxonomies'    => false,
		'apply_to_archives'      => false,
		'apply_to_comments'      => false,
		'apply_to_rss'           => false,
		'apply_to_rest_api'      => false,
		'apply_to_user_profiles' => false,
		'apply_to_breadcrumbs'   => false,
		'mlp_notice_dismissed'   => is_array( $existing ) && ! empty( $existing['mlp_notice_dismissed'] ),
	);

	// Anything that is not an array (string, null, ...) is treated as empty input, so it yields the defaults.
	if ( ! is_array( $input ) ) {
		$input = array();
	}

	// Keep only known keys: the defaults plus the two language restriction fields.
	$input = array_intersect_key(
		$input,
		$defaults + array(
			'language_restriction_mode'    => true,
			'language_restriction_locales' => true,
		)
	);

	// Merge input with defaults using wp_parse_args().
	$validated = wp_parse_args( $input, $defaults );

	// Remove narrow_space from the validated array, we don't need to validate it as a boolean.
	$narrow_space_value = $validated['narrow_space'];
	unset( $validated['narrow_space'] );

	// Remove language restriction fields before the boolean coercion loop.
	$mode_value    = isset( $validated['language_restriction_mode'] ) ? $validated['language_restriction_mode'] : 'off';
	$locales_value = isset( $validated['language_restriction_locales'] ) && is_array( $validated['language_restriction_locales'] )
		? $validated['language_restriction_locales']
		: array();
	unset( $validated['language_restriction_mode'], $validated['language_restriction_locales'] );

	// Convert all remaining values to booleans.
	foreach ( $validated as $key => $value ) {
		$validated[ $key ] = (bool) $value;
	}

	// Validate and restore narrow_space as integer (must be 0, 1, or 2).
	$validated['narrow_space'] = min( 2, max( 0, absint( $narrow_space_value ) ) );

	// Validate language_restriction_mode against allowed enum.
	$valid_modes                            = array( 'off', 'auto_fr', 'custom' );
	$validated['language_restriction_mode'] = in_array( (string) $mode_value, $valid_modes, true )
		? (string) $mode_value
		: 'off';

	// Validate language_restriction_locales: sanitize each entry, keep only known locales.
	$known_locales = french_typo_get_known_locales();
	$clean_locales = array();
	foreach ( $locales_value as $loc ) {
		$loc = sanitize_text_field( (string) $loc );
		if ( '' === $loc ) {
			continue;
		}
		if ( ! preg_match( '/^[a-z]{2,3}(_[A-Z]{2})?$/', $loc ) ) {
			continue;
		}
		if ( ! in_array( $loc, $known_locales, true ) ) {
			continue;
		}
		$clean_locales[] = $loc;
	}
	$validated['language_restriction_locales'] = array_values( array_unique( $clean_locales ) );

	return $validated;
}

/**
 * Display description text for the content types section.
 *
 * @since 1.0.0
 */
function french_typo_content_types_text() {
	?>
	<p><?php esc_html_e( 'Turn typography on or off for post and page titles and main content. Excerpts and all other areas are controlled under advanced options below.', 'french-typo' ); ?></p>
	<?php
}

/**
 * Display description text for the advanced options section.
 *
 * @since 1.0.0
 */
function french_typo_advanced_text() {
	?>
	<p><?php esc_html_e( 'Typography rules also apply to many other areas: widgets, menus, excerpts, custom fields, taxonomies, archives, comments, RSS feeds, REST API, user profiles, and breadcrumbs.', 'french-typo' ); ?></p>
	<p><?php esc_html_e( 'RSS feeds only run typography when RSS is enabled plus the matching area: titles (RSS + titles), full content (RSS + post content), excerpts (RSS + excerpts), comments (RSS + comments).', 'french-typo' ); ?></p>
	<p><?php esc_html_e( 'REST API responses require REST API enabled plus titles/content/excerpts as appropriate for each field.', 'french-typo' ); ?></p>
	<p><?php esc_html_e( 'Meta descriptions and social tags (Open Graph, Twitter Cards) from SEO plugins (Yoast SEO, Rank Math, SEOPress) are processed automatically when those integrations are enabled.', 'french-typo' ); ?></p>
	<p>
		<?php
		echo wp_kses_post(
			sprintf(
			/* translators: %s is a code example. */
				__( 'You can process custom text in PHP with the filter %s.', 'french-typo' ),
				'<code>apply_filters( \'french_typo_process_text\', $text )</code>'
			)
		);
		?>
	</p>
	<?php
}

/**
 * Render the advanced options settings field.
 *
 * @since 1.0.0
 */
function french_typo_advanced() {
	$options = french_typo_get_options();
	?>
	<details class="french-typo-advanced-details">
		<summary class="french-typo-advanced-toggle">
			<span class="french-typo-toggle-text"><?php esc_html_e( 'Show advanced options', 'french-typo' ); ?></span>
		</summary>
		<div class="french-typo-advanced-content">
			<!-- Core WordPress Areas -->
			<div class="french-typo-checkbox-subgroup">
				<h3 class="french-typo-checkbox-subgroup-title"><?php esc_html_e( 'Core WordPress Areas', 'french-typo' ); ?></h3>
				<div class="french-typo-checkbox-group">
					<label>
						<input type="checkbox" name="french_typo_options[apply_to_excerpts]" value="1" <?php checked( $options['apply_to_excerpts'], true ); ?> />
						<?php esc_html_e( 'Excerpts', 'french-typo' ); ?>
					</label>
					<label>
						<input type="checkbox" name="french_typo_options[apply_to_widgets]" value="1" <?php checked( $options['apply_to_widgets'], true ); ?> />
						<?php esc_html_e( 'Widgets (text widgets and widget titles)', 'french-typo' ); ?>
					</label>
					<label>
						<input type="checkbox" name="french_typo_options[apply_to_menus]" value="1" <?php checked( $options['apply_to_menus'], true ); ?> />
						<?php esc_html_e( 'Menu items', 'french-typo' ); ?>
					</label>
					<label>
						<input type="checkbox" name="french_typo_options[apply_to_archives]" value="1" <?php checked( $options['apply_to_archives'], true ); ?> />
						<?php esc_html_e( 'Archives (titles and descriptions)', 'french-typo' ); ?>
					</label>
					<label>
						<input type="checkbox" name="french_typo_options[apply_to_comments]" value="1" <?php checked( $options['apply_to_comments'], true ); ?> />
						<?php esc_html_e( 'Comment text and author names', 'french-typo' ); ?>
					</label>
					<label>
						<input type="checkbox" name="french_typo_options[apply_to_user_profiles]" value="1" <?php checked( $options['apply_to_user_profiles'], true ); ?> />
						<?php esc_html_e( 'User profiles (descriptions)', 'french-typo' ); ?>
					</label>
				</div>
			</div>

			<!-- Custom Content -->
			<div class="french-typo-checkbox-subgroup">
				<h3 class="french-typo-checkbox-subgroup-title"><?php esc_html_e( 'Custom Content', 'french-typo' ); ?></h3>
				<div class="french-typo-checkbox-group">
					<label>
						<input type="checkbox" name="french_typo_options[apply_to_custom_fields]" value="1" <?php checked( $options['apply_to_custom_fields'], true ); ?> />
						<?php esc_html_e( 'Custom fields (ACF, Meta Box, etc.)', 'french-typo' ); ?>
					</label>
					<label>
						<input type="checkbox" name="french_typo_options[apply_to_taxonomies]" value="1" <?php checked( $options['apply_to_taxonomies'], true ); ?> />
						<?php esc_html_e( 'Taxonomies (categories, tags, custom taxonomies)', 'french-typo' ); ?>
					</label>
				</div>
			</div>

			<!-- Integrations -->
			<div class="french-typo-checkbox-subgroup">
				<h3 class="french-typo-checkbox-subgroup-title"><?php esc_html_e( 'Integrations', 'french-typo' ); ?></h3>
				<div class="french-typo-checkbox-group">
					<label>
						<input type="checkbox" name="french_typo_options[apply_to_rss]" value="1" <?php checked( $options['apply_to_rss'], true ); ?> />
						<?php esc_html_e( 'RSS feeds', 'french-typo' ); ?>
					</label>
					<label>
						<input type="checkbox" name="french_typo_options[apply_to_rest_api]" value="1" <?php checked( $options['apply_to_rest_api'], true ); ?> />
						<?php esc_html_e( 'REST API responses', 'french-typo' ); ?>
					</label>
					<label>
						<input type="checkbox" name="french_typo_options[apply_to_breadcrumbs]" value="1" <?php checked( $options['apply_to_breadcrumbs'], true ); ?> />
						<?php esc_html_e( 'Breadcrumbs (Yoast, Rank Math, SEOPress)', 'french-typo' ); ?>
					</label>
				</div>
			</div>

			<p class="description">
				<?php esc_html_e( 'By default, all additional content areas are processed.', 'french-typo' ); ?>
			</p>
		</div>
	</details>
	<?php
}

/**
 * Render the content types settings field.
 *
 * @since 1.0.0
 */
function french_typo_content_types() {
	$options = french_typo_get_options();
	?>
	<div class="french-typo-checkbox-group">
		<label>
			<input type="checkbox" name="french_typo_options[apply_to_titles]" value="1" <?php checked( $options['apply_to_titles'], true ); ?> />
			<?php esc_html_e( 'Post and page titles', 'french-typo' ); ?>
		</label>
		<label>
			<input type="checkbox" name="french_typo_options[apply_to_content]" value="1" <?php checked( $options['apply_to_content'], true ); ?> />
			<?php esc_html_e( 'Post and page content', 'french-typo' ); ?>
		</label>
	</div>
	<p class="description">
		<?php esc_html_e( 'By default, both titles and content are processed. Use advanced options for excerpts and other areas.', 'french-typo' ); ?>
	</p>
	<?php
}

/**
 * Display description text for the language restriction section.
 *
 * @since 1.2.2
 */
function french_typo_language_restriction_text() {
	?>
	<p class="description">
		<?php
		esc_html_e(
			'By default, French Typo is applied to every piece of content. Pick a restriction here to only apply the typography rules to content in selected languages. Polylang and WPML are detected automatically; otherwise the site locale (get_locale()) is used.',
			'french-typo'
		);
		?>
	</p>
	<?php
}

/**
 * Render the language-restriction mode radio group.
 *
 * @since 1.2.2
 */
function french_typo_language_restriction_mode() {
	$options = french_typo_get_options();
	$mode    = isset( $options['language_restriction_mode'] ) ? $options['language_restriction_mode'] : 'off';
	?>
	<div class="french-typo-checkbox-group">
		<label>
			<input type="radio" name="french_typo_options[language_restriction_mode]" value="off" <?php checked( $mode, 'off' ); ?> />
			<?php esc_html_e( 'Disabled (apply to all content)', 'french-typo' ); ?>
		</label>
		<label>
			<input type="radio" name="french_typo_options[language_restriction_mode]" value="auto_fr" <?php checked( $mode, 'auto_fr' ); ?> />
			<?php esc_html_e( 'Auto (French content only — fr_FR, fr_BE, fr_CA, etc.)', 'french-typo' ); ?>
		</label>
		<label>
			<input type="radio" name="french_typo_options[language_restriction_mode]" value="custom" <?php checked( $mode, 'custom' ); ?> />
			<?php esc_html_e( 'Custom (pick locales below)', 'french-typo' ); ?>
		</label>
	</div>
	<?php
}

/**
 * Render the language-restriction locales checkbox list.
 *
 * @since 1.2.2
 */
function french_typo_language_restriction_locales() {
	$options  = french_typo_get_options();
	$selected = isset( $options['language_restriction_locales'] ) && is_array( $options['language_restriction_locales'] )
		? $options['language_restriction_locales']
		: array();
	$known    = french_typo_get_known_locales();
	sort( $known );
	?>
	<div class="french-typo-checkbox-group">
		<?php foreach ( $known as $locale ) : ?>
			<label>
				<input type="checkbox" name="french_typo_options[language_restriction_locales][]" value="<?php echo esc_attr( $locale ); ?>" <?php checked( in_array( $locale, $selected, true ), true ); ?> />
				<?php echo esc_html( $locale ); ?>
			</label>
		<?php endforeach; ?>
	</div>
	<p class="description">
		<?php esc_html_e( 'Only used when the restriction mode is set to "Custom". Selections outside this list are ignored on save.', 'french-typo' ); ?>
	</p>
	<?php
}

/**
 * Render the main settings page.
 *
 * @since 1.0.0
 */
function french_typo_admin_options() {
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		<?php settings_errors( 'french_typo_settings' ); ?>
		
		<div class="card french-typo-intro-card">
			<h2 class="title"><?php esc_html_e( 'Thank you for using this plugin', 'french-typo' ); ?></h2>
			<p>
				<?php esc_html_e( 'This plugin automatically applies French typography rules to your WordPress content: non-breaking spaces before punctuation marks and special character replacements. Configure the options below according to your needs.', 'french-typo' ); ?>
			</p>
			<p class="french-typo-intro-footer">
				<?php
				echo wp_kses_post(
					sprintf(
					/* translators: %1$s is a link to GitHub, %2$s is a link to Buy Me a Coffee */
						__( 'Find the source code on %1$s. If this plugin is useful to you, you can support its author and help make further developments on %2$s.', 'french-typo' ),
						'<a href="' . esc_url( 'https://github.com/jaz-on/french-typo' ) . '" target="_blank" rel="noopener noreferrer">GitHub</a>',
						'<a href="' . esc_url( 'https://buymeacoffee.com/jasonrouet' ) . '" target="_blank" rel="noopener noreferrer">Buy Me a Coffee</a>'
					)
				);
				?>
			</p>
		</div>

		<form method="post" action="options.php" novalidate="novalidate">
			<?php settings_fields( 'french_typo_settings' ); ?>
			
			<div class="card french-typo-settings-card">
				<!-- Typography Rules -->
				<fieldset class="french-typo-fieldset-group">
					<legend class="french-typo-fieldset-title"><?php esc_html_e( 'Non-breaking spaces', 'french-typo' ); ?></legend>
					<?php french_typo_narrow_space_text(); ?>
					<?php french_typo_narrow_space(); ?>
				</fieldset>

				<fieldset class="french-typo-fieldset-group">
					<legend class="french-typo-fieldset-title"><?php esc_html_e( 'Special characters', 'french-typo' ); ?></legend>
					<?php french_typo_special_characters_text(); ?>
					<?php french_typo_special_characters(); ?>
				</fieldset>

				<fieldset class="french-typo-fieldset-group">
					<legend class="french-typo-fieldset-title"><?php esc_html_e( 'Ordinal abbreviations', 'french-typo' ); ?></legend>
					<?php french_typo_ordinal_abbreviations_text(); ?>
					<?php french_typo_ordinal_abbreviations(); ?>
				</fieldset>

				<!-- Application Zones -->
				<fieldset class="french-typo-fieldset-group">
					<legend class="french-typo-fieldset-title"><?php esc_html_e( 'Posts and pages', 'french-typo' ); ?></legend>
					<?php french_typo_content_types_text(); ?>
					<?php french_typo_content_types(); ?>
				</fieldset>

				<fieldset class="french-typo-fieldset-group">
					<legend class="french-typo-fieldset-title"><?php esc_html_e( 'Advanced options', 'french-typo' ); ?></legend>
					<?php french_typo_advanced_text(); ?>
					<?php french_typo_advanced(); ?>
				</fieldset>

				<fieldset class="french-typo-fieldset-group">
					<legend class="french-typo-fieldset-title"><?php esc_html_e( 'Language restriction', 'french-typo' ); ?></legend>
					<?php french_typo_language_restriction_text(); ?>
					<h4 class="french-typo-field-title"><?php esc_html_e( 'Restriction mode', 'french-typo' ); ?></h4>
					<?php french_typo_language_restriction_mode(); ?>
					<h4 class="french-typo-field-title"><?php esc_html_e( 'Allowed locales', 'french-typo' ); ?></h4>
					<?php french_typo_language_restriction_locales(); ?>
				</fieldset>

				<div class="french-typo-save-wrapper">
					<?php submit_button(); ?>
				</div>
			</div>
		</form>
		
		<div class="french-typo-version-info">
			<?php
			printf(
				/* translators: %s is the version number */
				esc_html__( 'Installed version: %s', 'french-typo' ),
				esc_html( FRENCH_TYPO_VERSION )
			);
			?>
		</div>

	</div>
	<?php
}
