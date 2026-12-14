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

	public function test_superscript_is_on_by_default_like_the_other_rules(): void {
		// A saved option set that never mentions the key gets the default.
		$GLOBALS['french_typo_test_options_unset'] = array( 'ordinal_superscript' );
		$this->assertSame( "La 1\u{02B3}\u{1D49} et la 3\u{1D49} fois", french_typo_replace( 'La 1ère et la 3ème fois' ) );
	}

	public function test_superscript_can_be_switched_off(): void {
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

	/**
	 * @return array<string, array{0: string, 1: string}>
	 */
	public function superscript_forms(): array {
		$e = "\u{1D49}";
		$r = "\u{02B3}";
		$s = "\u{02E2}";
		return array(
			'typed 1re'            => array( 'La 1re fois', "La 1{$r}{$e} fois" ),
			'typed 1er'            => array( 'Le 1er jour', "Le 1{$e}{$r} jour" ),
			'typed plural 1res'    => array( 'Les 1res', "Les 1{$r}{$e}{$s}" ),
			'typed 2e'             => array( 'La 2e place', "La 2{$e} place" ),
			'typed plural 3es'     => array( 'Les 3es', "Les 3{$e}{$s}" ),
			'two digits'           => array( 'Le 21e siècle', "Le 21{$e} siècle" ),
			'three digits'         => array( 'La 100e', "La 100{$e}" ),
			'typed nième'          => array( 'La nième fois', "La n\u{2071}{$e}\u{1D50}{$e} fois" ),
			'1e is left alone'     => array( 'Un 1e raté', 'Un 1e raté' ),
			'scientific notation'  => array( 'Vaut 5e-3 ou 2e3 ou 1e5', 'Vaut 5e-3 ou 2e3 ou 1e5' ),
			'hex and identifiers'  => array( 'Couleur #2e2e2e, 0x4e, abc3e', 'Couleur #2e2e2e, 0x4e, abc3e' ),
			'above 999 and 3e4'    => array( 'Le 1000e et le 3e4', 'Le 1000e et le 3e4' ),
			'english ordinals'     => array( 'The 1st and 2nd', 'The 1st and 2nd' ),
		);
	}

	/**
	 * @dataProvider superscript_forms
	 */
	public function test_superscript_covers_the_forms_typed_directly( string $input, string $expected ): void {
		$GLOBALS['french_typo_test_options_override'] = array( 'ordinal_superscript' => true );
		$this->assertSame( $expected, french_typo_replace( $input ) );
	}

	public function test_typed_forms_stay_plain_when_superscript_is_off(): void {
		$this->assertSame( 'La 1re, le 1er, la 2e, les 3es', french_typo_replace( 'La 1re, le 1er, la 2e, les 3es' ) );
	}
}
