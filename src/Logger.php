<?php
/**
 * Logging.
 *
 * @package     Proclaim Sermon Manager
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */

namespace DRPPSM;

// @codeCoverageIgnoreStart
defined( 'ABSPATH' ) || exit;
// @codeCoverageIgnoreEnd

use DRPPSM\Logging\LogFile;
use DRPPSM\Traits\SingletonTrait;
use DRPPSM\Logging\LoggerInt;
use DRPPSM\Logging\LogRecord;
use DRPPSM\Logging\LogWritterInt;

/**
 * Logging.
 *
 * @package     Proclaim Sermon Manager
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */
class Logger implements LoggerInt {

	use SingletonTrait;

	const LEVEL_DEBUG   = 'DEBUG';
	const LEVEL_ERROR   = 'ERROR';
	const LEVEL_INFO    = 'INFO';
	const LEVEL_WARNING = 'WARNING';

	/**
	 * Log writter interface.
	 *
	 * @var LogWritterInt
	 */
	public LogWritterInt $writter;

	/**
	 * Initialize object properties.
	 *
	 * @since 1.0.0
	 */
	protected function __construct() {
		$this->writter = LogFile::exec();
	}

	/**
	 * Write debug log.
	 *
	 * @param mixed $context Context for logging.
	 * @return boolean
	 * @since 1.0.0
	 */
	public static function debug( mixed $context ): bool {
		$obj = self::get_instance();
		return $obj->log( $context, self::LEVEL_DEBUG );
	}

	/**
	 * Write error log.
	 *
	 * @param mixed $context Context for logging.
	 * @return boolean
	 * @since 1.0.0
	 */
	public static function error( mixed $context ): bool {
		$obj = self::get_instance();
		return $obj->log( $context, self::LEVEL_ERROR );
	}

	/**
	 * Write info log.
	 *
	 * @param mixed $context Context for logging.
	 * @return boolean
	 * @since 1.0.0
	 */
	public static function info( mixed $context ): bool {
		$obj = self::get_instance();
		return $obj->log( $context, self::LEVEL_INFO );
	}

	/**
	 * Set log write interface.
	 *
	 * @param LogWritterInt $writter Log writter interface.
	 * @return void
	 * @since 1.0.0
	 */
	public static function set_writter( LogWritterInt $writter ): void {
		$obj          = self::get_instance();
		$obj->writter = $writter;
	}

	/**
	 * Write log to file.
	 *
	 * @param mixed  $context Context for logging.
	 * @param string $level Logging level.
	 * @return boolean
	 * @since 1.0.0
	 */
	public function log( mixed $context, string $level ): bool {

		if ( ! WP_DEBUG ) {
			return true;
		}

		try {
			// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_debug_backtrace -- Debug mode only, with function arguments excluded.
			$trace = debug_backtrace( DEBUG_BACKTRACE_IGNORE_ARGS, 8 );
			return $this->writter->write( new LogRecord( $context, $level, $trace ) );
		} catch ( \Throwable $th ) {
			return false;
		}
	}

	/**
	 * Get log writter interface.
	 *
	 * @return LogWritterInt
	 * @since 1.0.0
	 */
	public static function get_writter(): LogWritterInt {
		$obj = self::get_instance();
		return $obj->writter;
	}
}
