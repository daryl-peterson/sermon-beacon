<?php
/**
 * Media player.
 *
 * @package     DRPPSM\MediaPlayer
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */

namespace DRPPSM;

defined( 'ABSPATH' ) || exit;

/**
 * Media player.
 *
 * @package     DRPPSM\MediaPlayer
 * @author      Daryl Peterson <@gmail.com>
 * @copyright   Copyright (c) 2024, Daryl Peterson
 * @license     https://www.gnu.org/licenses/gpl-3.0.txt
 * @since       1.0.0
 */
class MediaPlayer {

	/**
	 * Set object properties.
	 *
	 * @since 1.0.0
	 */
	public function __construct() {
	}


	/**
	 * Renders the media player.
	 *
	 * @since 1.0.0
	 *
	 * @todo Finish implementing.
	 */
	public static function render() {
	}

	/**
	 * Renders the video player.
	 *
	 * @param string   $url  The URL of the video file.
	 * @param int|bool $seek Allows seeking to specific second in audio file.\
	 *                       Pass an int to override auto detection or false to disable auto detection.
	 * @param ?string  $poster Poster image URL.
	 *
	 * @return string Video player HTML.
	 * @since 1.0.0
	 */
	public static function render_video( $url = '', $seek = true, ?string $poster = null ): string {
		if ( ! is_string( $url ) || '' === esc_url( $url, array( 'http', 'https' ) ) ) {
			return '';
		}

		$provider = self::get_video_provider( $url );
		if ( 'facebook' === $provider ) {
			wp_enqueue_script( 'drppsm-fb-video' );
			wp_parse_str( (string) wp_parse_url( $url, PHP_URL_QUERY ), $query );
			$width      = isset( $query['width'] ) && is_numeric( $query['width'] ) ? max( 1, (int) $query['width'] ) : 600;
			$fullscreen = ! isset( $query['fullscreen'] ) || 'yes' === $query['fullscreen'];

			return sprintf(
				'<div class="fb-video" data-href="%s" data-width="%d" data-allowfullscreen="%s"></div>',
				esc_url( $url, array( 'http', 'https' ) ),
				$width,
				$fullscreen ? 'true' : 'false'
			);
		}

		$player = strtolower( Settings::get( Settings::PLAYER ) );

		if ( 'wordpress' === $player ) {
			$output = wp_video_shortcode(
				array(
					'src'     => esc_url_raw( $url, array( 'http', 'https' ) ),
					'preload' => 'none',
				)
			);
		} else {
			$seconds = is_numeric( $seek ) ? (int) $seek : ( true === $seek ? self::get_media_url_seconds( $url ) : null );
			$attrs   = null === $seconds ? '' : sprintf( ' data-plyr_seek="%d"', max( 0, $seconds ) );
			if ( $poster ) {
				$attrs .= ' data-poster="' . esc_url( $poster, array( 'http', 'https' ) ) . '"';
			}

			// Remove only the start-time parameter, preserving other embed options.
			$source = preg_replace_callback(
				'/([?&#])t=[^&#]*(&|(?=#|$))/',
				static fn( array $match ): string => '&' === $match[2] ? $match[1] : '',
				$url
			);
			$source = esc_url( $source, array( 'http', 'https' ) );

			if ( 'plyr' === $player && $provider ) {
				$output = sprintf(
					'<div data-plyr-provider="%1$s" data-plyr-embed-id="%2$s" class="plyr__video-embed drppsm-video-player video-%1$s"%3$s></div>',
					esc_attr( $provider ),
					$source,
					$attrs
				);
			} else {
				$class  = 'mediaelement' === $player ? ' mejs__player' : '';
				$output = '<video controls preload="metadata" class="drppsm-video-player' . $class . '"' . $attrs . '>';
				$output .= '<source src="' . $source . '"></video>';
			}
		}

		/**
		 * Allows changing of the video player to any HTML.
		 *
		 * @param string $output Video player HTML.
		 * @param string $url    Video source URL.
		 */
		return apply_filters( 'drppsm_video_player', $output, $url );
	}

