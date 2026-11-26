<?php
/**
 * Admin sermon post edit / add.
 *
 * @package     DRPPSM\SermonEdit
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */

namespace DRPPSM;

use DRPPSM\Interfaces\Executable;
use DRPPSM\Interfaces\Registrable;
use DRPPSM\Traits\ExecutableTrait;

/**
 * Admin sermon post edit / add.
 *
 * @package     DRPPSM\SermonEdit
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */
class SermonEdit implements Executable, Registrable {
	use ExecutableTrait;

	/**
	 * Post type
	 *
	 * @var string
	 * @since 1.0.0
	 */
	protected string $post_type;

	/**
	 * Initialize object.
	 *
	 * @since 1.0.0
	 */
	protected function __construct() {
		$this->post_type = DRPPSM_PT_SERMON;
	}

	/**
	 * Register hooks.
	 *
	 * @return null|bool Returns true as default.
	 * @since 1.0.0
	 */
	public function register(): ?bool {
		if ( ! is_admin() || has_action( 'admin_menu', array( $this, 'remove_meta_boxes' ) ) ) {
			return false;
		}

		add_filter( 'use_block_editor_for_post_type', array( $this, 'use_block_editor' ), 10, 2 );
		add_action( 'cmb2_admin_init', array( $this, 'show_meta_boxes' ) );
		add_action( 'admin_menu', array( $this, 'remove_meta_boxes' ) );

		SermonDetail::exec();
		SermonFiles::exec();
		return true;
	}

	/**
	 * Disable gutenberg editor for this post type.
	 *
	 * @param boolean $current_status Current status.
	 * @param string  $post_type Post type.
	 * @return boolean
	 */
	public function use_block_editor( bool $current_status, string $post_type ): bool {
		$disable = array( $this->post_type, 'wpfc_sermon' );
		if ( in_array( $post_type, $disable, true ) ) {
			return false;
		}

		return (bool) $current_status;
	}

	/**
	 * Display metaboxes.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function show_meta_boxes(): void {
		do_action( Action::SERMON_EDIT_FORM );
	}

	/**
	 * Remove meta boxes.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function remove_meta_boxes(): void {
		include_admin_template();
		remove_meta_box( 'postcustom', $this->post_type, 'normal' );
		remove_meta_box( 'tagsdiv-' . DRPPSM_TAX_SERVICE_TYPE, $this->post_type, 'high' );
		remove_meta_box( 'commentsdiv', $this->post_type, 'normal' );
		remove_meta_box( 'revisionsdiv', $this->post_type, 'normal' );
	}
}
