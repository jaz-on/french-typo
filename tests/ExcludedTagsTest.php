<?php
/**
 * `french_typo_excluded_tags` filter: skipped tags keep their text untouched.
 *
 * @package French_Typo
 */

class ExcludedTagsTest extends FrenchTypoTestCase {

	protected function setUp(): void {
		parent::setUp();
		$GLOBALS['french_typo_test_options_override'] = array( 'narrow_space' => 1 );
	}

	public function test_nothing_is_skipped_by_default(): void {
		$n = self::NBSP;
		$this->assertSame(
			'<h2>Pourquoi' . $n . ': oui' . $n . '?</h2><p>Fin' . $n . '!</p>',
			french_typo_replace( '<h2>Pourquoi : oui ?</h2><p>Fin !</p>' )
		);
	}

	public function test_filter_leaves_h1_to_h6_untouched(): void {
		$n = self::NBSP;
		$GLOBALS['french_typo_test_filter_results']['french_typo_excluded_tags'] = array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' );
		foreach ( array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' ) as $tag ) {
			$this->assertSame(
				'<' . $tag . ' class="wp-block-heading">Pourquoi : oui ?</' . $tag . '><p>Fin' . $n . '!</p>',
				french_typo_replace( '<' . $tag . ' class="wp-block-heading">Pourquoi : oui ?</' . $tag . '><p>Fin !</p>' ),
				$tag
			);
		}
		unset( $GLOBALS['french_typo_test_filter_results']['french_typo_excluded_tags'] );
	}

	public function test_skipped_heading_keeps_nested_markup_and_the_rest_of_the_text(): void {
		$n = self::NBSP;
		$GLOBALS['french_typo_test_filter_results']['french_typo_excluded_tags'] = array( 'h2' );
		$this->assertSame(
			'<p>A' . $n . ': b</p><h2>Titre <em>x : y</em></h2><p>C' . $n . ': d</p>',
			french_typo_replace( '<p>A : b</p><h2>Titre <em>x : y</em></h2><p>C : d</p>' )
		);
		unset( $GLOBALS['french_typo_test_filter_results']['french_typo_excluded_tags'] );
	}

	public function test_unclosed_heading_is_ignored_like_other_raw_tags(): void {
		$n                                            = self::NBSP;
		$GLOBALS['french_typo_test_filter_results']['french_typo_excluded_tags'] = array( 'h2' );
		$this->assertSame(
			'<h2>Titre' . $n . ': x<p>Après' . $n . ': ok</p>',
			french_typo_replace( '<h2>Titre : x<p>Après : ok</p>' )
		);
		unset( $GLOBALS['french_typo_test_filter_results']['french_typo_excluded_tags'] );
	}

	public function test_filter_adds_and_sanitizes_tags(): void {
		$n = self::NBSP;
		$GLOBALS['french_typo_test_filter_results']['french_typo_excluded_tags'] = array( 'FigCaption', 'bad tag', '', 'h2' );
		$this->assertSame(
			'<figcaption>A : b</figcaption><h2>C : d</h2><p>E' . $n . ': f</p>',
			french_typo_replace( '<figcaption>A : b</figcaption><h2>C : d</h2><p>E : f</p>' )
		);
		unset( $GLOBALS['french_typo_test_filter_results']['french_typo_excluded_tags'] );
	}

	public function test_result_is_not_served_from_a_cache_built_without_the_filter(): void {
		$text = '<h2>' . str_repeat( 'Pourquoi : oui ? ', 8 ) . '</h2><p>Fin !</p>';
		$with = french_typo_replace( $text );
		$GLOBALS['french_typo_test_filter_results']['french_typo_excluded_tags'] = array( 'h2' );
		$this->assertNotSame( $with, french_typo_replace( $text ) );
		unset( $GLOBALS['french_typo_test_filter_results']['french_typo_excluded_tags'] );
	}
}
