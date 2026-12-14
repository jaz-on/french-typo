<?php
/**
 * Output uses literal characters, not HTML entities: titles also feed plain-text consumers
 * (JSON-LD, rawurlencode() for share links and mailto:, json_encode()).
 *
 * @package French_Typo
 */

class PlainTextConsumersTest extends FrenchTypoTestCase {

	/**
	 * @dataProvider modes
	 */
	public function test_output_survives_plain_text_encoders( int $narrow ): void {
		$GLOBALS['french_typo_test_options_override'] = array( 'narrow_space' => $narrow );
		$out = french_typo_replace( 'Quoi de neuf ? Oui : non ! (c)' );
		$this->assertStringNotContainsString( '&#', $out );
		$this->assertStringNotContainsString( '%26', rawurlencode( $out ) );
		$this->assertStringNotContainsString( '&#', json_encode( $out ) );
	}

	public function modes(): array {
		return array(
			'regular nbsp' => array( 1 ),
			'narrow nbsp'  => array( 2 ),
		);
	}

	public function test_symbols_are_literal_without_any_space_option(): void {
		$GLOBALS['french_typo_test_options_override'] = array( 'narrow_space' => 0 );
		$this->assertSame( "\u{00A9} \u{00AE} \u{2122}", french_typo_replace( '(c) (r) (tm)' ) );
	}
}
