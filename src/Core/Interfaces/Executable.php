<?php
/**
 * Excecution interface.
 * Preforms init and register.
 *
 * @package     DRPPSM
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */

namespace DRPPSM\Interfaces;

/**
 * Excecution interface.
 * Preforms init and register.
 *
 * @package     DRPPSM
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */
interface Executable {

	/**
	 * Initialize object and preform register hooks if needed.
	 *
	 * @return self
	 * @since 1.0.0
	 */
	public static function exec(): self;
}
