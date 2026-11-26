<?php
/**
 * Transient test class.
 *
 * @package     DRPPSM\Tests\TransientTest
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */

namespace DRPPSM\Tests;

use DRPPSM\Transient;

/**
 * Transient test class.
 *
 * @package     DRPPSM\Tests\TransientTest
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */
class TransientTest extends BaseTest {

	/**
	 * Transient key.
	 *
	 * @var string
	 * @since 1.0.0
	 */
	private string $key;

	/**
	 * This method is called before each test.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function setUp(): void {
		parent::setUp();
		$this->key = 'drppsm_test';
	}

	/**
	 * This method is called after each test.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function tearDown(): void {
		parent::tearDown();
		Transient::delete( $this->key );
	}

	/**
	 * Test get method.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function test_get() {
		$result = Transient::get( 'favicon' );
		$this->assertFalse( $result );
	}

	/**
	 * Test set method.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function test_set() {
		Transient::delete( $this->key );
		$result = Transient::set( $this->key, 'test', 300 );
		$this->assertTrue( $result );
	}

	/**
	 * Deleting one transient preserves unrelated object cache entries.
	 */
	public function test_delete() {
		$unrelated_key = 'drppsm_test_unrelated_cache_entry';
		wp_cache_set( $unrelated_key, 'keep', 'drppsm_tests' );
		try {
			Transient::set( $this->key, 'remove', 300 );
			$this->assertTrue( Transient::delete( $this->key ) );
			$this->assertFalse( Transient::get( $this->key ) );
			$this->assertSame( 'keep', wp_cache_get( $unrelated_key, 'drppsm_tests' ) );
		} finally {
			wp_cache_delete( $unrelated_key, 'drppsm_tests' );
		}
	}
}
