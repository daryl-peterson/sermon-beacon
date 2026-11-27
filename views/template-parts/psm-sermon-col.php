<?php
/**
 * Sermon Image grid.
 *
 * @package     DRPPSM
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */

namespace DRPPSM;

defined( 'ABSPATH' ) || exit;

use DRPPSM\Data\Sermon;


Logger::debug( 'Template part: psm-sermon-col.php' );

// These must be defined before including psm-check-args.
$template = str_replace( '.php', '', basename( __FILE__ ) );
$required = array( 'list', 'columns', 'size' );

$result = require_once 'psm-check-args.php';
if ( ! $result ) {
	return;
}

$list = $args['list'];
$cols = max( 1, min( 4, (int) $args['columns'] ?: 3 ) );
$size = $args['size'];

?>

<div id="drppsm-sc-wrapper">
	<div id="drppsm-image-list" class="drppsm-card-list">
		<ul class="drppsm-card-grid drppsm-card-grid--<?php echo esc_attr( $cols ); ?>">

<?php

/**
 * Sermon Object.
 *
 * @var Sermon $item Sermon object.
 */
foreach ( $list as $item ) :

	$post_item = $item->post;
	$meta      = $item->meta;
	$preacher  = $item->preacher;

	$src = get_sermon_image_url( $size, true, true, $post_item );
	if ( ! $src ) {
		$src = DRPPSM_URL . 'assets/images/coming-soon-drppsm_sermon.jpg';
	}

	$date    = $meta->date();
	$passage = $meta->get_bible_passage();

	$sermon_link = $item->link;

	?>

			<li class="col<?php echo esc_attr( $cols ); ?> drppsm_sermon">
				<div class="list-wrap">
					<div class="list-image">
						<a href="<?php echo esc_url( $sermon_link ); ?>" title="<?php echo esc_attr( $post_item->post_title ); ?>">
							<img src="<?php echo esc_url( $src ); ?>" class="drppsm_sermon" alt="">
						</a>
					</div>
					<div class="list-info">
						<div class="title"><?php echo esc_html( $post_item->post_title ); ?>&nbsp;</div>
						<div class="date"><?php echo esc_html( $date ); ?>&nbsp;</div>
						<div class="preacher"><?php echo esc_html( $preacher->name() ); ?>&nbsp;</div>
						<div class="passage"><?php echo esc_html( $passage ); ?>&nbsp;</div>
						<div class="archive-link">
							<a href="<?php echo esc_url( $sermon_link ); ?>" title="<?php echo esc_attr( $post_item->post_title ); ?>">
								<?php esc_html_e( 'View Sermon', 'proclaim-sermon-manager' ); ?>
								&nbsp;
							</a>

						</div>
					</div>
				</div>
			</li>

	<?php
endforeach;
?>
		</ul>
	</div>
</div>