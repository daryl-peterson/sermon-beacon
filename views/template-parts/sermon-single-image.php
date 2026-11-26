<?php
/**
 * Sermon Single Image
 *
 * @package     DRPPSM/Views/Partials
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */

namespace DRPPSM;

defined( 'ABSPATH' ) || exit;

$image = $args['image_url'] ?? get_sermon_image_url( $args['image_size'] ?? ImageSize::SERMON_WIDE );
if ( ! $image ) {
	return;
}

?>

<div class="drppsm-single-image">
	<img class="drppsm-single-image-img" alt="" src="<?php echo esc_url( $image ); ?>" />
</div>
