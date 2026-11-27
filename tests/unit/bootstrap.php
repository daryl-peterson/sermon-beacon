<?php
/**
 * PHPUnit bootstrap
 *
 * @package
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */

use DRPPSM\Tests\Cleanup;

$wp_directory = getenv( 'PSM_TEST_WP_PATH' );
$wp_load      = $wp_directory ? rtrim( $wp_directory, '/\\' ) . '/wp-load.php' : '';
if ( ! is_file( $wp_load ) ) {
	throw new RuntimeException( 'Set PSM_TEST_WP_PATH to the root of a disposable WordPress installation.' );
}

define( 'PHPUNIT_TESTING', true );
require_once $wp_load;

$plugin_file = dirname( __DIR__, 2 ) . '/proclaim-sermon-manager.php';
if ( ! defined( 'DRPPSM_FILE' ) || realpath( DRPPSM_FILE ) !== realpath( $plugin_file ) ) {
	throw new RuntimeException( 'Activate this checkout of Proclaim Sermon Manager on the test WordPress installation.' );
}

DRPPSM\include_admin_plugin();
require_once DRPPSM_VENDOR_PATH . 'cmb2/cmb2/includes/helper-functions.php';

register_shutdown_function( array( Cleanup::class, 'run' ) );

require_once __DIR__ . '/fixtures.php';
DRPPSM\Tests\seed_fixtures();
