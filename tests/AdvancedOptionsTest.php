<?php
/**
 * The advanced-options toggle is named by its visible text only (WCAG 2.5.3).
 *
 * @package French_Typo
 */

// Output helpers used by the settings field renderers, stubbed only for this test file.
if ( ! function_exists( 'esc_html_e' ) ) {
	function esc_html_e( $text ) { // phpcs:ignore
		echo htmlspecialchars( $text, ENT_QUOTES );
	}
}
if ( ! function_exists( 'checked' ) ) {
	function checked( $checked, $current = true, $display = true ) { // phpcs:ignore
		$result = ( (string) $checked === (string) $current ) ? " checked='checked'" : '';
		if ( $display ) {
			echo $result; // phpcs:ignore
		}
		return $result;
	}
}

foreach ( array( '__', 'esc_html', 'esc_attr' ) as $french_typo_stub ) {
	if ( ! function_exists( $french_typo_stub ) ) {
		eval( 'function ' . $french_typo_stub . '( $text ) { return htmlspecialchars( $text, ENT_QUOTES ); }' ); // phpcs:ignore
	}
}
if ( ! function_exists( 'wp_kses_post' ) ) {
	function wp_kses_post( $html ) { // phpcs:ignore
		return $html;
	}
}
if ( ! function_exists( 'wp_sprintf_l' ) ) {
	function wp_sprintf_l( $pattern, $args ) { // phpcs:ignore
		return implode( ', ', $args );
	}
}

class AdvancedOptionsTest extends FrenchTypoTestCase {

	private function render(): string {
		ob_start();
		french_typo_advanced();
		return (string) ob_get_clean();
	}

	public function test_summary_has_no_aria_label_and_keeps_its_visible_text(): void {
		$html = $this->render();
		$this->assertSame( 1, preg_match( '#<summary\b([^>]*)>(.*?)</summary>#s', $html, $m ), 'summary is rendered' );
		$this->assertStringNotContainsString( 'aria-label', $m[1] );
		$this->assertStringContainsString( 'Show advanced options', $m[2] );
	}

	public function test_exclusion_fields_have_labels_and_show_the_saved_values(): void {
		$GLOBALS['french_typo_test_options_override'] = array(
			'excluded_tags'   => 'h2, kbd',
			'excluded_blocks' => 'core/code',
		);
		$html = $this->render();
		foreach ( array( 'excluded-tags' => 'h2, kbd', 'excluded-blocks' => 'core/code' ) as $slug => $value ) {
			$this->assertStringContainsString( '<label for="french-typo-' . $slug . '">', $html );
			$this->assertMatchesRegularExpression( '#<input type="text"[^>]*id="french-typo-' . $slug . '"[^>]*value="' . preg_quote( $value, '#' ) . '"#', $html );
		}
	}
}
