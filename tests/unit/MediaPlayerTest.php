<?php
/**
 * Integration tests for sermon audio and video rendering.
 *
 * @package DRPPSM\Tests
 */

namespace DRPPSM\Tests;

use DRPPSM\MediaPlayer;
use DRPPSM\SermonMeta;
use DRPPSM\Settings;
use PHPUnit\Framework\Attributes\DataProvider;

class MediaPlayerTest extends BaseTest {

	private string $original_player;

	protected function setUp(): void {
		parent::setUp();
		$this->original_player = Settings::get( Settings::PLAYER );
		Settings::set( Settings::PLAYER, 'plyr' );
	}

	protected function tearDown(): void {
		Settings::set( Settings::PLAYER, $this->original_player );
		wp_dequeue_script( 'drppsm-fb-video' );
		parent::tearDown();
	}

	public function test_rejects_invalid_media_sources(): void {
		$this->assertSame( '', MediaPlayer::render_video( array() ) );
		$this->assertSame( '', MediaPlayer::render_video( 'ftp://example.com/sermon.mp4' ) );
		$this->assertNull( MediaPlayer::render_audio( '' ) );
		$this->assertNull( MediaPlayer::render_audio( PHP_INT_MAX ) );
		$this->assertNull( MediaPlayer::render_audio( 'ftp://example.com/sermon.mp3' ) );
	}

	#[DataProvider( 'video_start_times' )]
	public function test_preserves_embed_options_and_reads_start_time( string $time, int $seconds ): void {
		$url  = 'https://www.youtube.com/watch?v=example&t=' . $time . '&list=collection';
		$html = MediaPlayer::render_video( $url );
		$this->assertStringContainsString( 'data-plyr-provider="youtube"', $html );
		$this->assertStringContainsString( 'data-plyr_seek="' . $seconds . '"', $html );
		$this->assertStringContainsString( 'v=example&#038;list=collection', $html );
		$this->assertStringNotContainsString( 't=' . $time . '&', $html );
	}

	public static function video_start_times(): array {
		return array(
			'seconds'        => array( '145', 145 ),
			'minutes only'   => array( '2m', 120 ),
			'unit suffixes'  => array( '1h2m3s', 3723 ),
			'colon notation' => array( '1:02:03', 3723 ),
		);
	}

	public function test_provider_matching_and_facebook_defaults(): void {
		$vimeo = MediaPlayer::render_video( 'https://player.vimeo.com/video/123' );
		$this->assertStringContainsString( 'data-plyr-provider="vimeo"', $vimeo );

		$direct = MediaPlayer::render_video( 'https://example.com/videos/youtube.com.mp4', false, 'https://example.com/cover.jpg?x=1&y=2' );
		$this->assertStringContainsString( '<video ', $direct );
		$this->assertStringContainsString( 'data-poster="https://example.com/cover.jpg?x=1&#038;y=2"', $direct );

		$facebook = MediaPlayer::render_video( 'https://www.facebook.com/example/videos/123' );
		$this->assertStringContainsString( 'data-width="600" data-allowfullscreen="true"', $facebook );
		$this->assertTrue( wp_script_is( 'drppsm-fb-video', 'enqueued' ) );

		$facebook = MediaPlayer::render_video( 'https://www.facebook.com/example/videos/123?width=400&fullscreen=no' );
		$this->assertStringContainsString( 'data-width="400" data-allowfullscreen="false"', $facebook );
		$this->assertStringContainsString( 'width=400&#038;fullscreen=no', $facebook );
	}

	public function test_sanitizes_legacy_iframes_from_supported_providers(): void {
		$youtube = '<iframe src="https://www.youtube-nocookie.com/embed/example" title="Sermon recording" allowfullscreen></iframe>';
		$this->assertStringContainsString( 'src="https://www.youtube-nocookie.com/embed/example"', MediaPlayer::sanitize_video_embed( $youtube ) );
		$this->assertSame( '', MediaPlayer::sanitize_video_embed( '<iframe src="https://example.com/video"></iframe>' ) );
		$this->assertSame( '', MediaPlayer::sanitize_video_embed( '<iframe src="http://www.youtube.com/embed/example"></iframe>' ) );
		$this->assertSame( '', MediaPlayer::sanitize_video_embed( $youtube . $youtube ) );
	}

	public function test_renders_audio_by_sermon_id_outside_the_loop(): void {
		$sermon_id = wp_insert_post(
			array(
				'post_type'   => DRPPSM_PT_SERMON,
				'post_status' => 'publish',
				'post_title'  => 'Media player integration fixture',
			),
			true
		);
		$this->assertIsInt( $sermon_id );

		try {
			update_post_meta( $sermon_id, SermonMeta::AUDIO, 'https://example.com/sermon.mp3?x=1&y=2' );
			$html = MediaPlayer::render_audio( $sermon_id, 30 );
			$this->assertStringContainsString( 'data-plyr_seek=', $html );
			$this->assertStringContainsString( 'src="https://example.com/sermon.mp3?x=1&#038;y=2"', $html );

			Settings::set( Settings::PLAYER, 'wordpress' );
			update_post_meta( $sermon_id, SermonMeta::AUDIO, 'https://example.com/sermon.mp3' );
			$this->assertStringContainsString( 'wp-audio-shortcode', MediaPlayer::render_audio( $sermon_id ) );
			$this->assertStringContainsString( 'wp-video-shortcode', MediaPlayer::render_video( 'https://example.com/sermon.mp4' ) );
		} finally {
			wp_delete_post( $sermon_id, true );
		}
	}
}
