<?php
/**
 * Admin menu.
 *
 * @package     DRPPSM
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */

namespace DRPPSM\Admin;

use DRPPSM\Constants\Caps;
use DRPPSM\Interfaces\Executable;
use DRPPSM\Interfaces\Registrable;
use DRPPSM\Traits\ExecutableTrait;

/**
 * Admin menu.
 *
 * @package     DRPPSM
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */
class AdminMenu implements Executable, Registrable {
	use ExecutableTrait;

	/**
	 * Register hooks.
	 *
	 * @return boolean|null
	 * @since 1.0.0
	 */
	public function register(): ?bool {

		// @codeCoverageIgnoreStart
		if ( ! is_admin() || has_action( 'admin_menu', array( $this, 'fix_title' ) ) ) {
			return false;
		}
		// @codeCoverageIgnoreEnd

		add_action( 'admin_menu', array( $this, 'fix_title' ), 100 );
		add_action( 'admin_menu', array( $this, 'add_import_export' ), 110 );
		add_action( 'admin_menu', array( $this, 'about' ), 111 );
		return true;
	}

	/**
	 * Change submenu item name to All Sermons.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function fix_title(): void {
		global $submenu;

		if ( ! isset( $submenu[ 'edit.php?post_type=' . DRPPSM_PT_SERMON ] ) ) {
			return;
		}

		foreach ( $submenu[ 'edit.php?post_type=' . DRPPSM_PT_SERMON ] as &$sermon_item ) {
			if ( 'edit.php?post_type=' . DRPPSM_PT_SERMON === $sermon_item[2] ) {
				$sermon_item[0] = __( 'All Sermons', 'sermon-beacon' );
				return;
			}
		}
	}

	/**
	 * Add about submenu.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function about(): void {
		add_submenu_page(
			'edit.php?post_type=' . DRPPSM_PT_SERMON,
			DRPPSM_TITLE . ' ' . __( 'About', 'sermon-beacon' ),
			__( 'About', 'sermon-beacon' ),
			Caps::MANAGE_SETTINGS,
			'psm-about',
			array( $this, 'load_about' ),
			0
		);
	}

	/**
	 * Add import / export submenu.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function add_import_export(): void {
		add_submenu_page(
			'edit.php?post_type=' . DRPPSM_PT_SERMON,
			DRPPSM_TITLE . ' ' . __( 'Import / Export', 'sermon-beacon' ),
			__( 'Import/Export', 'sermon-beacon' ),
			Caps::MANAGE_SETTINGS,
			'psm-import-export',
			array( $this, 'load_import_export' )
		);
	}

	/**
	 * Load import / export page.
	 *
	 * @return void
	 * @since 1.0.0
	 *
	 * @todo Finish implementing.
	 */
	public function load_import_export() {
	}

	/**
	 * Load about page.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function load_about(): void {
		$plugin_data = get_plugin_data( DRPPSM_FILE, false, false );
		?>
		<div class="wrap">
			<h1><?php echo esc_html( DRPPSM_TITLE ); ?></h1>
			<div class="drppsm-about-author">
				<img class="drppsm-about-author-photo" src="<?php echo esc_url( DRPPSM_URL . 'assets/images/author-daryl-peterson.png' ); ?>" width="110" height="110" alt="">
				<div>
					<p>
						<?php echo esc_html( $plugin_data['Author'] ); ?><br>
						<?php
						/* translators: %s: Plugin version number. */
						printf( esc_html__( 'Version %s', 'sermon-beacon' ), esc_html( DRPPSM_VER ) );
						?>
					</p>
					<p>
						<a class="button" href="<?php echo esc_url( 'https://www.buymeacoffee.com/daryl.peterson' ); ?>">
							<?php esc_html_e( 'Buy Me a Coffee', 'sermon-beacon' ); ?>
						</a>
					</p>
				</div>
			</div>
		</div>
		<?php
	}
}
