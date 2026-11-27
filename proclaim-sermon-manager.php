<?php
/**
 * Manage Sermons with ease.
 *
 * @package     DRPSM\Proclaim Sermon Manager
 * @category
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-2.0.html
 * @since       1.0.0
 *
 * ----------------------------------------------------------------------------
 *
 * @wordpress-plugin
 * Plugin Name:         Proclaim Sermon Manager
 * Plugin URI:          https://github.com/daryl-peterson/proclaim-sermon-manager
 * Description:         Publish sermon recordings and notes, and organize them by series, preacher, Bible book, topic, or service type.
 * Version:             1.0.0
 * Author:              Daryl Peterson
 * License:             GPL-2.0-or-later
 * License URI:         https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:         proclaim-sermon-manager
 * Domain Path:         /languages
 * Requires PHP:        8.3
 * Requires at least:   6.4
 * ----------------------------------------------------------------------------
 *
 */

namespace DRPPSM;

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'WPINC' ) ) {
	exit;
}


define( 'DRPPSM_MIN_PHP', '8.3.0' );
if ( version_compare( PHP_VERSION, DRPPSM_MIN_PHP, '<' ) ) {
	return;
}

define( 'DRPPSM_VENDOR_PATH', is_file( __DIR__ . '/vendor/autoload.php' ) ? __DIR__ . '/vendor/' : __DIR__ . '/lib/' );
require_once DRPPSM_VENDOR_PATH . 'autoload.php';
require_once DRPPSM_VENDOR_PATH . 'cmb2/cmb2/init.php';

$ds = DIRECTORY_SEPARATOR;
define( 'DRPPSM_FILE', __FILE__ );
define( 'DRPPSM_PATH', dirname( DRPPSM_FILE ) . $ds );
define( 'DRPPSM_BASENAME', plugin_basename( __FILE__ ) );
define( 'DRPPSM_URL', plugin_dir_url( __FILE__ ) );

/*
define(
	'DRPPSM_TITLE',
	__( 'Proclaim Sermon Manager', 'drppsm' )
);
*/
define( 'DRPPSM_TITLE', 'Proclaim Sermon Manager' );
define( 'DRPPSM_MIN_WP', '6.4.0' );
define( 'DRPPSM_VER', '1.0.0' );
define( 'DRPSM_KEY_PREFIX', 'drppsm' );
define( 'DRPSM_DOMAIN', 'proclaim-sermon-manager' );
define( 'DRPPSM_PLUGIN', 'drppsm_plugin' );

const FILE     = __FILE__;
const NS       = __NAMESPACE__;
const LOG_FILE = 'drppsm';

try {
	app()->plugin();
} catch ( \Throwable $th ) {
	FatalError::set( $th );
}
