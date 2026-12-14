<?php
/**
 * Language helpers: which locales are offered, which one applies, and whether the rules run for it.
 *
 * @package French_Typo
 */

class LanguageFunctionsTest extends FrenchTypoTestCase {

	public function test_every_locale_is_allowed_when_the_restriction_is_off(): void {
		$options = array( 'language_restriction_mode' => 'off' );
		$this->assertTrue( french_typo_locale_is_allowed( 'en_US', $options ) );
		$this->assertTrue( french_typo_locale_is_allowed( '', $options ) );
	}

	public function test_a_missing_mode_counts_as_off(): void {
		$this->assertTrue( french_typo_locale_is_allowed( 'de_DE', array() ) );
	}

	public function test_auto_mode_allows_french_locales_only(): void {
		$options = array( 'language_restriction_mode' => 'auto_fr' );
		$this->assertTrue( french_typo_locale_is_allowed( 'fr', $options ) );
		$this->assertTrue( french_typo_locale_is_allowed( 'fr_FR', $options ) );
		$this->assertTrue( french_typo_locale_is_allowed( 'fr_CA', $options ) );
		$this->assertFalse( french_typo_locale_is_allowed( 'en_US', $options ) );
		$this->assertFalse( french_typo_locale_is_allowed( 'frisian', $options ) );
	}

	public function test_an_unknown_locale_is_refused_when_a_restriction_is_on(): void {
		$this->assertFalse( french_typo_locale_is_allowed( '', array( 'language_restriction_mode' => 'auto_fr' ) ) );
		$this->assertFalse( french_typo_locale_is_allowed( '', array( 'language_restriction_mode' => 'custom' ) ) );
	}

	public function test_custom_mode_follows_the_chosen_list(): void {
		$options = array(
			'language_restriction_mode'    => 'custom',
			'language_restriction_locales' => array( 'fr_FR', 'en_GB' ),
		);
		$this->assertTrue( french_typo_locale_is_allowed( 'en_GB', $options ) );
		$this->assertFalse( french_typo_locale_is_allowed( 'fr_BE', $options ) );
	}

	public function test_custom_mode_with_a_missing_or_invalid_list_allows_nothing(): void {
		$this->assertFalse( french_typo_locale_is_allowed( 'fr_FR', array( 'language_restriction_mode' => 'custom' ) ) );
		$this->assertFalse(
			french_typo_locale_is_allowed(
				'fr_FR',
				array(
					'language_restriction_mode'    => 'custom',
					'language_restriction_locales' => 'fr_FR',
				)
			)
		);
	}

	public function test_an_unknown_mode_does_not_block_anything(): void {
		$this->assertTrue( french_typo_locale_is_allowed( 'en_US', array( 'language_restriction_mode' => 'something-else' ) ) );
	}

	public function test_known_locales_hold_the_french_ones_the_site_locale_and_the_installed_languages(): void {
		$GLOBALS['french_typo_test_site_locale']         = 'de_DE';
		$GLOBALS['french_typo_test_available_languages'] = array( 'es_ES', 'fr_FR' );

		$known = french_typo_get_known_locales();

		foreach ( array( 'fr_FR', 'fr_BE', 'fr_CA', 'fr_CH', 'fr_LU', 'en_US', 'de_DE', 'es_ES' ) as $locale ) {
			$this->assertContains( $locale, $known );
		}
		$this->assertSame( $known, array_values( array_unique( $known ) ), 'No duplicates.' );
		$this->assertSame( array_keys( $known ), range( 0, count( $known ) - 1 ), 'Indexed from 0.' );
	}

	public function test_the_current_locale_falls_back_to_the_site_locale(): void {
		$GLOBALS['french_typo_test_site_locale'] = 'fr_BE';
		$this->assertSame( 'fr_BE', french_typo_get_current_locale() );
		$this->assertSame( 'fr_BE', french_typo_get_current_locale( 42 ) );
	}
}
