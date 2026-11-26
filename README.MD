# Proclaim Sermon Manager
Wordpress plugin for managing sermons.

### DEV Notes

#### Composer - Optimization Level 2/A: Authoritative class maps
---
* [See Autoloader Optimizations](https://getcomposer.org/doc/articles/autoloader-optimization.md#optimization-level-2-a-authoritative-class-maps)

* composer dump-autoload -a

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
