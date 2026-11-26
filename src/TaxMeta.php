<?php
/**
 * Get / Set taxonomy meta.
 *
 * @package     DRPPSM\TaxMeta
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */

namespace DRPPSM;

use DRPPSM\Data\TaxMetaData;
use DRPPSM\Interfaces\Executable;
use DRPPSM\Interfaces\Registrable;
use DRPPSM\Traits\ExecutableTrait;
use WP_Post;
use WP_Term;

/**
 * Get / Set taxonomy meta.
 *
 * - Deletes transients when a taxonomy is created, edited, or deleted.
 *
 * @package     DRPPSM\TaxMeta
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */
class TaxMeta implements Executable, Registrable {
	use ExecutableTrait;

	/**
	 * Series attachment post id.
	 *
	 * @since 1.0.0
	 */
	public const SERIES_IMAGE_ID = 'drppsm_series_image_id';

	/**
	 * Series image file and path.
	 *
	 * @since 1.0.0
	 */
	public const SERIES_IMAGE = 'drppsm_series_image';

	/**
	 * Preacher attachment post id.
	 *
	 * @since 1.0.0
	 */
	public const PREACHER_IMAGE_ID = 'drppsm_preacher_image_id';

	/**
	 * Preacher image file and path.
	 *
	 * @since 1.0.0
	 */
	public const PREACHER_IMAGE = 'drppsm_preacher';

	/**
	 * SchedulerJobs instance.
	 *
	 * @var SchedulerJobs
	 * @since 1.0.0
	 */
	private static SchedulerJobs $jobs;

	/**
	 * TaxonomyMeta constructor.
	 *
	 * @since 1.0.0
	 */
	protected function __construct() {
		self::$jobs = SchedulerJobs::get_instance();
	}

	/**
	 * Register the hooks.
	 *
	 * @return bool|null
	 * @since 1.0.0
	 */
	public function register(): ?bool {

		if ( has_action( 'get_drppsm_series_meta_extd', array( self::class, 'get_taxonomy_meta' ) ) ) {
			return false;
		}

		$taxonomies = array_values( DRPPSM_TAX_MAP );
		foreach ( $taxonomies as $taxonomy ) {
			add_filter( "get_{$taxonomy}_meta_extd", array( self::class, 'get_taxonomy_meta' ), 10, 2 );
			add_action( "created_{$taxonomy}", array( $this, 'created_taxonomy' ), 10, 3 );
			add_action( "edited_{$taxonomy}", array( $this, 'edited_taxonomy' ), 10, 3 );
		}
		$pt = DRPPSM_PT_SERMON;
		add_action( "edit_post_{$pt}", array( $this, 'post_edit' ), 10, 2 );
		return true;
	}

	/**
	 * Get taxonomy extended meta. If not found, add to job queue.
	 *
	 * @param int|WP_Term $term_id Term id or Term.
	 * @return null|TaxMetaData
	 * @since 1.0.0
	 */
	public static function get_taxonomy_meta( int|WP_Term $term_id ): ?TaxMetaData {

		if ( is_int( $term_id ) ) {
			$term = get_term_by( 'term_id', $term_id );
		} else {
			$term = $term_id;
		}

		// Can't find term.
		if ( ! $term || ! $term instanceof WP_Term ) {
			return null;
		}

		$obj = new TaxMetaData( $term );

		return $obj;
	}

	/**
	 * Add taxonomy to job queue.
	 *
	 * @param int   $term_id Term ID.
	 * @param int   $tt_id Term taxonomy ID.
	 * @param array $args Arguments.
	 * @since 1.0.0
	 */
	public function created_taxonomy(
		int $term_id,
		int $tt_id,
		array $args
	) {
		$this->set_term_meta( $term_id, $args );
	}

