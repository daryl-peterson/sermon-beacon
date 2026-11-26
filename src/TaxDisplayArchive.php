<?php
/**
 * Display taxonomy archive.
 *
 * - Used for viewing sermons by taxonomy.
 *
 * @package     DRPPSM\TaxDisplayArchive
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */

namespace DRPPSM;

use DRPPSM\Data\Sermon;
use WP_Query;
use WP_Term;

/**
 * Display taxonomy archive.
 *
 * - Used for viewing sermons by taxonomy.
 *
 * @package     DRPPSM\TaxDisplayArchive
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */
class TaxDisplayArchive extends TaxDisplay {

	private ?WP_Term $term = null;
	private WP_Query $query;

	/**
	 * Load and render the current page of sermons for a taxonomy term.
	 */
	public function __construct( array $args = array() ) {
		if ( ! $this->is_args_valid( $args ) ) {
			return;
		}

		$term = get_term_by( 'slug', $args['term'], $this->taxonomy );
		if ( $term instanceof WP_Term ) {
			$this->term = $term;
			$this->set_data();
		}

		$this->use_theme_wrapper = ! is_singular();
		$this->show_template(
			Template::TAX_ARCHIVE,
			array(
				'list' => $this->data,
				'term' => $this->term,
			)
		);
	}

	/**
	 * Get the number of sermons matching the archive query.
	 */
	public function get_count(): int {
		return (int) ( $this->query->found_posts ?? 0 );
	}

	protected function is_args_valid( array $args ): bool {
		if ( ! isset( $args['display'], $args['term'] ) || ! is_string( $args['term'] ) ) {
			return false;
		}

		$this->taxonomy = TaxUtils::get_taxonomy_name( $args['display'] );
		return null !== $this->taxonomy;
	}

	protected function set_data(): void {
		$this->query    = SermonUtils::archive_query( $this->term );
		$this->paginate = SermonUtils::archive_pagination( $this->query );
		$this->data     = array();

		foreach ( $this->query->posts as $post ) {
			$this->data[ $post->ID ] = new Sermon( $post );
		}
	}
}
