<?php
/**
 * Ordinal abbreviations follow their own option, independently of the others.
 *
 * @package French_Typo
 */

class OrdinalOptionsTest extends FrenchTypoTestCase {

	public function test_ordinals_are_left_alone_when_the_option_is_off(): void {
		$GLOBALS['french_typo_test_options_override'] = array( 'ordinal_abbreviations' => false );
		$this->assertSame( 'La 3ème fois', french_typo_replace( 'La 3ème fois' ) );
	}

	public function test_ordinals_run_when_they_are_the_only_option_enabled(): void {
		$GLOBALS['french_typo_test_options_override'] = array(
			'narrow_space'          => 0,
			'special_characters'    => 0,
			'ordinal_abbreviations' => true,
		);
		$this->assertSame( 'La 3e fois', french_typo_replace( 'La 3ème fois' ) );
	}

	public function test_superscript_is_off_by_default(): void {
		$this->assertSame( 'La 1re et la 3e fois', french_typo_replace( 'La 1ère et la 3ème fois' ) );
	}

	public function test_superscript_writes_the_endings_as_modifier_letters(): void {
		$GLOBALS['french_typo_test_options_override'] = array( 'ordinal_superscript' => true );
		$this->assertSame(
			"La 1\u{02B3}\u{1D49} et la 3\u{1D49} fois, la n\u{2071}\u{1D49}\u{1D50}\u{1D49}",
			french_typo_replace( 'La 1ère et la 3ème fois, la n-ième' )
		);
	}

	public function test_superscript_keeps_the_upper_case(): void {
		$GLOBALS['french_typo_test_options_override'] = array( 'ordinal_superscript' => true );
		$this->assertSame( "1\u{1D3F}\u{1D31} 3\u{1D31}", french_typo_replace( '1ÈRE 3ÈME' ) );
	}

	public function test_superscript_is_idempotent(): void {
		$GLOBALS['french_typo_test_options_override'] = array( 'ordinal_superscript' => true );
		$once = french_typo_replace( 'La 1ère et la 3ème' );
		$this->assertSame( $once, french_typo_replace( $once ) );
	}

	public function test_superscript_needs_the_ordinal_option(): void {
		$GLOBALS['french_typo_test_options_override'] = array(
			'ordinal_abbreviations' => false,
			'ordinal_superscript'   => true,
		);
		$this->assertSame( 'La 1ère fois', french_typo_replace( 'La 1ère fois' ) );
	}

	public function test_switching_superscript_does_not_serve_a_stale_cache(): void {
		$text = str_repeat( 'La 1ère et la 3ème fois. ', 20 );
		$this->assertStringContainsString( '1re', french_typo_replace( $text ) );
		$GLOBALS['french_typo_test_options_override'] = array( 'ordinal_superscript' => true );
		$this->assertStringContainsString( "1\u{02B3}\u{1D49}", french_typo_replace( $text ) );
	}

	public function test_the_settings_form_saves_the_superscript_choice(): void {
		$on  = french_typo_options_validate( array( 'ordinal_superscript' => '1' ) );
		$off = french_typo_options_validate( array() );
		$this->assertTrue( $on['ordinal_superscript'] );
		$this->assertFalse( $off['ordinal_superscript'] );
	}

	public function test_the_settings_form_shows_the_superscript_checkbox(): void {
		ob_start();
		french_typo_characters();
		$html = ob_get_clean();
		$this->assertStringContainsString( 'french_typo_options[ordinal_superscript]', $html );
	}
}
