<?php
/**
 * Tax base shortcode.
 *
 * @package     DRPPSM\ShortCodes\TaxShortcode
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */

namespace DRPPSM\ShortCodes;

// @codeCoverageIgnoreStart
defined( 'ABSPATH' ) || exit;
// @codeCoverageIgnoreEnd

use DRPPSM\Interfaces\Registrable;
use DRPPSM\TaxDisplayArchive;
use DRPPSM\TaxDisplayList;

/**
 * Tax base shortcode.
 *
 * @package     DRPPSM\ShortCodes\TaxShortcode
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */
abstract class TaxShortcode extends ShortCode implements Registrable {

	/**
	 * Display the tax listing or term archive.
	 *
	 * @param array $atts Shortcode attributes.
	 * @return string
	 * @since 1.0.0
	 */
	public function show( array $atts ): string {

		$atts = $this->fix_atts( $atts );
		$qv_term = get_query_var( $this->sc );

		$defaults = array(
			'display' => $this->sc,
			'size'    => $this->size,
			'term'    => $qv_term,
		);

		$args = shortcode_atts(
			$defaults,
			$atts,
			$this->sc
		);

		ob_start();
		if ( empty( $args['term'] ) ) {
			new TaxDisplayList( $args );
		} else {
			new TaxDisplayArchive( $args );
		}
		$result = ob_get_clean();
		return $result;
	}
}
