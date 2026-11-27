# Sermon Beacon

Publish sermon recordings and notes on your WordPress site. Organize sermons by series, preacher, Bible book, topic, or service type, and display them in a sermon archive or on a page.

## Installation

- WordPress 6.4 or later
- PHP 8.3 or later

In WordPress admin, go to **Plugins → Add New Plugin → Upload Plugin**, select the plugin ZIP, and activate **Sermon Beacon**. For a manual installation, place the `sermon-beacon` directory in `wp-content/plugins/` and activate it from the **Plugins** screen. The installable ZIP includes the runtime dependencies.

If you installed an earlier ZIP, deactivate that copy before activating the new one. Existing sermons, settings, and shortcodes carry over.

## Publish a sermon

1. In the **Sermons** menu, add a sermon and enter its title, date, and Scripture reference.
2. In **Sermon Files**, upload an audio recording, enter a video URL, or attach a PDF with the sermon notes.
3. Assign a series, preacher, or other categories as needed and publish the sermon.

To display sermons on a page, add a Shortcode block with one of these shortcodes.

| Shortcode                 | Displays                              |
| ------------------------- | ------------------------------------- |
| `[drppsm_sermon_archive]` | A sermon list                         |
| `[drppsm_sorting]`        | Sermon sorting and filtering controls |
| `[drppsm_series]`         | A grid of sermon series               |

## Development

From the plugin directory, install Composer dependencies with `composer install`. After adding or moving a PHP class, regenerate the authoritative class map with `composer dump-autoload -a`. [Composer autoloader documentation](https://getcomposer.org/doc/articles/autoloader-optimization.md#optimization-level-2-a-authoritative-class-maps)

### Running tests

The PHPUnit suite runs against WordPress and exercises database writes, uploads,
and theme changes. Use a dedicated test installation with its own database and
uploads directory. Install and activate this checkout there, and make a block
theme and a classic theme available. The bootstrap seeds its sermon, series,
and image fixtures automatically.

Use PHP 8.3 or later and PHPUnit 11. Put `phpunit` on your PATH or point
`PHPUNIT_BIN` to the PHPUnit 11 PHAR. Run the suite from the plugin directory.

```sh
PSM_TEST_WP_PATH=/path/to/test-wordpress tests/phpunit
PSM_TEST_WP_PATH=/path/to/test-wordpress tests/phpunit --filter BibleLoaderTest
```

For line coverage, enable Xdebug or PCOV in the PHP CLI. With Xdebug enabled, run:

```sh
XDEBUG_MODE=coverage PSM_TEST_WP_PATH=/path/to/test-wordpress tests/phpunit --coverage-text --coverage-html tests/reports
```

## Preparing a WordPress.org release

To change the display name, update the plugin header in the main PHP file and the title in `readme.txt`. WordPress admin screens use the display name from the header. Keep the `sermon-beacon` slug and translation domain stable after publication.


1. Update the version in the main plugin file and the stable tag in the directory-format readme together. [WordPress readme guide](https://developer.wordpress.org/plugins/wordpress-org/how-your-readme-txt-works/)
2. From the plugin directory, run `bash bin/build-release /absolute/path/to/sermon-beacon.zip`. The script stages runtime files and bundled dependencies and requires Composer, tar, and zip.
3. Install that ZIP on a clean WordPress site, run Plugin Check, and verify sermon editing, playback, archives, and shortcodes with a classic theme and a block theme. [Plugin Check](https://wordpress.org/plugins/plugin-check/)
4. Upload the tested ZIP to the WordPress.org Plugin Directory for review. [Submit a plugin](https://wordpress.org/plugins/developers/add/)
