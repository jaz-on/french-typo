<?php
/**
 * Defaults on a fresh install: the rules work at once, with no saved settings.
 *
 * @package French_Typo
 */

class DefaultsTest extends FrenchTypoTestCase {

	protected function setUp(): void {
		parent::setUp();
		// Nothing saved yet: every key falls back to the built-in default.
		$GLOBALS['french_typo_test_options_unset'] = array( 'narrow_space', 'special_characters', 'ordinal_abbreviations', 'ordinal_superscript' );
	}

	public function test_regular_non_breaking_space_is_on_from_the_start(): void {
		$this->assertSame( 'Bonjour' . self::NBSP . ': monde', french_typo_replace( 'Bonjour : monde' ) );
	}

	public function test_a_saved_choice_wins_over_the_default(): void {
		$GLOBALS['french_typo_test_options_unset'] = array();
		$GLOBALS['french_typo_test_options_override'] = array( 'narrow_space' => 2 );
		$this->assertSame( "Bonjour\u{202F}: monde", french_typo_replace( 'Bonjour : monde' ) );

		french_typo_cache_store( true );
		$GLOBALS['french_typo_test_options_override'] = array( 'narrow_space' => false );
		$this->assertSame( 'Bonjour : monde', french_typo_replace( 'Bonjour : monde' ) );
	}

	public function test_a_french_site_starts_on_automatic_language_restriction(): void {
		$GLOBALS['french_typo_test_site_locale'] = 'fr_BE';
		$this->assertSame( 'auto_fr', french_typo_get_options()['language_restriction_mode'] );
	}

	public function test_a_site_in_another_language_starts_unrestricted(): void {
		$GLOBALS['french_typo_test_site_locale'] = 'en_US';
		$this->assertSame( 'off', french_typo_get_options()['language_restriction_mode'] );
	}

	public function test_a_saved_restriction_wins_over_the_default(): void {
		$GLOBALS['french_typo_test_site_locale']      = 'fr_FR';
		$GLOBALS['french_typo_test_options_override'] = array( 'language_restriction_mode' => 'off' );
		$this->assertSame( 'off', french_typo_get_options()['language_restriction_mode'] );
	}
}
