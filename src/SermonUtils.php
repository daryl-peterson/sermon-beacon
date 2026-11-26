<?php
/**
 * Sermon utils.
 *
 * @package     DRPPSM\SermonUtils
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */

namespace DRPPSM;

// @codeCoverageIgnoreStart
defined( 'ABSPATH' ) || exit;
// @codeCoverageIgnoreEnd

use WP_Post;
use WP_Query;
use WP_Term;

/**
 * Sermon utils.
 *
 * @package     DRPPSM\SermonUtils
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */
class SermonUtils {

	public const ARCHIVE_PAGE_VAR = 'drppsm_page';

	/**
	 * Get the shared settings for paginated sermon listings.
	 */
	public static function archive_query_args(): array {
		$default_count = max( 1, (int) get_option( 'posts_per_page', 10 ) );
		$per_page      = (int) Settings::get( Settings::SERMON_COUNT, $default_count );
		$order         = 'ASC' === strtoupper( (string) get_archive_order() ) ? 'ASC' : 'DESC';
		$sort          = strtolower( get_archive_order_by( 'date_preached' ) );
		$orderby       = match ( $sort ) {
			'date_preached', 'preached' => 'meta_value_num',
			'title'                    => 'title',
			'id'                       => 'ID',
			// Keep the shuffle consistent between pages for the same day.
			'random', 'rand'           => 'RAND(' . wp_date( 'Ymd' ) . ')',
			default                    => 'date',
		};

		$args = array(
			'post_type'          => DRPPSM_PT_SERMON,
			'post_status'        => 'publish',
			'posts_per_page'     => $per_page > 0 ? $per_page : $default_count,
			'ignore_sticky_posts' => true,
			'orderby'            => array( $orderby => $order, 'ID' => $order ),
			'order'              => $order,
		);

		if ( 'meta_value_num' === $orderby ) {
			$args['meta_key']     = SermonMeta::DATE;
			$args['meta_value']   = time();
			$args['meta_compare'] = '<=';
			$args['meta_type']    = 'NUMERIC';
		}

		return $args;
	}

	/**
	 * Check whether the query is for a sermon archive or a sermon taxonomy term.
	 */
	public static function is_archive_query( WP_Query $query ): bool {
		return 'drppsm_tax' !== $query->get( 'query_type' ) &&
			( $query->is_post_type_archive( DRPPSM_PT_SERMON ) || $query->is_tax( array_values( DRPPSM_TAX_MAP ) ) );
	}

	/**
	 * Reuse the current archive when it matches the listing, or query an embedded listing.
	 */
	public static function archive_query( ?WP_Term $term = null ): WP_Query {
		global $wp_the_query;

		if ( ! is_admin() && $wp_the_query instanceof WP_Query && self::is_archive_query( $wp_the_query ) ) {
			$matches = $term
				? $wp_the_query->is_tax( $term->taxonomy, $term->term_id )
				: ! $wp_the_query->is_tax();
			if ( $matches ) {
				return $wp_the_query;
			}
		}

		$args          = self::archive_query_args();
		$args['paged'] = max( 1, (int) get_query_var( self::ARCHIVE_PAGE_VAR, get_page_number() ) );
		if ( $term ) {
			$args['tax_query'] = array(
				array(
					'taxonomy' => $term->taxonomy,
					'field'    => 'term_id',
					'terms'    => $term->term_id,
				),
			);
		}
		return new WP_Query( $args );
	}

	/**
	 * Build pagination from the query that supplied the displayed sermons.
	 */
	public static function archive_pagination( WP_Query $query ): array {
		$args = array(
			'current' => max( 1, (int) $query->get( 'paged' ) ),
			'total'   => (int) $query->max_num_pages,
		);

		if ( ! $query->is_main_query() ) {
			// Keep a shortcode's pagination separate from the containing page's pagination.
			$link           = html_entity_decode( get_pagenum_link() );
			$link           = add_query_arg( self::ARCHIVE_PAGE_VAR, '%#%', $link );
			$args['base']   = $link;
			$args['format'] = '';
		}

		return $args;
	}

	/**
	 * Get latest sermons.
	 *
	 * @param int    $per_page Number of sermons to get.
	 * @param string $status   Post status.
	 * @param string $orderby  Order by.
	 * @return array
	 * @since 1.0.0
	 */
	public static function sermon_latest(
		string $status = 'publish',
		string $orderby = SermonMeta::DATE
	): ?WP_Post {

		$args = array(
			'post_type'      => DRPPSM_PT_SERMON,
			'posts_per_page' => 1,
			'post_status'    => $status,
			'order'          => 'DESC',
		);

		switch ( $orderby ) {
			case SermonMeta::DATE:
				$args['meta_key'] = SermonMeta::DATE;
				$args['orderby']  = 'meta_value_num';
				break;
			case 'post_date':
				$args['orderby'] = 'post_date';
				break;
			default:
				$args['meta_key'] = SermonMeta::DATE;
				$args['orderby']  = 'meta_value_num';
		}

		$result = get_posts( $args );
		if (
			is_wp_error( $result ) ||
			! is_array( $result ) ||
			count( $result ) === 0
		) {
			return null;
		}
		$result = array_shift( $result );
		return $result;
	}

	/**
	 * Get latest series.
	 *
	 * @return ?WP_Term
	 * @since 1.0.0
	 */
	public static function series_latest(): ?WP_Term {
		$tax  = DRPPSM_TAX_SERIES;
		$args = array(
			'taxonomy'   => $tax,
			'hide_empty' => true,
			'meta_key'   => $tax . '_date',
			'orderby'    => 'meta_value_num',
			'order'      => 'DESC',
			'number'     => 1,
		);

		$result = get_term_by( 'slug', 'none', $tax );
		if ( $result instanceof \WP_Term ) {
			$ids             = array( $result->term_id );
			$args['exclude'] = $ids;
		}

		$result = get_terms( $args );
		if (
			is_wp_error( $result ) ||
			! is_array( $result ) ||
			count( $result ) === 0
		) {
			return null;
		}
		$result = array_shift( $result );
		return $result;
	}
}
