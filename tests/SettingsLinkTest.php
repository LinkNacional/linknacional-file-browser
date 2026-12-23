<?php
/**
 * Link "Settings" na linha do plugin (tela de plugins), ao lado das ações.
 *
 * @package LinkNacional\Filebrowser\Tests
 */

namespace LinkNacional\Filebrowser\Tests;

use WP_UnitTestCase;

class SettingsLinkTest extends WP_UnitTestCase {

	private function filter_links( $links = array( 'deactivate' => '<a href="#">Deactivate</a>' ) ) {
		return apply_filters(
			'plugin_action_links_' . plugin_basename( LINKNACIONAL_FILEBROWSER_PLUGIN_PATH . 'linknacional-file-browser.php' ),
			$links
		);
	}

	public function test_settings_link_points_to_the_plugin_admin_page() {
		$links = $this->filter_links();

		$this->assertArrayHasKey( 'settings', $links, 'O filtro plugin_action_links deve adicionar o link de configurações.' );
		$this->assertStringContainsString( 'admin.php?page=linknacional-filebrowser', $links['settings'], 'O link deve apontar para a página de configurações do plugin.' );
		$this->assertStringContainsString( 'Settings', $links['settings'], 'O texto do link deve ser Settings.' );
		$this->assertStringContainsString( 'href=', $links['settings'], 'O link precisa ser um <a href>.' );
	}

	public function test_settings_link_keeps_the_deactivate_action() {
		$links = $this->filter_links();

		$this->assertArrayHasKey( 'deactivate', $links, 'A ação Desativar deve continuar na linha.' );
		$this->assertSame( '<a href="#">Deactivate</a>', $links['deactivate'], 'O link Desativar não pode ser alterado.' );
	}
}
