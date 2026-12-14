<?php
/**
 * Admin side of French Typo: settings page, notices and plugin list links.
 *
 * Loaded by french_typo_hooks() only in the WordPress admin area, so a front-end request never
 * reads these 650 lines. The typography engine stays in french-typo.php.
 *
 * @package French_Typo
 * @since   1.3.0
 */

// Security check: prevent direct access to the file.
defined( 'ABSPATH' ) || die( 'Silence is golden.' );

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
				'French Typo detected a multilingual plugin (Polylang or WPML). You can restrict the typography rules to specific languages in the "Languages" section below.',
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
	$hook_suffix = add_options_page(
		__( 'French Typo Settings', 'french-typo' ),
		__( 'French Typo', 'french-typo' ),
		'manage_options',
		'french-typo',
		'french_typo_admin_options'
	);
	if ( $hook_suffix ) {
		add_action( 'load-' . $hook_suffix, 'french_typo_help_tabs' );
	}
}

/**
 * Add the contextual help tabs of the settings page (the "Help" button at the top right).
 *
 * The explanations live here instead of above each control, so the page stays short, like
 * Settings > Reading does.
 *
 * @since 1.3.0
 */
function french_typo_help_tabs() {
	$screen = get_current_screen();
	if ( ! $screen ) {
		return;
	}

	$tabs = array(
		'french-typo-overview'  => array(
			__( 'Overview', 'french-typo' ),
			'<p>' . __( 'French Typo applies the French typographic rules when your content is displayed: a non-breaking space before <code>;</code> <code>:</code> <code>!</code> <code>?</code> <code>%</code> and inside « » quotation marks, optional ordinal abbreviations (<code>1ère</code> becomes <code>1re</code>) and the symbols ©, ® and ™.', 'french-typo' ) . '</p>'
			. '<p>' . __( 'Your stored content is never rewritten: if you deactivate the plugin, your text is back exactly as you wrote it.', 'french-typo' ) . '</p>',
		),
		'french-typo-spaces'    => array(
			__( 'Non-breaking spaces', 'french-typo' ),
			'<p>' . __( 'The regular non-breaking space (U+00A0) is displayed correctly everywhere. The thin non-breaking space (U+202F) is the finer, more traditional choice before <code>;</code> <code>!</code> <code>?</code>, but not every font, browser and operating system draws it correctly: check your pages after switching.', 'french-typo' ) . '</p>'
			. '<p>' . __( 'Nothing is added until you choose one of the two and save.', 'french-typo' ) . '</p>',
		),
		'french-typo-excluded'  => array(
			__( 'Excluded tags and blocks', 'french-typo' ),
			'<p>' . __( 'These two fields leave some markup untouched, on top of <code>script</code>, <code>style</code>, <code>pre</code>, <code>code</code> and <code>textarea</code>, which are always excluded. Use tags for HTML elements (<code>h2</code>, <code>kbd</code>) and blocks for a whole block (<code>core/code</code>). The filters <code>french_typo_excluded_tags</code> and <code>french_typo_excluded_blocks</code> do the same in code.', 'french-typo' ) . '</p>'
			. '<p>' . __( 'Some blocks compare the raw text of a heading with its rendered text, like the table of contents of Kadence Blocks: non-breaking spaces break the match, the heading gets no anchor and the link of the table of contents goes nowhere. In that case exclude the headings (the <code>h2</code> tag, or the <code>core/heading</code> block), not the table of contents block itself.', 'french-typo' ) . '</p>',
		),
		'french-typo-languages' => array(
			__( 'Languages', 'french-typo' ),
			'<p>' . __( 'By default the rules apply to all your content. <strong>Auto</strong> applies them only to content in a French locale (<code>fr_FR</code>, <code>fr_BE</code>, <code>fr_CA</code>, etc.); <strong>Custom</strong> lets you pick the locales.', 'french-typo' ) . '</p>'
			. '<p>' . __( 'Polylang and WPML are detected for each post; without them, the language of the site is used.', 'french-typo' ) . '</p>',
		),
	);

	foreach ( $tabs as $id => $tab ) {
		$screen->add_help_tab(
			array(
				'id'      => $id,
				'title'   => $tab[0],
				'content' => wp_kses_post( $tab[1] ),
			)
		);
	}

	$screen->set_help_sidebar(
		'<p><strong>' . esc_html__( 'For more information:', 'french-typo' ) . '</strong></p>'
		. '<p><a href="' . esc_url( 'https://github.com/jaz-on/french-typo/tree/main/docs' ) . '">' . esc_html__( 'Documentation', 'french-typo' ) . '</a></p>'
		. '<p><a href="' . esc_url( 'https://wordpress.org/support/plugin/french-typo/' ) . '">' . esc_html__( 'Support forum', 'french-typo' ) . '</a></p>'
	);
}

