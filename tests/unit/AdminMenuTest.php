<?php
/**
 * Admin menu test.
 *
 * @package     DRPPSM\Tests\AdminMenuTest
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */

namespace DRPPSM\Tests;

use DRPPSM\Admin\AdminMenu;

defined( 'ABSPATH' ) || exit;

/**
 * Admin menu test.
 *
 * @package     DRPPSM\Tests\AdminMenuTest
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */
class AdminMenuTest extends BaseTest {

	private AdminMenu $obj;

	protected function setUp(): void {
		parent::setUp();
		$this->set_admin();
		$this->obj = AdminMenu::exec();
	}

	/**
	 * Test register.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function test_register(): void {
		$result = $this->obj->register();
		$this->assertIsBool( $result );

		$result = $this->obj->register();
		$this->assertFalse( $result );
	}

	/**
	 * Test fix title.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function test_fix_title(): void {

		do_action( 'admin_menu' );
		$this->obj->fix_title();
		$this->assertTrue( true );
	}

	/**
	 * Test load import export.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function test_load_import_export(): void {
		$this->obj->load_import_export();
		$this->assertTrue( true );
	}

	/**
	 * Test about.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function test_about(): void {
		ob_start();
		try {
			$this->obj->load_about();
		} finally {
			$html = ob_get_clean();
		}

		$this->assertStringContainsString( 'src="' . esc_url( DRPPSM_URL . 'assets/images/author-daryl-peterson.png' ) . '"', $html );
		$this->assertStringContainsString( 'Daryl Peterson', $html );
		$this->assertStringContainsString( 'Version ' . DRPPSM_VER, $html );
		$this->assertStringContainsString( 'href="https://www.buymeacoffee.com/daryl.peterson"', $html );
	}

	public function test_about_is_first_in_the_sermons_submenu(): void {
		global $submenu;

		$parent   = 'edit.php?post_type=' . DRPPSM_PT_SERMON;
		$original = $submenu;
		try {
			$submenu[ $parent ] = array(
				array( 'All Sermons', 'edit_posts', $parent ),
			);
			$this->obj->about();

			$this->assertSame( 'psm-about', $submenu[ $parent ][0][2] );
			$this->assertSame( $parent, $submenu[ $parent ][1][2] );
		} finally {
			$submenu = $original;
		}
	}
}
