<?php
/**
 * REST API setting: post fields served by the REST API follow `apply_to_rest_api`, and are processed once
 * by the display filters (no `rest_prepare_*` reprocessing). Runs in its own process because it defines
 * the REST_REQUEST constant.
 *
 * @package French_Typo
 */

/**
 * @runTestsInSeparateProcesses
 * @preserveGlobalState disabled
 */
class RestOutputTest extends FrenchTypoTestCase {

	public function test_no_rest_prepare_hooks_are_registered(): void {
		$GLOBALS['french_typo_test_hooks'] = array();
		french_typo_hooks();
		$hooks = array_column( $GLOBALS['french_typo_test_hooks'], 'hook' );
		$this->assertContains( 'the_title', $hooks, 'hooks are registered' );
		foreach ( array( 'rest_prepare_post', 'rest_prepare_page', 'rest_prepare_attachment' ) as $hook ) {
			$this->assertNotContains( $hook, $hooks, $hook );
		}
	}

	public function test_outside_a_rest_request_nothing_is_switched_off(): void {
		$GLOBALS['french_typo_test_options_override'] = array( 'apply_to_rest_api' => false );
		$this->assertFalse( french_typo_rest_output_is_off( french_typo_get_options() ) );
	}

	public function test_rest_request_with_the_setting_off_switches_the_display_filters_off(): void {
		define( 'REST_REQUEST', true );
		$GLOBALS['french_typo_test_options_override'] = array( 'apply_to_rest_api' => false );
		$this->assertTrue( french_typo_rest_output_is_off( french_typo_get_options() ) );
	}

	public function test_rest_request_with_the_setting_on_keeps_the_display_filters_on(): void {
		define( 'REST_REQUEST', true );
		$GLOBALS['french_typo_test_options_override'] = array( 'apply_to_rest_api' => true );
		$this->assertFalse( french_typo_rest_output_is_off( french_typo_get_options() ) );
	}
}
