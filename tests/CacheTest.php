<?php
/**
 * The plugin keeps one per-request memory (french_typo_cache_store()) and it never goes stale.
 *
 * @package French_Typo
 */

class CacheTest extends FrenchTypoTestCase {

	public function test_options_follow_the_stored_option_without_any_flush(): void {
		$GLOBALS['french_typo_test_options_override'] = array( 'narrow_space' => 1 );
		$this->assertSame( self::NBSP, french_typo_get_options()['narrow_space'] );

		$GLOBALS['french_typo_test_options_override'] = array( 'narrow_space' => 2 );
		$this->assertSame( "\u{202F}", french_typo_get_options()['narrow_space'] );

		$GLOBALS['french_typo_test_options_override'] = array( 'narrow_space' => 0 );
		$this->assertFalse( french_typo_get_options()['narrow_space'] );
	}

	public function test_options_are_built_once_while_the_stored_option_is_the_same(): void {
		$GLOBALS['french_typo_test_options_override'] = array( 'narrow_space' => 1 );
		french_typo_get_options();
		$store = french_typo_cache_store();
		$this->assertArrayHasKey( 'options', $store );
		$this->assertSame( $store['options'], french_typo_get_options() );
	}

	public function test_excluded_blocks_follow_the_stored_option(): void {
		$GLOBALS['french_typo_test_options_override'] = array( 'excluded_blocks' => 'core/code' );
		$this->assertSame( array( 'core/code' ), french_typo_get_excluded_blocks() );

		$GLOBALS['french_typo_test_options_override'] = array( 'excluded_blocks' => 'core/heading, core/verse' );
		$this->assertSame( array( 'core/heading', 'core/verse' ), french_typo_get_excluded_blocks() );

		$GLOBALS['french_typo_test_options_override'] = array();
		$this->assertSame( array(), french_typo_get_excluded_blocks() );
	}

	public function test_results_of_different_settings_never_mix(): void {
		$text = str_repeat( 'Quoi de neuf ? Oui : non ! ', 6 );

		$GLOBALS['french_typo_test_options_override'] = array( 'narrow_space' => 1 );
		$regular = french_typo_replace( $text );

		$GLOBALS['french_typo_test_options_override'] = array( 'narrow_space' => 2 );
		$thin = french_typo_replace( $text );

		$this->assertStringContainsString( self::NBSP . '?', $regular );
		$this->assertStringContainsString( "\u{202F}?", $thin );
		$this->assertNotSame( $regular, $thin );
	}

	public function test_flushing_the_store_empties_it(): void {
		$GLOBALS['french_typo_test_options_override'] = array( 'narrow_space' => 1 );
		french_typo_get_options();
		$this->assertNotEmpty( french_typo_cache_store() );

		french_typo_cache_store( true );
		$this->assertSame( array(), french_typo_cache_store() );
	}

	public function test_site_locale_is_read_every_time(): void {
		$GLOBALS['french_typo_test_site_locale'] = 'fr_FR';
		$this->assertSame( 'fr_FR', french_typo_get_current_locale() );

		$GLOBALS['french_typo_test_site_locale'] = 'en_US';
		$this->assertSame( 'en_US', french_typo_get_current_locale() );
	}
}
