<?php
/**
 * Write log to file.
 *
 * @package     DRPPSM\Logging
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */

namespace DRPPSM\Logging;

// @codeCoverageIgnoreStart
defined( 'ABSPATH' ) || exit;
// @codeCoverageIgnoreEnd

/**
 * Write log to file.
 *
 * @package     DRPPSM\Logging
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */
class LogFile extends LogWritterAbs implements LogWritterInt {

	/**
	 * Max file size in MB.
	 *
	 * @var integer
	 */
	public int $size;

	/**
	 * File name.
	 *
	 * @var string
	 */
	public string $file;

	/**
	 * Initialize object properties.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {
		$this->size = 30;
	}

	/**
	 * Register function if need. Required by abstract.
	 *
	 * @return bool|null
	 * @since 1.0.0
	 */
	public function register(): ?bool {
		return true;
	}

	/**
	 * Show log.
	 * - Not implimented.
	 *
	 * @return void
	 */
	public function show(): void { }

	/**
	 * Write log record.
	 *
	 * @param LogRecord $record Log record object.
	 * @return boolean Returns true if log was written, otherwise false.
	 * @since 1.0.0
	 */
	public function write( LogRecord $record ): bool {

		// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- Logger calls this only in WordPress debug mode.
		return error_log( $this->format( $record ) );
	}

	/**
	 * Truncate the log file.
	 *
	 * @return bool
	 * @since 1.0.0
	 */
	public function truncate(): bool {
		if ( ! isset( $this->file ) ) {
			return false;
		}

		// @codeCoverageIgnoreStart
		try {
			// phpcs:disable
			$fh = fopen( $this->file, 'w' );
			if ( $fh ) {
				fclose( $fh );
				return true;
			}
			// phpcs:enable
		} catch ( \Throwable $th ) {
			unset( $th );
		}
		// @codeCoverageIgnoreEnd
		return false;
	}

	/**
	 * Format the log record.
	 *
	 * @param LogRecord $record Record for log.
	 * @return string Formatted string.
	 * @since 1.0.0
	 */
	private function format( LogRecord $record ): string {
		$log = '';

		$log .= str_repeat( '*', 80 ) . "\n";
		foreach ( $record as $key => $value ) {
			$log .= $this->str_pad( $key ) . $value . "\n";
		}

		return $log;
	}

	/**
	 * Pad a string for log output.
	 *
	 * @param string $name Header string, class, function, file ect..
	 * @return string String with padding.
	 * @since 1.0.0
	 */
	private function str_pad( string $name ): string {
		return substr( strtoupper( $name ) . str_pad( ' ', 10 ), 0, 10 ) . ': ';
	}
}
