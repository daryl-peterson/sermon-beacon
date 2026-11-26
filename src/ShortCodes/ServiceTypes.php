<?php
/**
 * Service type directory and archive shortcode.
 *
 * @package DRPPSM
 */

namespace DRPPSM\ShortCodes;

use DRPPSM\ImageSize;
use DRPPSM\Interfaces\Executable;
use DRPPSM\Traits\ExecutableTrait;

defined( 'ABSPATH' ) || exit;

class ServiceTypes extends TaxShortcode implements Executable {
	use ExecutableTrait;

	protected function __construct() {
		$this->sc   = DRPPSM_TAX_SERVICE_TYPE;
		$this->size = ImageSize::SERMON_MEDIUM;
	}
}
