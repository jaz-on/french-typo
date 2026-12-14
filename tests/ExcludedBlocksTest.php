<?php
/**
 * Excluded blocks and the excluded tags / blocks fields of the settings.
 *
 * @package French_Typo
 */

class ExcludedBlocksTest extends FrenchTypoTestCase {

	private const OPEN  = '<!--french-typo-skip-->';
	private const CLOSE = '<!--/french-typo-skip-->';

	protected function setUp(): void {
		parent::setUp();
		$GLOBALS['french_typo_test_options_override'] = array( 'narrow_space' => 1 );
	}

	public function test_no_block_is_excluded_by_default(): void {
		$this->assertSame( array(), french_typo_get_excluded_blocks() );
		$this->assertSame( '<p>Fin</p>', french_typo_render_block( '<p>Fin</p>', array( 'blockName' => 'core/paragraph' ) ) );
	}

	public function test_settings_list_is_read_and_cleaned(): void {
		$GLOBALS['french_typo_test_options_override']['excluded_blocks'] = 'Kadence/TableOfContents, core/code  not a block, core/';
		$this->assertSame( array( 'kadence/tableofcontents', 'core/code' ), french_typo_get_excluded_blocks() );
	}

	public function test_filter_adds_blocks_and_drops_invalid_names(): void {
		$GLOBALS['french_typo_test_filter_results']['french_typo_excluded_blocks'] = array( 'core/heading', 'nope', 'core/code' );
		$this->assertSame( array( 'core/heading', 'core/code' ), french_typo_get_excluded_blocks() );
	}

	public function test_render_block_wraps_only_excluded_blocks(): void {
		$GLOBALS['french_typo_test_options_override']['excluded_blocks'] = 'core/heading';
		$this->assertSame(
			self::OPEN . '<h2>Titre</h2>' . self::CLOSE,
			french_typo_render_block( '<h2>Titre</h2>', array( 'blockName' => 'core/heading' ) )
		);
		$this->assertSame( '<p>x</p>', french_typo_render_block( '<p>x</p>', array( 'blockName' => 'core/paragraph' ) ) );
		$this->assertSame( '', french_typo_render_block( '', array( 'blockName' => 'core/heading' ) ) );
		$this->assertSame( 'texte', french_typo_render_block( 'texte', array( 'blockName' => null ) ) );
	}

	public function test_excluded_block_output_is_left_untouched_and_markers_are_removed(): void {
		$n = self::NBSP;
		$html = '<p>A : b</p>' . self::OPEN . '<h2>Pourquoi : oui ?</h2><nav>Sommaire : x</nav>' . self::CLOSE . '<p>C : d</p>';
		$this->assertSame(
			'<p>A' . $n . ': b</p><h2>Pourquoi : oui ?</h2><nav>Sommaire : x</nav><p>C' . $n . ': d</p>',
			french_typo_replace( $html )
		);
	}

	public function test_two_excluded_blocks_in_a_row_do_not_swallow_the_text_between(): void {
		$n = self::NBSP;
		$html = self::OPEN . '<p>a : b</p>' . self::CLOSE . '<p>c : d</p>' . self::OPEN . '<p>e : f</p>' . self::CLOSE;
		$this->assertSame(
			'<p>a : b</p><p>c' . $n . ': d</p><p>e : f</p>',
			french_typo_replace( $html )
		);
	}

	public function test_an_unclosed_marker_does_not_silence_the_rest(): void {
		$n = self::NBSP;
		$this->assertSame(
			'<p>a' . $n . ': b</p>',
			french_typo_replace( self::OPEN . '<p>a : b</p>' )
		);
	}

	public function test_nested_excluded_blocks_stay_untouched_and_the_text_after_them_is_processed(): void {
		$n    = self::NBSP;
		$html = self::OPEN . '<div>a : b' . self::OPEN . '<p>c : d</p>' . self::CLOSE . 'e : f</div>' . self::CLOSE . '<p>g : h</p>';
		$this->assertSame(
			'<div>a : b<p>c : d</p>e : f</div><p>g' . $n . ': h</p>',
			french_typo_replace( $html )
		);
	}

	public function test_excluded_block_inside_a_raw_zone_is_handled(): void {
		$n = self::NBSP;
		$this->assertSame(
			'<pre>a : b' . '</pre><p>c' . $n . ': d</p>',
			french_typo_replace( '<pre>a : b' . self::OPEN . '</pre><p>c : d</p>' )
		);
	}

	public function test_strip_filter_removes_the_markers_when_typography_did_not_run(): void {
		$this->assertSame( '<p>a : b</p>', french_typo_strip_skip_markers( self::OPEN . '<p>a : b</p>' . self::CLOSE ) );
		$this->assertSame( '<p>a : b</p>', french_typo_strip_skip_markers( '<p>a : b</p>' ) );
	}

	public function test_markers_are_removed_even_when_typography_is_off(): void {
		$GLOBALS['french_typo_test_options_override'] = array(
			'narrow_space'       => 0,
			'special_characters' => false,
		);
		$out = french_typo_strip_skip_markers( french_typo_replace( self::OPEN . '<p>a : b</p>' . self::CLOSE ) );
		$this->assertStringNotContainsString( 'french-typo-skip', $out );
	}

	public function test_tags_setting_is_used_and_the_filter_sees_it(): void {
		$n = self::NBSP;
		$GLOBALS['french_typo_test_options_override']['excluded_tags'] = 'H2, kbd';
		$this->assertSame( array( 'h2', 'kbd' ), french_typo_get_excluded_tags() );
		$this->assertSame(
			'<h2>Titre : x</h2><p>Fin' . $n . '!</p>',
			french_typo_replace( '<h2>Titre : x</h2><p>Fin !</p>' )
		);
	}

	public function test_validate_keeps_clean_lists_and_drops_the_rest(): void {
		$out = french_typo_options_validate(
			array(
				'excluded_tags'   => 'H2, kbd, <b>, h2, 9x',
				'excluded_blocks' => 'Kadence/TableOfContents, core/code, nonsense',
			)
		);
		$this->assertSame( 'h2, kbd', $out['excluded_tags'] );
		$this->assertSame( 'kadence/tableofcontents, core/code', $out['excluded_blocks'] );

		$out = french_typo_options_validate( array( 'excluded_tags' => array( 'h2' ), 'excluded_blocks' => 7 ) );
		$this->assertSame( '', $out['excluded_tags'] );
		$this->assertSame( '', $out['excluded_blocks'] );
	}
}
