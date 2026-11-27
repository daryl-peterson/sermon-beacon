<?php
/**
 * General settings.
 *
 * @package     DRPPSM\SPGeneral
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */

namespace DRPPSM\Admin;

use Automattic\Jetpack\Forms\ContactForm\Admin;
use CMB2;
use DRPPSM\Action;
use DRPPSM\Admin\AdminSettings;
use DRPPSM\Interfaces\Executable;
use DRPPSM\Interfaces\Registrable;
use DRPPSM\Settings;
use DRPPSM\Traits\ExecutableTrait;

/**
 * General settings.
 *
 * @package     DRPPSM\SPGeneral
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */
class GeneralSettings extends BaseSettings implements Executable, Registrable {
	use ExecutableTrait;

	/**
	 * Key used in storing options.
	 *
	 * @var string
	 */
	public string $option_key = Settings::OPTION_KEY_GENERAL;



	/**
	 * Register hooks.
	 *
	 * @return boolean|null Always true.
	 * @since 1.0.0
	 */
	public function register(): ?bool {
		$object_type = 'options-page';
		$id          = $this->option_key;

		if ( ! is_admin() || has_action( Action::SETTINGS_REGISTER_FORM, array( $this, 'register_metaboxes' ) ) ) {
			return false;
		}

		add_action( Action::SETTINGS_REGISTER_FORM, array( $this, 'register_metaboxes' ) );
		add_action( "cmb2_save_{$object_type}_fields_{$id}", array( $this, 'check' ), 10, 3 );
		return true;
	}

	/**
	 * Check if rewrite rules need to be flushed after cmb save
	 *
	 * @param string     $object_id CMB object id.
	 * @param null|array $updated Updated flash.
	 * @param CMB2       $cmb CMB2 object.
	 * @return void
	 * @since 1.0.0
	 */
	public function check( string $object_id, null|array $updated, CMB2 $cmb ) {

		$check = array(
			Settings::PREACHER_SINGULAR,
			Settings::PREACHER_PLURAL,
			Settings::SERIES_SINGULAR,
			Settings::SERIES_PLURAL,
			Settings::SERVICE_TYPE_SINGULAR,
			Settings::SERVICE_TYPE_PLURAL,
		);

		foreach ( $check as $value ) {

			if ( in_array( $value, $updated, true ) ) {
				do_action( Action::REWRITE_FLUSH );
				break;
			}
		}
	}

	/**
	 * Register metaboxes.
	 *
	 * @param callable $display_cb Callback to display on form.
	 * @return void
	 * @since 1.0.0
	 */
	public function register_metaboxes( callable $display_cb ): void {

		$menu_title = 'Settings';
		$title      = 'Proclaim Sermon Manager Settings';

		/**
		 * Registers main options page menu item and form.
		 */
		$args = array(
			'id'           => $this->option_key,
			'title'        => $title,
			'menu_title'   => $menu_title,
			'object_types' => array( 'options-page' ),
			'option_key'   => $this->option_key,
			'parent_slug'  => AdminSettings::SLUG,
			'tab_group'    => AdminSettings::TAB_GROUP,
			'tab_title'    => 'General',
			'display_cb'   => $display_cb,
		);

		$cmb = new_cmb2_box( $args );
		$this->add_player( $cmb );

		$this->add_menu_icon( $cmb );
		$this->add_sermon_comments( $cmb );

		// Preacher labels.
		$this->preacher_single( $cmb );
		$this->preacher_plural( $cmb );

		// Series labels.
		$this->series_single( $cmb );
		$this->series_plural( $cmb );

		// Service type labels.
		$this->service_type_singular( $cmb );
		$this->service_type_plural( $cmb );
	}

	/**
	 * Add audio / video player selection
	 *
	 * @param CMB2 $cmb CMB2 object.
	 * @return void
	 * @since 1.0.0
	 */
	private function add_player( CMB2 $cmb ): void {
		$desc = 'Select which player to use for playing Sermons.';
		$cmb->add_field(
			array(
				'id'               => Settings::PLAYER,
				'name'             => 'Audio & Video Player',
				'type'             => 'select',
				'show_option_none' => true,
				'options'          => array(
					'plyr'         => 'Plyr',
					'mediaelement' => 'Mediaelement',
					'WordPress'    => 'Old WordPress player',
					'none'         => 'Browser HTML5',
				),
				'after_row'        => $this->description( $desc ),
				'before_row'       => function () {
					$this->add_section( 'General Settings' );
				},
			)
		);
	}

