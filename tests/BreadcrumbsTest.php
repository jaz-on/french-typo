<?php
/**
 * Breadcrumb items from the SEO plugins.
 *
 * @package French_Typo
 */

class BreadcrumbsTest extends FrenchTypoTestCase {

	private function items(): array {
		return array(
			array(
				'text'  => 'Accueil : début',
				'title' => 'Vraiment ?',
				'url'   => 'https://example.test/a:b/',
			),
			array( 'text' => 'Sans titre' ),
			array(
				'text'  => 42,
				'title' => null,
			),
		);
	}

	public function test_the_text_and_title_of_each_item_are_typographed(): void {
		$result = french_typo_breadcrumbs( $this->items() );

		$this->assertSame( 'Accueil' . self::NBSP . ': début', $result[0]['text'] );
		$this->assertSame( 'Vraiment' . self::NBSP . '?', $result[0]['title'] );
		$this->assertSame( 'Sans titre', $result[1]['text'] );
	}

	public function test_other_fields_and_non_string_values_are_left_alone(): void {
		$result = french_typo_breadcrumbs( $this->items() );

		$this->assertSame( 'https://example.test/a:b/', $result[0]['url'] );
		$this->assertSame( 42, $result[2]['text'] );
		$this->assertNull( $result[2]['title'] );
	}

	public function test_nothing_changes_when_the_breadcrumb_area_is_off(): void {
		$GLOBALS['french_typo_test_options_override'] = array( 'apply_to_breadcrumbs' => false );

		$this->assertSame( $this->items(), french_typo_breadcrumbs( $this->items() ) );
	}
}
