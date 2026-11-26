<?php
/**
 * Display taxonomy list.
 *
 * @package     DRPPSM\TaxDisplayList
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */

namespace DRPPSM;

use DRPPSM\Data\TaxMetaData;
use WP_Term;

/**
 * Display taxonomy list.
 *
 * @package     DRPPSM\TaxDisplayList
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */
class TaxDisplayList extends TaxDisplay {


	/**
	 * TaxImageList constructor.
	 *
	 * @param array $args Shortcode arguments.
	 * @since 1.0.0
	 */
	public function __construct( array $args = array() ) {

		if ( ! $this->is_args_valid( $args ) ) {
			return;
		}

		$defaults = $this->get_default_args();
		$args     = array_merge( $defaults, $args );

		$args['display'] = $this->taxonomy;
		$args['post_id'] = get_the_ID();

		$this->set_params( $args );
		$this->set_pagination();
		$this->set_data();

		$params = array(
			'list'    => $this->data,
			'columns' => $args['columns'],
			'size'    => $args['size'],
		);

		$this->use_theme_wrapper = ! is_singular();
		$this->show_template( Template::TAX_IMAGE_LIST, $params );
	}

	/**
	 * Get record count
	 *
	 * @return int
	 * @since 1.0.0
	 */
	public function get_count(): int {
		$term_count = wp_count_terms(
			array(
				'taxonomy'   => $this->taxonomy,
				'hide_empty' => true,
			)
		);
		if ( is_wp_error( $term_count ) ) {
			return 0;
		}
		return absint( $term_count );
	}

	/**
	 * Validate arguments.
	 *
	 * @param array $args Arguments.
	 * @return bool
	 * @since 1.0.0
	 */
	protected function is_args_valid( array $args ): bool {
		if ( ! isset( $args['display'] ) ) {
			return false;
		}

		$this->taxonomy = TaxUtils::get_taxonomy_name( $args['display'] );
		if ( ! $this->taxonomy ) {
			return false;
		}

		return true;
	}

	/**
	 * Get default arguments.
	 *
	 * @return array
	 * @since 1.0.0
	 */
	private function get_default_args(): array {
		return array(
			'orderby'    => 'name',
			'order'      => 'ASC',
			'size'       => ImageSize::SERMON_MEDIUM,
			'hide_title' => false,
			'image_size' => ImageSize::SERMON_MEDIUM,
			'columns'    => Settings::get( Settings::IMAGES_PER_ROW ),
			'per_page'   => Settings::get( Settings::SERMON_COUNT ),
		);
	}

	/**
	 * Set query parameters.
	 *
	 * @param array $args Arguments.
	 * @return void
	 * @since 1.0.0
	 *
	 * @todo Fix usage of meta_key.
	 */
	private function set_params( array $args ): void {
		$this->per_page = $args['per_page'];

		// phpcs:disable
		$this->args     = array(
			'taxonomy'   => $this->taxonomy,
			'hide_empty' => true,
			'meta_key'   => $this->taxonomy . '_date',
			'orderby'    => 'meta_value_num',
			'order'      => 'DESC',
		);
		// phpcs:enable
	}


	/**
	 * Set term data needed for template.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	protected function set_data(): void {

		$this->data = null;

		if ( ! $this->paginate ) {
			return;
		}

		$args           = $this->args;
		$args['number'] = $this->per_page;
		$args['offset'] = $this->offset;

		// @todo Add sorting by bible book

		$list = get_terms( $args );

		if ( ! $list || is_wp_error( $list ) ) {
			// @codeCoverageIgnoreStart
			return;
			// @codeCoverageIgnoreEnd
		}

		$data  = array();
		$count = 0;

		/**
		 * Loop through terms.
		 *
		 * @var WP_Term $item
		 */
		foreach ( $list as $item ) {

			$meta = $this->get_meta( $item );
			if ( ! $meta ) {
				// @codeCoverageIgnoreStart
				continue;
				// @codeCoverageIgnoreEnd
			}

			$data[] = $meta;
			++$count;
		}
		if ( 0 === $count ) {
			// @codeCoverageIgnoreStart
			$this->data = null;
			return;
			// @codeCoverageIgnoreEnd
		}
		$this->data = $data;
	}

	/**
	 * Get meta data for term.
	 *
	 * @param WP_Term $item Term object.
	 * @return null|TaxMetaData
	 * @since 1.0.0
	 */
	private function get_meta( WP_Term $item ): ?TaxMetaData {

		$meta = TaxMeta::get_taxonomy_meta( $item );

		if ( $meta ) {
			return $meta;
		}
		// @codeCoverageIgnoreStart
		return null;
		// @codeCoverageIgnoreEnd
	}
}