	/**
	 * Add menu icon.
	 *
	 * @param CMB2 $cmb CMB2 Object.
	 * @return void
	 * @since 1.0.0
	 */
	private function add_menu_icon( CMB2 $cmb ): void {
		$desc = __( 'Allows for changing the admin menu icon.', 'proclaim-sermon-manager' );
		$cmb->add_field(
			array(
				'id'               => Settings::MENU_ICON,
				'name'             => AdminMsg::player_name(),
				'type'             => 'select',
				'show_option_none' => true,
				'options'          => array(
					'dashicons-drppsm-bible'       => __( 'Bible', 'proclaim-sermon-manager' ),
					'dashicons-drppsm-bible-alt'   => __( 'Bible Alt', 'proclaim-sermon-manager' ),
					'dashicons-drppsm-church'      => __( 'Church', 'proclaim-sermon-manager' ),
					'dashicons-drppsm-church-alt'  => __( 'Church', 'proclaim-sermon-manager' ),
					'dashicons-drppsm-cross'       => __( 'Cross', 'proclaim-sermon-manager' ),
					'dashicons-drppsm-alt'         => __( 'Cross Alt', 'proclaim-sermon-manager' ),
					'dashicons-drppsm-fish'        => __( 'Fish', 'proclaim-sermon-manager' ),
					'dashicons-drppsm-fish-alt'    => __( 'Fish Alt', 'proclaim-sermon-manager' ),
					'dashicons-drppsm-megaphone'   => __( 'Megaphone', 'proclaim-sermon-manager' ),
					'dashicons-drppsm-pulpit'      => __( 'Pulpit', 'proclaim-sermon-manager' ),
					'dashicons-drppsm-pulpit-alt'  => __( 'Pulpit Alt', 'proclaim-sermon-manager' ),
					'dashicons-drppsm-sermon'      => __( 'Sermon', 'proclaim-sermon-manager' ),
					'dashicons-drppsm-sermon-inv'  => __( 'Sermon Alt', 'proclaim-sermon-manager' ),
					'dashicons-drppsm-holy-spirit' => __( 'Holy Spirit', 'proclaim-sermon-manager' ),
				),
				'after_row'        => $this->description( $desc ),
			)
		);
	}



	/**
	 * Add sermon comments field.
	 *
	 * @param CMB2 $cmb  CMB2 Object.
	 * @return void
	 * @since 1.0.0
	 */
	private function add_sermon_comments( CMB2 $cmb ): void {
		$cmb->add_field(
			array(
				'id'   => Settings::COMMENTS,
				'name' => __( 'Allow Comments', 'proclaim-sermon-manager' ),
				'type' => 'checkbox',
			)
		);
	}

	/**
	 * Service type singular label.
	 *
	 * @param CMB2 $cmb CMB2 object.
	 * @return void
	 * @since 1.0.0
	 */
	private function service_type_singular( CMB2 $cmb ) {
		$s1 = '<code>' . __( '/service-type/morning', 'proclaim-sermon-manager' ) . '</code>';
		$s2 = '<code>' . __( '/congregation/morning', 'proclaim-sermon-manager' ) . '</code>';

		$desc  = AdminMsg::label_single() . '<br>';
		$desc .= wp_sprintf(
			// translators: %1$s Default service type slug/path. Effectively <code>/service-type/morning</code>.
			// translators: %2$s Example congregation slug/path. Effectively <code>/congreation/morning</code>.
			__( 'Changing "Service Type" to "Congregation" would result in %1$s becoming %2$s.', 'proclaim-sermon-manager' ),
			$s1,
			$s2
		);
		$desc .= '<br>' . AdminMsg::slug_note();

		$cmb->add_field(
			array(
				'id'         => Settings::SERVICE_TYPE_SINGULAR,
				'name'       => __( 'Singular Label', 'proclaim-sermon-manager' ),
				'type'       => 'text',
				'after_row'  => $this->description( $desc ),
				'before_row' => function () {
					$this->add_section( __( 'Service Type Labels', 'proclaim-sermon-manager' ) );
				},
			)
		);
	}

	/**
	 * Service type plural label.
	 *
	 * @param CMB2 $cmb CMB2 object.
	 * @return void
	 * @since 1.0.0
	 */
	private function service_type_plural( CMB2 $cmb ) {
		$s1 = '<code>' . __( '/service-types/', 'proclaim-sermon-manager' ) . '</code>';
		$s2 = '<code>' . __( '/congregations/', 'proclaim-sermon-manager' ) . '</code>';

		$desc  = AdminMsg::label_plural() . '<br>';
		$desc .= wp_sprintf(
			// translators: %1$s Default service types slug/path. Effectively <code>/service-types/</code>.
			// translators: %2$s Example congregations slug/path. Effectively <code>/congreations/</code>.
			__( 'Changing "Service Types" to "Congregations" would result in %1$s becoming %2$s.', 'proclaim-sermon-manager' ),
			$s1,
			$s2
		);
		$desc .= '<br>' . AdminMsg::slug_note();

		$cmb->add_field(
			array(
				'id'        => Settings::SERVICE_TYPE_PLURAL,
				'name'      => __( 'Plural Label', 'proclaim-sermon-manager' ),
				'type'      => 'text',
				'after_row' => $this->description( $desc ),
			)
		);
	}

