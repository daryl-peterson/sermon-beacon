<?php
/**
 * Data shared by the WordPress integration tests.
 */

namespace DRPPSM\Tests;

use DRPPSM\SermonMeta;
use DRPPSM\TaxMeta;
use RuntimeException;

function seed_fixtures(): void {
	$sermon_slug = 'drppsm-phpunit-sermon';
	$sermon      = get_page_by_path( $sermon_slug, OBJECT, DRPPSM_PT_SERMON );
	$sermon_id   = $sermon ? $sermon->ID : wp_insert_post(
		array(
			'post_type'    => DRPPSM_PT_SERMON,
			'post_status'  => 'publish',
			'post_name'    => $sermon_slug,
			'post_title'   => 'PHPUnit Fixture Sermon',
			'post_content' => 'Sermon content for integration tests.',
		),
		true
	);
	if ( is_wp_error( $sermon_id ) ) {
		throw new RuntimeException( $sermon_id->get_error_message() );
	}

	$preached = time() - DAY_IN_SECONDS;
	update_post_meta( $sermon_id, SermonMeta::DATE, $preached );

	$series = term_exists( 'drppsm-phpunit-series', DRPPSM_TAX_SERIES ) ?: wp_insert_term(
		'PHPUnit Fixture Series',
		DRPPSM_TAX_SERIES,
		array( 'slug' => 'drppsm-phpunit-series' )
	);
	if ( is_wp_error( $series ) ) {
		throw new RuntimeException( $series->get_error_message() );
	}

	$series_id   = (int) $series['term_id'];
	$assignments = wp_set_object_terms( $sermon_id, $series_id, DRPPSM_TAX_SERIES );
	if ( is_wp_error( $assignments ) ) {
		throw new RuntimeException( $assignments->get_error_message() );
	}

	$image_slug = 'drppsm-phpunit-image';
	$image      = get_page_by_path( $image_slug, OBJECT, 'attachment' );
	if ( $image ) {
		$image_id = $image->ID;
	} else {
		$upload = wp_upload_bits( $image_slug . '.png', null, file_get_contents( DRPPSM_PATH . 'assets/images/spacer.png' ) );
		if ( $upload['error'] ) {
			throw new RuntimeException( $upload['error'] );
		}

		$image_id = wp_insert_attachment(
			array(
				'post_name'      => $image_slug,
				'post_title'     => 'PHPUnit Fixture Image',
				'post_mime_type' => 'image/png',
			),
			$upload['file'],
			$sermon_id,
			true
		);
		if ( is_wp_error( $image_id ) ) {
			throw new RuntimeException( $image_id->get_error_message() );
		}
	}

	update_term_meta( $series_id, TaxMeta::SERIES_IMAGE_ID, $image_id );
	update_term_meta( $series_id, DRPPSM_TAX_SERIES . '_date', $preached );
}
