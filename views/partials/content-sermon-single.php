<?php
/**
 * Sermon single content.
 *
 * @package DRPPSM
 */

namespace DRPPSM;

defined( 'ABSPATH' ) || exit;

$sermon = $args['sermon'] ?? get_post();
if ( ! $sermon instanceof \WP_Post || DRPPSM_PT_SERMON !== $sermon->post_type ) {
	return;
}

if ( post_password_required( $sermon ) ) {
	render_html( get_the_password_form( $sermon ) );
	return;
}

$meta        = new SermonMeta( $sermon );
$archive_url = get_post_type_archive_link( DRPPSM_PT_SERMON );
$video_url   = esc_url( $meta->video_link ?? '' );
$audio_url   = esc_url( $meta->get_audio() ?? '' );
$poster      = get_sermon_image_url( $args['image_size'] ?? ImageSize::SERMON_WIDE, true, true, $sermon );

$video = '';
if ( $video_url ) {
	$video = MediaPlayer::render_video( $video_url, false, $poster );
} elseif ( $meta->video ) {
	$video = wp_kses(
		$meta->video,
		array(
			'iframe' => array_fill_keys(
				array( 'src', 'title', 'width', 'height', 'class', 'allow', 'allowfullscreen', 'loading', 'referrerpolicy' ),
				true
			),
		),
		array( 'http', 'https' )
	);
}

$details = array(
	array( __( 'Date', 'drppsm' ), $meta->date ? $meta->date() : get_the_date( '', $sermon ) ),
	array( __( 'Passage', 'drppsm' ), $meta->get_bible_passage() ),
);

foreach ( array( DRPPSM_TAX_PREACHER, DRPPSM_TAX_SERIES, DRPPSM_TAX_SERVICE_TYPE ) as $taxonomy ) {
	$terms = get_the_term_list( $sermon->ID, $taxonomy, '', ', ' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		$details[] = array(
			get_taxonomy_field( $taxonomy, 'label' ),
			DRPPSM_TAX_SERVICE_TYPE === $taxonomy ? wp_strip_all_tags( $terms ) : $terms,
		);
	}
}

if ( Settings::get( Settings::POST_VIEW_COUNT, true ) && get_the_ID() === $sermon->ID ) {
	set_post_view_count();
	$details[] = array( __( 'Views', 'drppsm' ), number_format_i18n( get_post_view_count( $sermon->ID ) ) );
}

?>
<article id="sermon-single-id-<?php echo esc_attr( $sermon->ID ); ?>" <?php post_class( 'drppsm-single drppsm-single-article', $sermon ); ?>>
	<?php if ( $archive_url ) : ?>
		<p><a href="<?php echo esc_url( $archive_url ); ?>"><?php esc_html_e( 'Back to sermons', 'drppsm' ); ?></a></p>
	<?php endif; ?>

	<header class="drppsm-single-header">
		<h1 class="drppsm-single-title"><?php echo esc_html( get_the_title( $sermon ) ); ?></h1>
	</header>

	<?php if ( $video || $video_url || $audio_url || $poster ) : ?>
		<div class="drppsm-single-media">
			<?php if ( $video ) : ?>
				<?php render_html( $video ); ?>
			<?php elseif ( $poster ) : ?>
				<?php get_partial( 'sermon-single-image', array( 'image_url' => $poster ) ); ?>
			<?php endif; ?>

			<?php if ( $video_url ) : ?>
				<p><a href="<?php echo esc_url( $video_url ); ?>"><?php esc_html_e( 'Open video recording', 'drppsm' ); ?></a></p>
			<?php endif; ?>

			<?php if ( $audio_url ) : ?>
				<div class="drppsm-single-audio"><?php render_html( MediaPlayer::render_audio( $audio_url ) ?? '' ); ?></div>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<div class="drppsm-single-meta">
		<?php
		foreach ( $details as list( $label, $value ) ) {
			if ( '' !== $value ) {
				get_partial( 'sermon-single-meta', array( 'item_label' => $label, 'item_value' => $value ) );
			}
		}
		?>
	</div>

	<?php if ( $meta->description || $sermon->post_content ) : ?>
		<div class="drppsm-single-description">
			<?php
			if ( $meta->description ) {
				echo wp_kses_post( wpautop( $meta->description ) );
			}
			if ( $sermon->post_content ) {
				render_html( apply_filters( 'the_content', get_the_content( null, false, $sermon ) ) );
			}
			?>
		</div>
	<?php endif; ?>
</article>
