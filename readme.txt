=== Sermon Beacon ===
Contributors: daryl-peterson
Donate link: https://www.buymeacoffee.com/daryl.peterson
Tags: sermons, audio, video, church, sermon archive
Requires at least: 6.4
Tested up to: 7.1
Requires PHP: 8.3
Stable tag: 1.0.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Publish sermon recordings and notes. Organize sermons by series, preacher, Bible book, topic, or service type.

== Description ==

Publish sermons with audio, video, and PDF notes. Organize them by series, preacher, Bible book, topic, or service type. The plugin provides a sermon archive and templates for both block and classic themes.

Use these shortcodes in a Shortcode block:

* [drppsm_sermon_archive] displays a sermon list.
* [drppsm_sorting] displays sermon sorting and filtering controls.
* [drppsm_series] displays a grid of sermon series.

= External services =

When an editor publishes a sermon with an external video URL or a supported iframe, the sermon page embeds the chosen service. The iframe field supports one HTTPS embed from YouTube, Vimeo, or Facebook. A viewer's browser connects to the chosen provider to display the player and may send the media URL or ID, IP address, browser information, and referrer. The providers may use cookies or similar technologies. With Plyr, YouTube receives a separate oEmbed request for the video's title and dimensions.

* [YouTube terms](https://www.youtube.com/t/terms) and [Google privacy policy](https://policies.google.com/privacy).
* [Vimeo terms](https://vimeo.com/legal) and [Vimeo privacy policy](https://vimeo.com/legal/privacy).
* [Facebook terms](https://www.facebook.com/terms.php) and [Meta privacy policy](https://www.facebook.com/privacy/policy/).

If you publish an externally hosted audio or video file, visitors' browsers connect to the host you selected to load that file. Use the WordPress Media Library for media served from your own site.

= Source code and libraries =

* [Plugin source and build instructions](https://github.com/daryl-peterson/sermon-beacon)
* [CMB2 2.11.0 source](https://github.com/CMB2/CMB2/tree/v2.11.0)
* [Plyr 3.7.8 source and MIT license](https://github.com/sampotts/plyr/tree/v3.7.8)

== Installation ==

1. Install and activate the plugin from the Plugins screen.
2. Go to Sermons and add a sermon.
3. Enter the date and Scripture reference, then attach a recording or PDF notes in Sermon Files.
4. Assign terms such as a series or preacher and publish.

== Changelog ==

= 1.0.0 =
* Initial WordPress.org release.