	/**
	 * Renders the audio player.
	 *
	 * @param int|string $source The ID of the sermon, or alternatively, the URL or the attachment ID of the audio file.
	 * @param int        $seek   Seek to specific second in audio file.
	 *
	 * @return string|null Audio player HTML or null if no valid audio was supplied.
	 * @since 1.0.0
	 */
	public static function render_audio( $source = '', $seek = null ): ?string {
		// For later filtering.
		$source_orig = $source;

		// Check if it's a sermon or attachment ID.
		if ( is_numeric( $source ) ) {
			$object = get_post( $source );

			if ( ! $object ) {
				return null;
			}

			switch ( $object->post_type ) {
				case DRPPSM_PT_SERMON:
					$sermon_audio_id     = get_sermon_meta( SermonMeta::AUDIO . '_id', $object );
					$sermon_audio_url    = get_sermon_meta( SermonMeta::AUDIO, $object );
					$sermon_audio_url_wp = $sermon_audio_id ? wp_get_attachment_url( intval( $sermon_audio_id ) ) : false;

					$source = $sermon_audio_id && $sermon_audio_url_wp ? $sermon_audio_url_wp : $sermon_audio_url;
					break;
				case 'attachment':
					$source = wp_get_attachment_url( $object->ID );
					break;
				default:
					return null;
			}
		}

		// Check if set.
		if ( ! is_string( $source ) || '' === esc_url( $source, array( 'http', 'https' ) ) ) {
			return null;
		}

		// Get the current player.
		$player = strtolower( Settings::get( Settings::PLAYER ) );

		switch ( strtolower( $player ) ) {
			case 'wordpress': // phpcs:ignore
				$attr = array(
					'src'     => esc_url_raw( $source, array( 'http', 'https' ) ),
					'preload' => 'none',
				);

				$output = wp_audio_shortcode( $attr );
				break;
			default:
				$extra_settings = '';

				if ( is_numeric( $seek ) ) {
					// Sanitation just in case.
					$extra_settings = 'data-plyr_seek=\'' . intval( $seek ) . '\'';
				}

				$output = '';

				$output .= '<audio controls preload="metadata" class="drppsm-player ' . ( 'mediaelement' === $player ? 'mejs__player' : '' ) . '" ' . $extra_settings . '>';
				$output .= '<source src="' . esc_url( $source, array( 'http', 'https' ) ) . '" type="audio/mpeg">';
				$output .= '</audio>';

				break;
		}

		/**
		 * Allows changing of the audio player to any HTML.
		 *
		 * @param string     $output      Audio player HTML.
		 * @param string     $source      Audio source URL.
		 * @param int|string $source_orig The original source parameter.
		 * @since 1.0.0
		 */
		return apply_filters( 'drppsm_audio_player', $output, $source, $source_orig );
	}

	/**
	 * Allow one HTTPS iframe from a supported video provider.
	 */
	public static function sanitize_video_embed( string $html ): string {
		$iframe = new \WP_HTML_Tag_Processor( $html );
		if ( ! $iframe->next_tag( 'IFRAME' ) ) {
			return '';
		}
		$src = $iframe->get_attribute( 'src' );
		if ( ! is_string( $src ) || 'https' !== strtolower( (string) wp_parse_url( $src, PHP_URL_SCHEME ) ) || ! self::get_video_provider( $src ) || $iframe->next_tag( 'IFRAME' ) ) {
			return '';
		}

		return wp_kses(
			$html,
			array(
				'iframe' => array_fill_keys(
					array( 'src', 'title', 'width', 'height', 'class', 'allow', 'allowfullscreen', 'loading', 'referrerpolicy' ),
					true
				),
			),
			array( 'https' )
		);
	}

	/**
	 * Identify a supported video provider from the URL host.
	 */
	private static function get_video_provider( string $url ): ?string {
		$host = strtolower( (string) wp_parse_url( $url, PHP_URL_HOST ) );
		foreach ( array( 'facebook.com' => 'facebook', 'youtube.com' => 'youtube', 'youtu.be' => 'youtube', 'youtube-nocookie.com' => 'youtube', 'vimeo.com' => 'vimeo' ) as $domain => $provider ) {
			if ( $host === $domain || str_ends_with( $host, '.' . $domain ) ) {
				return $provider;
			}
		}
		return null;
	}

	/**
	 * Read a start time in seconds, hours/minutes/seconds, or colon notation.
	 */
	private static function get_media_url_seconds( string $url ): ?int {
		foreach ( array( PHP_URL_QUERY, PHP_URL_FRAGMENT ) as $component ) {
			wp_parse_str( (string) wp_parse_url( $url, $component ), $params );
			if ( isset( $params['t'] ) && is_string( $params['t'] ) ) {
				$time = $params['t'];
				if ( ctype_digit( $time ) ) {
					return (int) $time;
				}
				if ( preg_match( '/^(?:(\d{1,9})h)?(?:(\d{1,9})m)?(?:(\d{1,9})s)?$/D', $time, $parts ) && '' !== $time ) {
					return (int) ( $parts[1] ?? 0 ) * HOUR_IN_SECONDS + (int) ( $parts[2] ?? 0 ) * MINUTE_IN_SECONDS + (int) ( $parts[3] ?? 0 );
				}
				if ( preg_match( '/^(?:\d{1,9}:){1,2}\d{1,9}$/D', $time ) ) {
					$seconds = 0;
					foreach ( explode( ':', $time ) as $part ) {
						$seconds = $seconds * MINUTE_IN_SECONDS + (int) $part;
					}
					return $seconds;
				}
			}
		}
		return null;
	}
}
