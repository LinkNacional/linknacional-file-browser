<?php
/**
 * Página de configuração do plugin (admin).
 *
 * A aba Ajuda precisa ensinar o bloco Gutenberg (issue #5) e o shortcode,
 * a tabela de atributos não pode estourar o card e os padrões precisam
 * bater com o shortcode_atts real.
 *
 * @package LinkNacional\Filebrowser\Tests
 */

namespace LinkNacional\Filebrowser\Tests;

use LinkNacional\Filebrowser\Admin\LinkNacionalFilebrowserAdmin;
use WP_UnitTestCase;

class AdminPageTest extends WP_UnitTestCase {

	/**
	 * Render the presentational partial with prepared view data.
	 *
	 * @param array $overrides View data overrides.
	 * @return string
	 */
	private function render_admin_page( $overrides = array() ) {
		$data = array_merge(
			array(
				'title'                 => 'Document Library',
				'shortcode'             => '[linkn_filebrowser]',
				'migration_available'   => false,
				'allowed_extensions'    => '.pdf',
				'max_upload_size_label' => '8 MB',
			),
			$overrides
		);

		ob_start();
		require dirname( __DIR__ ) . '/admin/partials/linknacional-filebrowser-admin-display.php';

		return ob_get_clean();
	}

	public function test_help_tab_teaches_the_block_and_the_shortcode() {
		$html  = $this->render_admin_page();
		$start = strpos( $html, 'data-panel="help"' );
		$this->assertNotFalse( $start, 'A aba Ajuda deve existir.' );
		$help = substr( $html, $start );

		$this->assertStringContainsString( 'Document Library', $help, 'A aba Ajuda deve citar o bloco Document Library.' );
		$this->assertStringContainsString( 'block', strtolower( $help ), 'A aba Ajuda deve ensinar o caminho do bloco.' );
		$this->assertStringContainsString( '[linkn_filebrowser]', $help, 'A caixa do shortcode deve continuar na Ajuda.' );
	}

	public function test_subtitle_mentions_the_block_and_the_shortcode() {
		$html     = $this->render_admin_page();
		$subtitle = substr( $html, strpos( $html, 'lkn-fb-subtitle' ), 320 );

		$this->assertStringContainsString( 'block', strtolower( $subtitle ), 'O subtítulo deve mencionar o bloco.' );
		$this->assertStringContainsString( 'shortcode', strtolower( $subtitle ), 'O subtítulo deve mencionar o shortcode.' );
	}

	public function test_attribute_defaults_match_the_shortcode() {
		$html = $this->render_admin_page();

		$this->assertStringNotContainsString( '<tr><td><code>root</code></td><td><code>0</code></td>', $html, 'O padrão de root no código é vazio, não 0.' );
		$this->assertStringNotContainsString( '<tr><td><code>exclude</code></td><td><code>[]</code></td>', $html, 'O padrão de exclude no código é vazio, não [].' );
		$this->assertStringContainsString( '<tr><td><code>root</code></td><td><code>—</code></td>', $html, 'root deve aparecer com padrão vazio.' );
	}

	public function test_attributes_card_spans_the_full_help_row() {
		$html = $this->render_admin_page();

		$this->assertStringContainsString( 'lkn-fb-card lkn-fb-card--wide', $html, 'O card da tabela precisa da classe de largura total.' );

		$css = file_get_contents( dirname( __DIR__ ) . '/admin/css/linknacional-filebrowser-admin.css' );
		$this->assertStringContainsString( '.lkn-fb-card--wide', $css, 'O CSS deve definir o card largo.' );
		$this->assertStringContainsString( 'grid-column: 1 / -1', $css, 'O card largo deve ocupar a linha inteira do grid.' );
		$this->assertStringContainsString( 'min-width: 0', $css, 'Itens do grid precisam de min-width: 0 para não estourar.' );
	}


	public function test_help_grid_has_no_empty_column_on_desktop() {
		$css = file_get_contents( dirname( __DIR__ ) . '/admin/css/linknacional-filebrowser-admin.css' );

		$this->assertStringContainsString( 'grid-template-columns: repeat(2, minmax(0, 1fr))', $css, 'O grid da Ajuda deve ter duas colunas; com auto-fit sobram três e a terceira fica vazia ao lado dos dois cards.' );
		$this->assertStringNotContainsString( 'minmax(320px, 1fr)', $css, 'O minmax(320px) cria uma coluna extra vazia no desktop.' );
	}

	public function test_menu_and_heading_use_the_new_plugin_name() {
		wp_set_current_user( self::factory()->user->create( array( 'role' => 'administrator' ) ) );

		$admin = new LinkNacionalFilebrowserAdmin( 'linknacional-file-browser', '1.1.1' );
		$admin->add_admin_menu();

		global $menu;
		$labels = array_map(
			static function ( $item ) {
				return isset( $item[0] ) ? wp_strip_all_tags( $item[0] ) : '';
			},
			$menu
		);

		$this->assertContains( 'Document Library', $labels, 'O menu deve usar o nome Document Library.' );

		ob_start();
		$admin->admin_page();
		$page = ob_get_clean();

		$this->assertMatchesRegularExpression( '/<h1>[^<]*Document Library[^<]*<\/h1>/', $page, 'O H1 deve usar o nome Document Library.' );
	}
}
