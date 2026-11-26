<?php
/**
 * Sermon detail test.
 *
 * @package     Proclaim Sermon Manager
 * @subpackage  DRPPSM\Tests\SermonDetailTest
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */

namespace DRPPSM\Tests;

use DRPPSM\SermonDetail;

/**
 * Sermon detail test.
 *
 * @package     Proclaim Sermon Manager
 * @subpackage  DRPPSM\Tests\SermonDetailTest
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */
class SermonDetailTest extends BaseTest {

	private SermonDetail $obj;

	/**
	 * This method is called before each test.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function setUp(): void {
		parent::setUp();
		$this->obj = SermonDetail::exec();
	}

	/**
	 * Test register method.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function test_register() {
		$result = $this->obj->register();
		$this->assertIsBool( $result );

		$result = $this->obj->register();
		$this->assertFalse( $result );
	}

	/**
	 * Test get method.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function test_get() {
		$this->assertNotNull( $this->obj );
		$this->assertInstanceOf( SermonDetail::class, $this->obj );
	}

	/**
	 * Test show method.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function test_show() {
		$result = $this->obj->show();
		$this->assertIsBool( $result );
		$this->assertTrue( $result );
	}

	/**
	 * Test save method.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function test_save() {
		$this->obj->show();

		// Test invalid post type.
		$page = $this->get_page();
		$cmb  = $this->get_property( $this->obj, 'cmb' );

		$result = $this->obj->save( $page->ID, array(), $cmb );
		$this->assertIsBool( $result );
		$this->assertFalse( $result );

		$sermon_id = wp_insert_post(
			array(
				'post_type'   => DRPPSM_PT_SERMON,
				'post_status' => 'draft',
				'post_title'  => 'Sermon detail save test',
			),
			true
		);
		$this->assertIsInt( $sermon_id );

		global $post;
		$original_post = $post;
		try {
			$post = get_post( $sermon_id );
			$this->obj->show();
			$this->assertTrue( $this->obj->save( $sermon_id, array(), $cmb ) );
		} finally {
			$post = $original_post;
			wp_delete_post( $sermon_id, true );
		}
	}
}
