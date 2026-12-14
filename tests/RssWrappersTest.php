<?php
/**
 * RSS filters: each one needs the feed setting and the setting of the content it carries.
 *
 * @package French_Typo
 */

class RssWrappersTest extends FrenchTypoTestCase {

	private const INPUT = 'Bonjour : monde';

	/**
	 * Wrapper function, content setting.
	 *
	 * @return array<string, array{string, string}>
	 */
	public function wrappers(): array {
		return array(
			'title'   => array( 'french_typo_replace_rss_title', 'apply_to_titles' ),
			'content' => array( 'french_typo_replace_rss_content', 'apply_to_content' ),
			'excerpt' => array( 'french_typo_replace_rss_excerpt', 'apply_to_excerpts' ),
			'comment' => array( 'french_typo_replace_rss_comment', 'apply_to_comments' ),
		);
	}

	/**
	 * @dataProvider wrappers
	 */
	public function test_typography_runs_when_the_feed_and_the_content_settings_are_on( string $fn, string $setting ): void {
		$GLOBALS['french_typo_test_options_override'] = array(
			'apply_to_rss' => true,
			$setting       => true,
		);
		$this->assertSame( 'Bonjour' . self::NBSP . ': monde', $fn( self::INPUT ) );
	}

	/**
	 * @dataProvider wrappers
	 */
	public function test_nothing_runs_when_the_feed_setting_is_off( string $fn, string $setting ): void {
		$GLOBALS['french_typo_test_options_override'] = array(
			'apply_to_rss' => false,
			$setting       => true,
		);
		$this->assertSame( self::INPUT, $fn( self::INPUT ) );
	}

	/**
	 * @dataProvider wrappers
	 */
	public function test_nothing_runs_when_the_content_setting_is_off( string $fn, string $setting ): void {
		$GLOBALS['french_typo_test_options_override'] = array(
			'apply_to_rss' => true,
			$setting       => false,
		);
		$this->assertSame( self::INPUT, $fn( self::INPUT ) );
	}
}
