<?php
/**
 * Pagination template.
 *
 * @package     DRPPSM
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */

namespace DRPPSM;

defined( 'ABSPATH' ) || exit;

if ( ! isset( $args ) || ! is_array( $args ) ) {
	return;
}

if ( ! has_keys( array( 'current', 'total' ), $args ) ) {
	return;
}

if ( key_exists( 'disable_pagination', $args ) && 1 === $args['disable_pagination'] ) {
	return;
}

$paginate_vars = array(
	'current'  => $args['current'],
	'total'    => $args['total'],
	'end_size' => 3,
);
if ( isset( $args['base'] ) ) {
	$paginate_vars['base'] = $args['base'];
}
if ( isset( $args['format'] ) ) {
	$paginate_vars['format'] = $args['format'];
}

$paginate_links = paginate_links( $paginate_vars );

if ( ! isset( $paginate_links ) ) {
	return;
}


?>

<div id="drppsm-pagination">
	<?php render_html( $paginate_links ); ?>
</div>