	/**
	 * Add taxonomy to job queue.
	 *
	 * @param int   $term_id Term ID.
	 * @param int   $tt_id Term taxonomy ID.
	 * @param array $args Arguments.
	 * @since 1.0.0
	 */
	public function edited_taxonomy(
		int $term_id,
		int $tt_id,
		array $args
	) {
		$this->set_term_meta( $term_id, $args );
	}

	/**
	 * Set term meta.
	 *
	 * @param int   $term_id Term ID.
	 * @param array $args Arguments.
	 * @return bool
	 * @since 1.0.0
	 *
	 * @todo Verify this is correct.
	 */
	private function set_term_meta( int $term_id, array $args ): bool {
		if ( ! isset( $args['taxonomy'] ) ) {
			return false;
		}
		$tax = $args['taxonomy'];

		if ( ! isset( $args[ $tax . '_image_id' ] ) ) {
			return false;
		}

		/**
		 * Remove in the future?
		 * $image_id = get_term_meta( $term_id, $tax . '_image_id', true );
		 * if ( ! $image_id && empty( $image_id ) ) {
		 *      Logger::debug( 'DONT SET DATE META' );
		 *      delete_term_meta( $term_id, $tax . '_date' );
		 *      return false;
		 * }
		 *
		 * @todo Remove in future.
		 */
		return $this->set_date_meta( $tax, $term_id, $tax . '_date' );
	}

	/**
	 * Set date meta.
	 *
	 * @param string $tax_name Taxonomy name.
	 * @param int    $term_id Term ID.
	 * @param string $key_name Meta key name.
	 * @param bool   $recent Flag to get oldest or newest.
	 * @return bool
	 * @since 1.0.0
	 */
	private function set_date_meta( string $tax_name, int $term_id, string $key_name, bool $recent = true ): bool {

		$order = $recent ? 'ASC' : 'DESC';
		// phpcs:disable
		$args  = array(
			'post_type'   => DRPPSM_PT_SERMON,
			'numberposts' => 1,
			'order'       => $order,
			'orderby'     => 'meta_value_num',
			'tax_query'   => array(
				array(
					'taxonomy'         => $tax_name,
					'field'            => 'term_id',
					'terms'            => $term_id,
					'include_children' => false,
				),

			),
			'meta_query'  => array(
				'orderby'      => 'meta_value_num',
				'meta_key'     => SermonMeta::DATE,
				'meta_value'   => time(),
				'meta_compare' => '<=',
			),

		);
		// phpcs:enable
		$post_list = get_posts( $args );

		if ( is_wp_error( $post_list ) || ! is_array( $post_list ) || ! count( $post_list ) > 0 ) {
			return false;
		}

		$post_item = array_shift( $post_list );
		// @codeCoverageIgnoreStart
		if ( ! $post_item ) {
			return false;
		}
		// @codeCoverageIgnoreEnd

		$meta = get_post_meta( $post_item->ID, SermonMeta::DATE, true );

		// @codeCoverageIgnoreStart
		if ( ! isset( $meta ) || empty( $meta ) ) {
			return false;
		}
		// @codeCoverageIgnoreEnd

		$result = update_term_meta( $term_id, $key_name, $meta );

		// @codeCoverageIgnoreStart
		if ( is_wp_error( $result ) ) {
			return false;
		}
		// @codeCoverageIgnoreEnd

		return true;
	}

	/**
	 * After post edit update term meta.
	 *
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post_item Post object.
	 * @return bool
	 * @since 1.0.0
	 */
	public function post_edit( int $post_id, WP_Post $post_item ): bool {
		$success    = false;
		$taxonomies = array_values( DRPPSM_TAX_MAP );
		$data       = array();
		foreach ( $taxonomies as $tax_name ) {
			$term_item = get_the_terms( $post_id, $tax_name );
			if ( is_wp_error( $term_item ) || ! is_array( $term_item ) || 0 === count( $term_item ) ) {
				continue;
			}
			$term_item = array_shift( $term_item );

			$this->set_date_meta( $tax_name, $term_item->term_id, $tax_name . '_date' );
			$success = true;
		}
		return $success;
	}
}
