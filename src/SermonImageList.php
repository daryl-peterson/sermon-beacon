<?php
/**
 * Sermon Archive Class.
 *
 * @package     DRPPSM\SermonArchive
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */

namespace DRPPSM;

use DRPPSM\Data\Sermon;

/**
 * Sermon Archive Class.
 *
 * @package     DRPPSM\SermonArchive
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */
class SermonImageList {

	private array $paginate;
	private array $data = array();

	/**
	 * Load and render the current page of sermons.
	 */
	public function __construct() {
		$query = SermonUtils::archive_query();

		$this->paginate = SermonUtils::archive_pagination( $query );
		foreach ( $query->posts as $post ) {
			$this->data[ $post->ID ] = new Sermon( $post );
		}

		$this->show_template();
	}

	/**
	 * Render the archive.
	 *
	 * @return void
	 * @since 1.0.0
	 */
	public function show_template() {
		if ( ! $this->data ) {
			get_partial( 'no-posts' );
			return;
		}

		$layout = Settings::get( Settings::SERMON_LAYOUT );
		if ( ! $layout || 'col' === $layout ) {
			$layout = Template::SERMON_LAYOUT_COL;
		}

		get_partial(
			$layout,
			array(
				'list'    => $this->data,
				'columns' => Settings::get( Settings::IMAGES_PER_ROW ),
				'size'    => 'psm-sermon-medium',
			)
		);
		get_partial( Template::Pagination, $this->paginate );
	}
}