/**
 * The "About French Typo" card of the settings page sidebar: version, author, links and thanks.
 *
 * @since 1.3.0
 *
 * @return string HTML of the card body, to be passed through wp_kses_post().
 */
function french_typo_sidebar_about() {
	$links = array(
		'https://wordpress.org/plugins/french-typo/' => __( 'Plugin page on WordPress.org', 'french-typo' ),
		'https://github.com/jaz-on/french-typo'      => __( 'Source code on GitHub', 'french-typo' ),
		'https://github.com/jaz-on/french-typo/tree/main/docs' => __( 'Documentation', 'french-typo' ),
		'https://wordpress.org/support/plugin/french-typo/' => __( 'Support forum', 'french-typo' ),
	);

	$html = '<p>'
		/* translators: %s is the version number */
		. sprintf( esc_html__( 'Version %s', 'french-typo' ), esc_html( FRENCH_TYPO_VERSION ) )
		. '<br />'
		/* translators: %s is the author name, linked to the author's WordPress.org profile */
		. sprintf( esc_html__( 'By %s', 'french-typo' ), '<a href="' . esc_url( 'https://profiles.wordpress.org/jaz_on/' ) . '">Jason Rouet</a>' )
		. '</p><ul class="french-typo-card-links">';
	foreach ( $links as $url => $label ) {
		$html .= '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}

	return $html . '</ul><p>' . esc_html__( 'Thanks to Gilles Marchand, who created French Typo, to Jean-Baptiste Audras, who helped rebuild it, and to everyone who reports a bug or suggests an idea.', 'french-typo' ) . '</p>';
}

/**
 * The "French typography" card of the settings page sidebar: the rules of the French WordPress
 * translators guide, SPTE, and Consistency for typing in the editor.
 *
 * French Typo works at display time; Consistency (by Loïc Antignac) fixes the typography as you type
 * in the block editor and stores it. The card only links to it: nothing is installed for the user.
 * The link opens the plugin installer when the user can install plugins, the WordPress.org page
 * otherwise, and gives way to a short note once Consistency is active.
 *
 * @since 1.3.0
 *
 * @return string HTML of the card body, to be passed through wp_kses_post().
 */
function french_typo_sidebar_typography() {
	$html = '<p>' . __( 'The guide of the French WordPress translators asks for a non-breaking space before <code>:</code> and inside « », and a thin non-breaking space before <code>;</code> <code>!</code> <code>?</code>.', 'french-typo' ) . '</p>'
		. '<p><a href="' . esc_url( 'https://fr.wordpress.org/team/handbook/guide-du-traducteur/les-regles-typographiques-utilisees-pour-la-traduction-de-wp-en-francais/' ) . '">' . esc_html__( 'Typography rules of the French translation guide', 'french-typo' ) . '</a></p>'
		. '<p>' . esc_html__( 'Translating on translate.wordpress.org? SPTE, a browser extension of the French-speaking WordPress association, highlights typography errors as you translate.', 'french-typo' ) . '</p>'
		. '<p><a href="' . esc_url( 'https://github.com/Association-WPFR/SPTE' ) . '">' . esc_html__( 'SPTE on GitHub', 'french-typo' ) . '</a></p>'
		. '<h3>' . esc_html__( 'Typing in the editor', 'french-typo' ) . '</h3>'
		. '<p>' . esc_html__( 'French Typo never rewrites your content. To fix the typography as you type in the block editor, and keep it in your stored content, add Consistency, a free plugin by Loïc Antignac. French Typo keeps the spaces it inserts and still covers titles, menus, widgets, custom fields, SEO tags, comments, feeds and older content.', 'french-typo' ) . '</p>';

	if ( class_exists( 'Webaxones\\Consistency\\Plugin', false ) ) {
		return $html . '<p>' . esc_html__( 'Consistency is active on this site.', 'french-typo' ) . '</p>';
	}

	if ( function_exists( 'current_user_can' ) && current_user_can( 'install_plugins' ) ) {
		$url = admin_url( 'plugin-install.php?s=consistency&tab=search&type=term' );
	} else {
		$url = 'https://wordpress.org/plugins/consistency/';
	}

	return $html . '<p><a href="' . esc_url( $url ) . '">' . esc_html__( 'Find Consistency in the plugin directory', 'french-typo' ) . '</a></p>';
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

	$css_file = plugin_dir_path( FRENCH_TYPO_FILE ) . 'admin.css';
	$version  = file_exists( $css_file ) ? filemtime( $css_file ) : '1.0.0';

	wp_enqueue_style(
		'french-typo-admin',
		plugin_dir_url( FRENCH_TYPO_FILE ) . 'admin.css',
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
	if ( plugin_basename( FRENCH_TYPO_FILE ) !== $plugin_file ) {
		return $plugin_meta;
	}

	$review_url = 'https://wordpress.org/support/plugin/french-typo/reviews/';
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
			esc_attr__( 'Review French Typo on WordPress.org', 'french-typo' ),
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
 * Render the non-breaking spaces settings field.
 *
 * @since 1.0.0
 */
function french_typo_narrow_space() {
	$options = french_typo_get_options();
	?>
	<p>
		<?php
		echo wp_kses_post(
			sprintf(
				/* translators: %s: list of punctuation characters, each in a code tag. */
				__( 'A non-breaking space is added before %s, and inside « » quotation marks. Your stored content is never changed.', 'french-typo' ),
				wp_sprintf_l( '%l', array( '<code>;</code>', '<code>:</code>', '<code>!</code>', '<code>?</code>', '<code>%</code>' ) )
			)
		);
		?>
	</p>
	<fieldset class="french-typo-fieldset">
		<legend class="screen-reader-text"><?php esc_html_e( 'Non-breaking space style', 'french-typo' ); ?></legend>
		<div class="french-typo-checkbox-group">
		<label>
			<input type="radio" name="french_typo_options[narrow_space]" value="0" <?php checked( $options['narrow_space'], false ); ?> />
			<?php esc_html_e( 'Disable', 'french-typo' ); ?>
		</label>
		<label>
			<input type="radio" name="french_typo_options[narrow_space]" value="1" <?php checked( $options['narrow_space'], "\u{00A0}" ); ?> />
			<?php esc_html_e( 'Regular non-breaking space (U+00A0)', 'french-typo' ); ?>
		</label>
		<label>
			<input type="radio" name="french_typo_options[narrow_space]" value="2" <?php checked( $options['narrow_space'], "\u{202F}" ); ?> />
			<?php esc_html_e( 'Thin non-breaking space (U+202F)', 'french-typo' ); ?>
		</label>
		</div>
	</fieldset>
	<p class="description">
		<?php esc_html_e( 'The spaces stay off until you pick one of the two and save. The thin space may not display correctly with every font, browser and operating system.', 'french-typo' ); ?>
	</p>
	<?php
}

/**
 * Render the special characters and ordinal abbreviations fields.
 *
 * @since 1.0.0
 */
function french_typo_characters() {
	$options = french_typo_get_options();
	?>
	<fieldset class="french-typo-fieldset">
		<legend class="screen-reader-text"><?php esc_html_e( 'Characters and ordinals', 'french-typo' ); ?></legend>
		<div class="french-typo-checkbox-group">
		<label>
			<input type="checkbox" name="french_typo_options[special_characters]" value="1" <?php checked( $options['special_characters'], 1 ); ?> />
			<?php
			echo wp_kses_post(
				sprintf(
					/* translators: %1$s, %2$s, %3$s: the sequences (c), (r) and (tm) in code tags; %4$s, %5$s, %6$s: the symbols they become. */
					__( 'Replace %1$s, %2$s and %3$s with %4$s, %5$s and %6$s', 'french-typo' ),
					'<code>(c)</code>',
					'<code>(r)</code>',
					'<code>(tm)</code>',
					'©',
					'®',
					'™'
				)
			);
			?>
		</label>
		<label>
			<input type="checkbox" name="french_typo_options[ordinal_abbreviations]" value="1" <?php checked( ! empty( $options['ordinal_abbreviations'] ) ); ?> />
			<?php
			echo wp_kses_post(
				sprintf(
					/* translators: %1$s, %2$s: examples of ordinal abbreviations, each in a code tag. */
					__( 'Normalize French ordinal abbreviations (%1$s becomes %2$s)', 'french-typo' ),
					'<code>1ère</code>',
					'<code>1re</code>'
				)
			);
			?>
		</label>
			<label>
				<input type="checkbox" name="french_typo_options[ordinal_superscript]" value="1" <?php checked( ! empty( $options['ordinal_superscript'] ) ); ?> />
				<?php
				echo wp_kses_post(
					sprintf(
						/* translators: %s: example of an ordinal with its ending in superscript letters, in a code tag. */
						__( 'Write the ending as superscript letters (%s)', 'french-typo' ),
						'<code>1ʳᵉ</code>'
					)
				);
				?>
			</label>
		</div>
	</fieldset>
	<p class="description">
		<?php esc_html_e( 'English forms such as 1st and 2nd, and the non-standard 1ème, are left as they are. Superscript letters are plain text, so they work in titles and feeds, but some screen readers and fonts handle them poorly: leave this off if in doubt.', 'french-typo' ); ?>
	</p>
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
		'ordinal_superscript'    => false,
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
			'excluded_tags'                => true,
			'excluded_blocks'              => true,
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
	$tags_value    = isset( $validated['excluded_tags'] ) ? $validated['excluded_tags'] : '';
	$blocks_value  = isset( $validated['excluded_blocks'] ) ? $validated['excluded_blocks'] : '';
	unset( $validated['language_restriction_mode'], $validated['language_restriction_locales'], $validated['excluded_tags'], $validated['excluded_blocks'] );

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

	// Excluded tags and blocks: stored as a clean, comma-separated list (invalid names are dropped).
	$validated['excluded_tags']   = implode( ', ', french_typo_parse_name_list( $tags_value, '/^[a-z][a-z0-9]*$/' ) );
	$validated['excluded_blocks'] = implode( ', ', french_typo_parse_name_list( $blocks_value, '#^[a-z0-9-]+/[a-z0-9-]+$#' ) );

	return $validated;
}

/**
 * Render the content areas settings field (titles, content, excerpts, comments).
 *
 * The other areas live in the advanced options.
 *
 * @since 1.0.0
 */
function french_typo_content_types() {
	$options = french_typo_get_options();
	?>
	<fieldset class="french-typo-fieldset">
		<legend class="screen-reader-text"><?php esc_html_e( 'Where to apply', 'french-typo' ); ?></legend>
		<div class="french-typo-checkbox-group">
		<label>
			<input type="checkbox" name="french_typo_options[apply_to_titles]" value="1" <?php checked( $options['apply_to_titles'], true ); ?> />
			<?php esc_html_e( 'Post and page titles', 'french-typo' ); ?>
		</label>
		<label>
			<input type="checkbox" name="french_typo_options[apply_to_content]" value="1" <?php checked( $options['apply_to_content'], true ); ?> />
			<?php esc_html_e( 'Post and page content', 'french-typo' ); ?>
		</label>
		<label>
			<input type="checkbox" name="french_typo_options[apply_to_excerpts]" value="1" <?php checked( $options['apply_to_excerpts'], true ); ?> />
			<?php esc_html_e( 'Excerpts', 'french-typo' ); ?>
		</label>
		<label>
			<input type="checkbox" name="french_typo_options[apply_to_comments]" value="1" <?php checked( $options['apply_to_comments'], true ); ?> />
			<?php esc_html_e( 'Comment text and author names', 'french-typo' ); ?>
		</label>
		</div>
	</fieldset>
	<p class="description">
		<?php esc_html_e( 'Widgets, menus, archives and the other areas are in the advanced options below.', 'french-typo' ); ?>
	</p>
	<?php
}

/**
 * Render the advanced options: other areas, excluded tags and blocks.
 *
 * @since 1.0.0
 */
function french_typo_advanced() {
	$options = french_typo_get_options();
	$areas   = array(
		'apply_to_widgets'       => __( 'Widgets (text widgets and widget titles)', 'french-typo' ),
		'apply_to_menus'         => __( 'Menu items', 'french-typo' ),
		'apply_to_archives'      => __( 'Archives (titles and descriptions)', 'french-typo' ),
		'apply_to_taxonomies'    => __( 'Taxonomies (categories, tags, custom taxonomies)', 'french-typo' ),
		'apply_to_user_profiles' => __( 'User profiles (descriptions)', 'french-typo' ),
		'apply_to_custom_fields' => __( 'Custom fields (ACF, Meta Box, etc.)', 'french-typo' ),
		'apply_to_rss'           => __( 'RSS feeds', 'french-typo' ),
		'apply_to_rest_api'      => __( 'REST API responses', 'french-typo' ),
		'apply_to_breadcrumbs'   => __( 'Breadcrumbs (Yoast, Rank Math, SEOPress)', 'french-typo' ),
	);
	?>
	<details class="french-typo-advanced-details"<?php echo ( '' !== $options['excluded_tags'] || '' !== $options['excluded_blocks'] ) ? ' open' : ''; ?>>
		<summary class="french-typo-advanced-toggle">
			<span class="french-typo-toggle-text"><?php esc_html_e( 'Show advanced options', 'french-typo' ); ?></span>
		</summary>
		<div class="french-typo-advanced-content">
			<fieldset class="french-typo-fieldset">
				<legend class="french-typo-field-title"><?php esc_html_e( 'Other areas', 'french-typo' ); ?></legend>
				<div class="french-typo-checkbox-group">
					<?php foreach ( $areas as $key => $label ) : ?>
						<label>
							<input type="checkbox" name="french_typo_options[<?php echo esc_attr( $key ); ?>]" value="1" <?php checked( ! empty( $options[ $key ] ), true ); ?> />
							<?php echo esc_html( $label ); ?>
						</label>
					<?php endforeach; ?>
				</div>
			</fieldset>
			<p class="description">
				<?php esc_html_e( 'RSS feeds and REST API responses also need the matching area above (titles, content, excerpts or comments). Meta descriptions and social tags from Yoast SEO, Rank Math and SEOPress are processed automatically.', 'french-typo' ); ?>
			</p>

			<label class="french-typo-field-title" for="french-typo-excluded-tags"><?php esc_html_e( 'Excluded tags', 'french-typo' ); ?></label>
			<p class="description">
				<?php
				echo wp_kses_post(
					sprintf(
						/* translators: %s: list of tag names, each in a code tag. */
						__( 'Always excluded: %s.', 'french-typo' ),
						wp_sprintf_l( '%l', array( '<code>script</code>', '<code>style</code>', '<code>pre</code>', '<code>code</code>', '<code>textarea</code>' ) )
					)
				);
				?>
			</p>
			<input type="text" class="regular-text" id="french-typo-excluded-tags" name="french_typo_options[excluded_tags]" value="<?php echo esc_attr( $options['excluded_tags'] ); ?>" aria-describedby="french-typo-excluded-tags-help" spellcheck="false" autocomplete="off" />
			<p class="description" id="french-typo-excluded-tags-help">
				<?php
				echo wp_kses_post(
					sprintf(
						/* translators: %1$s: tag name examples, each in a code tag; %2$s: filter name in a code tag. */
						__( 'Tags to exclude as well, separated by commas, for example %1$s. The filter %2$s does the same in code.', 'french-typo' ),
						wp_sprintf_l( '%l', array( '<code>h2</code>', '<code>kbd</code>', '<code>blockquote</code>' ) ),
						'<code>french_typo_excluded_tags</code>'
					)
				);
				?>
			</p>

			<label class="french-typo-field-title" for="french-typo-excluded-blocks"><?php esc_html_e( 'Excluded blocks', 'french-typo' ); ?></label>
			<input type="text" class="regular-text" id="french-typo-excluded-blocks" name="french_typo_options[excluded_blocks]" value="<?php echo esc_attr( $options['excluded_blocks'] ); ?>" aria-describedby="french-typo-excluded-blocks-help" spellcheck="false" autocomplete="off" />
			<p class="description" id="french-typo-excluded-blocks-help">
				<?php
				echo wp_kses_post(
					sprintf(
						/* translators: %1$s: block name examples, each in a code tag; %2$s: filter name in a code tag. */
						__( 'Block names separated by commas, for example %1$s. The whole output of these blocks is left untouched. The filter %2$s does the same in code.', 'french-typo' ),
						wp_sprintf_l( '%l', array( '<code>core/code</code>', '<code>core/verse</code>' ) ),
						'<code>french_typo_excluded_blocks</code>'
					)
				);
				?>
			</p>
			<p class="description">
				<?php esc_html_e( 'Using a table of contents block? Open the Help tab at the top right of the screen.', 'french-typo' ); ?>
			</p>
		</div>
	</details>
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
	<p>
		<?php esc_html_e( 'By default, French Typo is applied to every piece of content. Pick a restriction to only apply the rules to content in French. Polylang and WPML are detected automatically; otherwise the site locale is used.', 'french-typo' ); ?>
	</p>
	<fieldset class="french-typo-fieldset">
		<legend class="screen-reader-text"><?php esc_html_e( 'Language restriction', 'french-typo' ); ?></legend>
		<div class="french-typo-checkbox-group">
		<label>
			<input type="radio" name="french_typo_options[language_restriction_mode]" value="off" <?php checked( $mode, 'off' ); ?> />
			<?php esc_html_e( 'Disabled (apply to all content)', 'french-typo' ); ?>
		</label>
		<label>
			<input type="radio" name="french_typo_options[language_restriction_mode]" value="auto_fr" <?php checked( $mode, 'auto_fr' ); ?> />
			<?php esc_html_e( 'Auto (French content only: fr_FR, fr_BE, fr_CA, etc.)', 'french-typo' ); ?>
		</label>
		<label>
			<input type="radio" name="french_typo_options[language_restriction_mode]" value="custom" <?php checked( $mode, 'custom' ); ?> />
			<?php esc_html_e( 'Custom (pick the locales below)', 'french-typo' ); ?>
		</label>
		</div>
	</fieldset>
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
	<fieldset class="french-typo-fieldset">
		<legend class="french-typo-field-title"><?php esc_html_e( 'Allowed locales', 'french-typo' ); ?></legend>
		<div class="french-typo-checkbox-group french-typo-locales">
			<?php foreach ( $known as $locale ) : ?>
				<label>
					<input type="checkbox" name="french_typo_options[language_restriction_locales][]" value="<?php echo esc_attr( $locale ); ?>" <?php checked( in_array( $locale, $selected, true ), true ); ?> />
					<?php echo esc_html( $locale ); ?>
				</label>
			<?php endforeach; ?>
		</div>
	</fieldset>
	<p class="description">
		<?php esc_html_e( 'Only used when the restriction mode is set to "Custom". Selections outside this list are ignored on save.', 'french-typo' ); ?>
	</p>
	<?php
}

/**
 * Render the main settings page.
 *
 * One page, no tabs: panels, a collapsed advanced section and a save bar that stays at the bottom.
 *
 * @since 1.0.0
 */
function french_typo_admin_options() {
	?>
	<div class="wrap french-typo-admin-wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		<p class="french-typo-lead">
			<?php esc_html_e( 'French typography rules applied when your content is displayed. Your stored content is never rewritten.', 'french-typo' ); ?>
		</p>
		<?php settings_errors( 'french_typo_settings' ); ?>

		<div class="french-typo-layout">
		<form class="french-typo-main" method="post" action="options.php" novalidate="novalidate">
			<?php settings_fields( 'french_typo_settings' ); ?>

			<div class="french-typo-panel">
				<h2 class="french-typo-panel-title"><?php esc_html_e( 'Non-breaking spaces', 'french-typo' ); ?></h2>
				<div class="french-typo-panel-body"><?php french_typo_narrow_space(); ?></div>
			</div>

			<div class="french-typo-panel">
				<h2 class="french-typo-panel-title"><?php esc_html_e( 'Characters and ordinals', 'french-typo' ); ?></h2>
				<div class="french-typo-panel-body"><?php french_typo_characters(); ?></div>
			</div>

			<div class="french-typo-panel">
				<h2 class="french-typo-panel-title"><?php esc_html_e( 'Where to apply', 'french-typo' ); ?></h2>
				<div class="french-typo-panel-body"><?php french_typo_content_types(); ?></div>
			</div>

			<div class="french-typo-panel">
				<h2 class="french-typo-panel-title"><?php esc_html_e( 'Languages', 'french-typo' ); ?></h2>
				<div class="french-typo-panel-body">
					<?php french_typo_language_restriction_mode(); ?>
					<?php french_typo_language_restriction_locales(); ?>
				</div>
			</div>

			<div class="french-typo-panel">
				<div class="french-typo-panel-body"><?php french_typo_advanced(); ?></div>
			</div>

			<div class="french-typo-save-bar">
				<?php submit_button( __( 'Save changes', 'french-typo' ), 'primary', 'submit', false ); ?>
			</div>
		</form>

		<div class="french-typo-sidebar">
			<div class="french-typo-panel">
				<h2 class="french-typo-panel-title"><?php esc_html_e( 'About French Typo', 'french-typo' ); ?></h2>
				<div class="french-typo-panel-body"><?php echo wp_kses_post( french_typo_sidebar_about() ); ?></div>
			</div>
			<div class="french-typo-panel">
				<h2 class="french-typo-panel-title"><?php esc_html_e( 'French typography', 'french-typo' ); ?></h2>
				<div class="french-typo-panel-body"><?php echo wp_kses_post( french_typo_sidebar_typography() ); ?></div>
			</div>
		</div>
		</div>
	</div>
	<?php
}
