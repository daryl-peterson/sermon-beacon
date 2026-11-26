<?php
/**
 * Shortcodes for latest series.
 *
 * @package     DRPPMS\ShortCodes\SeriesLatest
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 *
 */

namespace DRPPSM\ShortCodes;

// @codeCoverageIgnoreStart
defined( 'ABSPATH' ) || exit;
// @codeCoverageIgnoreEnd

use DRPPSM\Interfaces\Executable;
use DRPPSM\TaxDisplayArchive;
use DRPPSM\SermonUtils;
use DRPPSM\Traits\ExecutableTrait;

use function DRPPSM\get_partial;

/**
 * Shortcodes for latest series.
 *
 * @package     DRPPMS\ShortCodes\SeriesLatest
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */
class SeriesLatest extends ShortCode implements Executable {
	use ExecutableTrait;

	/**
	 * Initialize object.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	protected function __construct() {

		$this->tax = DRPPSM_TAX_SERIES;
		$this->sc  = "{$this->tax}_latest";
	}

	/**
	 * Display shortcode output.
	 *
	 * @param array $atts Shortcode attributes.
	 * @return string
	 * @since 1.0.0
	 */
	public function show( array $atts ): string {
		$series = SermonUtils::series_latest();

		ob_start();
		if ( $series ) {
			new TaxDisplayArchive(
				array(
					'display' => $this->tax,
					'term'    => $series->slug,
				)
			);
		} else {
			get_partial( 'no-posts' );
		}
		return ob_get_clean();
	}
}
