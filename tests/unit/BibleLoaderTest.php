<?php
/**
 * Bible loader test.
 *
 * @package     DRPPSM\Tests\BibleLoaderTest
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */

namespace DRPPSM\Tests;

use DRPPSM\Action;
use DRPPSM\BibleLoader;
use DRPPSM\Constants\Bible;
use DRPPSM\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Bible loader test.
 *
 * @package     DRPPSM\Tests\BibleLoaderTest
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */
class BibleLoaderTest extends BaseTest {

	private const TAXONOMY = 'drppsm_test_books';

	private BibleLoader $obj;
	private mixed $pending;

	public function setUp(): void {
		parent::setUp();

		$this->pending = Settings::get( Settings::BIBLE_BOOK_LOAD, false );
		register_taxonomy( self::TAXONOMY, DRPPSM_PT_SERMON );

		$this->obj = BibleLoader::exec();
		$taxonomy  = new \ReflectionProperty( BibleLoader::class, 'tax_bible' );
		$taxonomy->setValue( $this->obj, self::TAXONOMY );
	}

	public function tearDown(): void {
		remove_action( Action::AFTER_POST_SETUP, array( $this->obj, 'run' ) );
		foreach ( get_terms( array( 'taxonomy' => self::TAXONOMY, 'hide_empty' => false, 'fields' => 'ids' ) ) as $term_id ) {
			wp_delete_term( $term_id, self::TAXONOMY );
		}
		unregister_taxonomy( self::TAXONOMY );
		Settings::set( Settings::BIBLE_BOOK_LOAD, $this->pending );

		parent::tearDown();
	}

	public function test_register(): void {
		$this->assertFalse( $this->obj->register() );
	}

	public function test_retries_missing_books_after_a_partial_failure(): void {
		Settings::set( Settings::BIBLE_BOOK_LOAD, true );
		$existing = wp_insert_term( 'Genesis', self::TAXONOMY );
		$this->assertIsArray( $existing );

		$fail_exodus = static function ( $term, string $taxonomy ) {
			if ( self::TAXONOMY === $taxonomy && 'Exodus' === $term ) {
				return new \WP_Error( 'insert_failed', 'Simulated term insert failure.' );
			}
			return $term;
		};
		add_filter( 'pre_insert_term', $fail_exodus, 10, 2 );
		try {
			$this->assertFalse( $this->obj->run() );
			$this->assertTrue( Settings::get( Settings::BIBLE_BOOK_LOAD ) );
			$this->assertNull( term_exists( 'Exodus', self::TAXONOMY ) );
			$this->assertNotEmpty( term_exists( 'Revelation', self::TAXONOMY ) );
		} finally {
			remove_filter( 'pre_insert_term', $fail_exodus, 10 );
		}

		$this->assertTrue( $this->obj->run() );
		$this->assertFalse( Settings::get( Settings::BIBLE_BOOK_LOAD ) );
		$this->assertSame( (int) $existing['term_id'], (int) term_exists( 'Genesis', self::TAXONOMY )['term_id'] );

		$names = get_terms( array( 'taxonomy' => self::TAXONOMY, 'hide_empty' => false, 'fields' => 'names' ) );
		$this->assertEqualsCanonicalizing( Bible::BOOKS, $names );
		$this->assertFalse( $this->obj->run() );
	}
}
