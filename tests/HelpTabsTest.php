<?php
/**
 * The settings page explains itself through the native contextual help (add_help_tab).
 *
 * @package French_Typo
 */

if ( ! function_exists( 'self_admin_url' ) ) {
	function self_admin_url( $path = '' ) { // phpcs:ignore
		return 'https://example.test/wp-admin/' . $path;
	}
}
if ( ! function_exists( 'admin_url' ) ) {
	function admin_url( $path = '' ) { // phpcs:ignore
		return 'https://example.test/wp-admin/' . $path;
	}
}

foreach ( array( '__', 'esc_html__', 'esc_url' ) as $french_typo_stub ) {
	if ( ! function_exists( $french_typo_stub ) ) {
		eval( 'function ' . $french_typo_stub . '( $text ) { return $text; }' ); // phpcs:ignore
	}
}
if ( ! function_exists( 'wp_kses_post' ) ) {
	function wp_kses_post( $html ) { // phpcs:ignore
		return $html;
	}
}
if ( ! function_exists( 'get_current_screen' ) ) {
	function get_current_screen() { // phpcs:ignore
		return isset( $GLOBALS['french_typo_test_screen'] ) ? $GLOBALS['french_typo_test_screen'] : null;
	}
}
if ( ! function_exists( 'add_options_page' ) ) {
	function add_options_page( $page_title, $menu_title, $capability, $slug, $callback ) { // phpcs:ignore
		$GLOBALS['french_typo_test_menu'] = array( $page_title, $menu_title, $capability, $slug, $callback );
		return 'settings_page_french-typo';
	}
}

class FrenchTypoTestScreen {
	public $tabs    = array();
	public $sidebar = '';

	public function add_help_tab( $args ) { // phpcs:ignore
		$this->tabs[ $args['id'] ] = $args;
	}

	public function set_help_sidebar( $content ) { // phpcs:ignore
		$this->sidebar = $content;
	}
}

class HelpTabsTest extends FrenchTypoTestCase {

	protected function tearDown(): void {
		unset( $GLOBALS['french_typo_test_screen'], $GLOBALS['french_typo_test_menu'], $GLOBALS['french_typo_test_user_can'] );
		parent::tearDown();
	}

	public function test_menu_registers_the_help_tabs_on_the_page_load_hook(): void {
		french_typo_admin_menu();
		$hooks = $GLOBALS['french_typo_test_hooks'];
		$found = false;
		foreach ( $hooks as $hook ) {
			if ( 'load-settings_page_french-typo' === $hook['hook'] && 'french_typo_help_tabs' === $hook['callback'] ) {
				$found = true;
			}
		}
		$this->assertTrue( $found, 'help tabs are added when the settings page loads' );
	}

	public function test_four_help_tabs_and_no_help_sidebar(): void {
		$GLOBALS['french_typo_test_screen'] = new FrenchTypoTestScreen();
		french_typo_help_tabs();
		$screen = $GLOBALS['french_typo_test_screen'];

		$this->assertSame(
			array( 'french-typo-overview', 'french-typo-spaces', 'french-typo-excluded', 'french-typo-languages' ),
			array_keys( $screen->tabs )
		);
		foreach ( $screen->tabs as $tab ) {
			$this->assertNotSame( '', $tab['title'] );
			$this->assertStringStartsWith( '<p>', $tab['content'] );
		}
		$this->assertSame( '', $screen->sidebar, 'documentation and support links live in the About card' );
	}

	public function test_the_kadence_guidance_lives_in_the_help_not_on_the_page(): void {
		$GLOBALS['french_typo_test_screen'] = new FrenchTypoTestScreen();
		french_typo_help_tabs();
		$content = $GLOBALS['french_typo_test_screen']->tabs['french-typo-excluded']['content'];
		$this->assertStringContainsString( 'Kadence Blocks', $content );
		$this->assertStringContainsString( 'core/heading', $content );
	}

	public function test_nothing_happens_without_a_screen(): void {
		unset( $GLOBALS['french_typo_test_screen'] );
		french_typo_help_tabs();
		$this->assertTrue( true );
	}

	public function test_the_editor_card_opens_the_plugin_installer_for_users_who_can_install(): void {
		$content = french_typo_sidebar_cards()['editor'][1];
		$this->assertStringContainsString( 'Consistency', $content );
		$this->assertStringContainsString( 'plugin-install.php?tab=plugin-information&plugin=consistency', $content );
	}

	public function test_the_editor_card_has_no_install_button_for_other_users(): void {
		$GLOBALS['french_typo_test_user_can'] = false;
		$content                              = french_typo_sidebar_cards()['editor'][1];
		$this->assertStringContainsString( 'https://wordpress.org/plugins/consistency/', $content );
		$this->assertStringNotContainsString( 'plugin-install.php', $content );
	}

	public function test_the_about_card_links_to_wordpress_org_github_docs_support_and_the_author(): void {
		$content = french_typo_sidebar_cards()['about'][1];
		$this->assertStringContainsString( 'https://wordpress.org/plugins/french-typo/', $content );
		$this->assertStringContainsString( 'https://github.com/jaz-on/french-typo', $content );
		$this->assertStringContainsString( 'tree/main/docs', $content );
		$this->assertStringContainsString( 'wordpress.org/support/plugin/french-typo/', $content );
		$this->assertStringContainsString( 'profiles.wordpress.org/jaz_on/', $content );
		$this->assertStringContainsString( 'buymeacoffee.com/jasonrouet', $content );
		$this->assertStringContainsString( FRENCH_TYPO_VERSION, $content );
	}

	public function test_the_guide_and_spte_cards_link_to_their_sources(): void {
		$cards = french_typo_sidebar_cards();
		$this->assertSame( array( 'about', 'editor', 'guide', 'spte' ), array_keys( $cards ) );
		$this->assertStringContainsString( 'guide-du-traducteur', $cards['guide'][1] );
		$this->assertStringContainsString( 'github.com/Association-WPFR/SPTE', $cards['spte'][1] );
	}
}