	/**
	 * Series singular field.
	 * - Allows to give alias to the series taxonomy.
	 *
	 * @param CMB2 $cmb CMB2 object.
	 * @return void
	 * @since 1.0.0
	 */
	private function series_single( CMB2 $cmb ) {
		$s1 = '<code>' . __( '/series/mark', 'proclaim-sermon-manager' ) . '</code>';
		$s2 = '<code>' . __( '/listing/mark', 'proclaim-sermon-manager' ) . '</code>';

		$desc  = AdminMsg::label_single() . '<br>';
		$desc .= wp_sprintf(
			// translators: %1$s Default preacher slug/path. Effectively <code>/preacher/mark</code>.
			// translators: %2$s Example reverend slug/path. Effectively <code>/reverend/mark</code>.
			__( 'Changing "Series" to "Listing" would result in %1$s becoming %2$s.', 'proclaim-sermon-manager' ),
			$s1,
			$s2
		);
		$desc .= '<br>' . AdminMsg::slug_note();

		$cmb->add_field(
			array(
				'id'         => Settings::SERIES_SINGULAR,
				'name'       => __( 'Singular Label', 'proclaim-sermon-manager' ),
				'type'       => 'text',
				'after_row'  => $this->description( $desc ),
				'before_row' => function () {
					$this->add_section( __( 'Series Labels', 'proclaim-sermon-manager' ) );
				},
			)
		);
	}

	/**
	 * Series plural field.
	 * - Allows to give alias to the series taxonomy.
	 *
	 * @param CMB2 $cmb CMB2 object.
	 * @return void
	 * @since 1.0.0
	 */
	private function series_plural( CMB2 $cmb ) {
		$s1 = '<code>' . __( '/series/', 'proclaim-sermon-manager' ) . '</code>';
		$s2 = '<code>' . __( '/listings/', 'proclaim-sermon-manager' ) . '</code>';

		$desc  = AdminMsg::label_plural() . '<br>';
		$desc .= wp_sprintf(
			// translators: %1$s Default series slug/path. Effectively <code>/series/</code>.
			// translators: %2$s Example listings slug/path. Effectively <code>/listings/</code>.
			__( 'Changing "Series" to "Listings" would result in %1$s becoming %2$s.', 'proclaim-sermon-manager' ),
			$s1,
			$s2
		);
		$desc .= '<br>' . AdminMsg::slug_note();

		$cmb->add_field(
			array(
				'id'        => Settings::SERIES_PLURAL,
				'name'      => __( 'Plural Label', 'proclaim-sermon-manager' ),
				'type'      => 'text',
				'after_row' => $this->description( $desc ),
			)
		);
	}

	/**
	 * Preacher singular field.
	 * - Allows to give alias to the preacher taxonomy.
	 *
	 * @param CMB2 $cmb CMB2 object.
	 * @return void
	 * @since 1.0.0
	 */
	private function preacher_single( CMB2 $cmb ): void {
		$s1 = '<code>' . __( '/preacher/mark', 'proclaim-sermon-manager' ) . '</code>';
		$s2 = '<code>' . __( '/reverend/mark', 'proclaim-sermon-manager' ) . '</code>';

		$desc  = AdminMsg::label_single() . '<br>';
		$desc .= wp_sprintf(
			// translators: %1$s Default preacher slug/path. Effectively <code>/preacher/mark</code>.
			// translators: %2$s Example reverend slug/path. Effectively <code>/reverend/mark</code>.
			__( 'Changing "Preacher" to "Reverend" would result in %1$s becoming %2$s.', 'proclaim-sermon-manager' ),
			$s1,
			$s2
		);
		$desc .= '<br>' . AdminMsg::slug_note();

		$cmb->add_field(
			array(
				'id'         => Settings::PREACHER_SINGULAR,
				'name'       => __( 'Singular Label', 'proclaim-sermon-manager' ),
				'type'       => 'text',
				'after_row'  => $this->description( $desc ),
				'before_row' => function () {
					$this->add_section( __( 'Preacher Labels', 'proclaim-sermon-manager' ) );
				},
			)
		);
	}

	/**
	 * Preacher plural field.
	 * - Allows to give alias to the preachers taxonomy.
	 *
	 * @param CMB2 $cmb CMB2 object.
	 * @return void
	 * @since 1.0.0
	 */
	private function preacher_plural( CMB2 $cmb ): void {
		$s1 = '<code>' . __( '/preachers/', 'proclaim-sermon-manager' ) . '</code>';
		$s2 = '<code>' . __( '/reverends/', 'proclaim-sermon-manager' ) . '</code>';

		$desc  = AdminMsg::label_plural() . '<br>';
		$desc .= wp_sprintf(
			// translators: %1$s Default preachers slug/path. Effectively <code>/preachers/</code>.
			// translators: %2$s Example reverends slug/path. Effectively <code>/reverends/</code>.
			__( 'Changing "Preacher" to "Reverend" would result in %1$s becoming %2$s.', 'proclaim-sermon-manager' ),
			$s1,
			$s2
		);
		$desc .= '<br>' . AdminMsg::slug_note();
		$cmb->add_field(
			array(
				'id'        => Settings::PREACHER_PLURAL,
				'name'      => __( 'Plural Label', 'proclaim-sermon-manager' ),
				'type'      => 'text',
				'after_row' => $this->description( $desc ),
			)
		);
	}
}
