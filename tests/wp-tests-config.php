<?php
/**
 * Configuração de testes integrados para WP PHPUnit.
 *
 * O banco `local_tests` deve existir no MySQL do Local WP. Os testes recriam as
 * tabelas com prefixo `wptests_` e não usam o banco do site de desenvolvimento.
 *
 * @package LinkNacional\Filebrowser\Tests
 */

if ( ! defined( 'ABSPATH' ) ) {
	$candidate_root = dirname( __DIR__, 4 );

	if ( ! file_exists( $candidate_root . '/wp-load.php' ) ) {
		$candidate_root = getenv( 'LOCAL_WP_PATH' ) ?: dirname( __DIR__, 4 );
	}

	define( 'ABSPATH', rtrim( $candidate_root, '/' ) . '/' );
}

define( 'DB_NAME', getenv( 'WP_TESTS_DB_NAME' ) ?: 'local_tests' );
define( 'DB_USER', getenv( 'WP_TESTS_DB_USER' ) ?: 'root' );
define( 'DB_PASSWORD', getenv( 'WP_TESTS_DB_PASSWORD' ) ?: 'root' );
define( 'DB_HOST', getenv( 'WP_TESTS_DB_HOST' ) ?: 'localhost' );
define( 'DB_CHARSET', 'utf8' );
define( 'DB_COLLATE', '' );

$table_prefix = 'wptests_';

define( 'WP_TESTS_DOMAIN', 'example.org' );
define( 'WP_TESTS_EMAIL', 'admin@example.org' );
define( 'WP_TESTS_TITLE', 'Test Blog' );
// O wp-phpunit instala o WordPress num subprocesso; no Local o `php` do PATH
// não tem mysqli. Passe WP_PHP_BINARY com o binário do Local ao rodar a suíte.
define( 'WP_PHP_BINARY', getenv( 'WP_PHP_BINARY' ) ?: 'php' );

define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );
define( 'SAVEQUERIES', false );

foreach ( array( 'AUTH_KEY', 'SECURE_AUTH_KEY', 'LOGGED_IN_KEY', 'NONCE_KEY', 'AUTH_SALT', 'SECURE_AUTH_SALT', 'LOGGED_IN_SALT', 'NONCE_SALT' ) as $key ) {
	define( $key, 'test-salt-value' );
}
