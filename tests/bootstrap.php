<?php
/**
 * Bootstrap dos testes integrados (WP PHPUnit).
 *
 * O plugin é carregado em `muplugins_loaded` para que os hooks de `init`
 * (shortcode e bloco Gutenberg) sejam registrados antes do WordPress terminar
 * de subir.
 *
 * @package LinkNacional\Filebrowser\Tests
 */

if ( ! defined( 'WP_TESTS_CONFIG_FILE_PATH' ) ) {
	define( 'WP_TESTS_CONFIG_FILE_PATH', dirname( __DIR__ ) . '/tests/wp-tests-config.php' );
}

if ( ! defined( 'WP_TESTS_PHPUNIT_POLYFILLS_PATH' ) ) {
	define(
		'WP_TESTS_PHPUNIT_POLYFILLS_PATH',
		dirname( __DIR__ ) . '/vendor/yoast/phpunit-polyfills/phpunitpolyfills-autoload.php'
	);
}

require_once dirname( __DIR__ ) . '/vendor/wp-phpunit/wp-phpunit/includes/functions.php';

tests_add_filter(
	'muplugins_loaded',
	static function () {
		require_once dirname( __DIR__ ) . '/linknacional-file-browser.php';
	}
);

require_once dirname( __DIR__ ) . '/vendor/wp-phpunit/wp-phpunit/includes/bootstrap.php';
