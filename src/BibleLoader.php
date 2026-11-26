<?php
/**
 * Loads Bible book taxonomy data.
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

use DRPPSM\Constants\Bible;
use DRPPSM\Interfaces\Executable;
use DRPPSM\Interfaces\Registrable;
use DRPPSM\Traits\ExecutableTrait;


/**
 * Loads Bible book taxonomy data.
 *
 * @package     Proclaim Sermon Manager
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */
class BibleLoader implements Executable, Registrable {
	use ExecutableTrait;

	/**
	 * Bible taxonomy.
	 *
	 * @var string
	 * @since 1.0.0
	 */
	private string $tax_bible;

	/**
	 * Initialize object properties.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	protected function __construct() {
		$this->tax_bible = DRPPSM_TAX_BOOK;
	}

	/**
	 * Register hooks.
	 *
	 * @return boolean|null
	 * @since 1.0.0
	 */
	public function register(): ?bool {
		if ( has_action( Action::AFTER_POST_SETUP, array( $this, 'run' ) ) ) {
			// @codeCoverageIgnoreStart
			return false;
			// @codeCoverageIgnoreEnd
		}
		return add_action( Action::AFTER_POST_SETUP, array( $this, 'run' ) );
	}

	/**
	 * Attempt pending setup and clear the flag once every book exists.
	 */
	public function run(): bool {
		try {
			if ( ! Settings::get( Settings::BIBLE_BOOK_LOAD, false ) || ! $this->load() ) {
				return false;
			}

			Settings::set( Settings::BIBLE_BOOK_LOAD, false );
			return true;
		} catch ( \Throwable $error ) {
			Logger::error(
				array(
					'ERROR' => $error->getMessage(),
					'TRACE' => $error->getTrace(),
				)
			);
			return false;
		}
	}

	/**
	 * Add missing books and keep going if WordPress cannot insert one.
	 */
	private function load(): bool {
		$complete = true;

		foreach ( Bible::BOOKS as $book ) {
			if ( term_exists( $book, $this->tax_bible ) ) {
				continue;
			}

			wp_insert_term( $book, $this->tax_bible, array( 'slug' => sanitize_title( $book ) ) );

			// Another request may have inserted the term, even if this insert returned an error.
			if ( ! term_exists( $book, $this->tax_bible ) ) {
				$complete = false;
			}
		}

		return $complete;
	}
}
