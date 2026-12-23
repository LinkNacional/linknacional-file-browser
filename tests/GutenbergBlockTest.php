<?php
/**
 * Bloco Gutenberg "Document Library" (issue #5).
 *
 * O bloco é dinâmico: o editor só guarda os atributos e o PHP renderiza o
 * mesmo container `.linknacional-filebrowser-public` do shortcode
 * `[linkn_filebrowser]`. Sem isso, uma página em tema de blocos não tinha como
 * inserir a biblioteca sem abrir o editor de código do bloco de shortcode.
 *
 * @package LinkNacional\Filebrowser\Tests
 */

namespace LinkNacional\Filebrowser\Tests;

use WP_Block_Type_Registry;
use WP_UnitTestCase;

class GutenbergBlockTest extends WP_UnitTestCase {

	const BLOCK_NAME = 'linknacional/file-browser';

	public function test_block_type_is_registered_as_dynamic() {
		$registered = WP_Block_Type_Registry::get_instance()->get_registered( self::BLOCK_NAME );

		$this->assertNotNull( $registered, 'O bloco deve estar registrado.' );
		$this->assertTrue( $registered->is_dynamic(), 'O bloco deve renderizar no servidor.' );
		$this->assertNotEmpty( $registered->attributes, 'O bloco deve expor atributos.' );
	}

	public function test_block_renders_the_file_browser_container() {
		$html = do_blocks( '<!-- wp:linknacional/file-browser /-->' );

		$this->assertStringContainsString( 'linknacional-filebrowser-public', $html );
		$this->assertStringContainsString( 'data-layout="grid"', $html );
	}

	public function test_block_attributes_reach_the_frontend_markup() {
		$html = do_blocks(
			'<!-- wp:linknacional/file-browser {"folderId":12,"layout":"list","showSearch":false,"showBreadcrumb":false,"showFolderTree":false} /-->'
		);

		$this->assertStringContainsString( 'data-folder-id="12"', $html );
		$this->assertStringContainsString( 'data-layout="list"', $html );
		$this->assertStringContainsString( 'data-show-tree="0"', $html );
		$this->assertStringNotContainsString( 'id="linknacional-search-input"', $html );
		$this->assertStringNotContainsString( 'id="linknacional-current-path"', $html );
	}

	public function test_block_matches_shortcode_output_for_the_same_options() {
		$atts = 'layout="list" show_search="false"';

		$from_shortcode = do_shortcode( '[linkn_filebrowser ' . $atts . ']' );
		$from_block     = do_blocks( '<!-- wp:linknacional/file-browser {"layout":"list","showSearch":false} /-->' );

		$this->assertSame( $this->normalize( $from_shortcode ), $this->normalize( $from_block ) );
	}


	public function test_block_declares_an_example_for_the_inserter_preview() {
		$registered = WP_Block_Type_Registry::get_instance()->get_registered( self::BLOCK_NAME );

		$this->assertNotEmpty( $registered->example, 'O bloco deve declarar example para o inserter renderizar o preview.' );
		$this->assertIsArray( $registered->example, 'O example deve ser a estrutura do metadata.' );
		$this->assertNotEmpty( $registered->example['attributes'] ?? array(), 'O example precisa de atributos iniciais.' );
		$this->assertSame( 'grid', $registered->example['attributes']['layout'] ?? null, 'O preview deve iniciar no layout padrão.' );
		$this->assertNotEmpty( $registered->example['viewportWidth'] ?? null, 'O preview do inserter precisa de viewportWidth.' );
	}

	public function test_editor_script_depends_on_server_side_render() {
		$registered = WP_Block_Type_Registry::get_instance()->get_registered( self::BLOCK_NAME );
		$this->assertNotEmpty( $registered->editor_script_handles, 'O bloco deve registrar o script do editor.' );

		global $wp_scripts;
		$handle = $registered->editor_script_handles[0];
		$this->assertContains( 'wp-server-side-render', $wp_scripts->registered[ $handle ]->deps, 'O preview do editor deve usar ServerSideRender.' );
	}

	public function test_preview_assets_are_enqueued_for_the_editor_canvas() {
		$renderer = new \LinkNacional\Filebrowser\Public\LinkNacionalFilebrowserPublic( 'linknacional-file-browser', LINKNACIONAL_FILEBROWSER_VERSION );
		$blocks   = new \LinkNacional\Filebrowser\Includes\LinkNacionalFilebrowserBlocks( $renderer );

		$this->assertTrue( method_exists( $blocks, 'enqueue_preview_assets' ), 'O bloco deve expor o carregamento dos assets do preview.' );

		wp_dequeue_style( 'linknacional-file-browser' );
		wp_dequeue_script( 'linknacional-file-browser' );
		$blocks->enqueue_preview_assets();

		$this->assertTrue( wp_style_is( 'linknacional-file-browser', 'enqueued' ), 'O CSS público deve entrar no canvas do editor.' );
		$this->assertTrue( wp_script_is( 'linknacional-file-browser', 'enqueued' ), 'O JS público deve entrar no canvas do editor.' );
		$data = wp_scripts()->get_data( 'linknacional-file-browser', 'data' );
		$this->assertStringContainsString( 'linknacional_public_ajax', (string) $data, 'O JS público precisa do localize no editor.' );
	}


	public function test_editor_loading_reuses_the_library_loading_state() {
		$script = file_get_contents( dirname( __DIR__ ) . '/includes/block/editor.js' );

		$this->assertStringContainsString( 'lnfb-loading', $script, 'O placeholder deve usar o loading padrão da biblioteca.' );
		$this->assertStringNotContainsString( 'lnfb-block-editor-summary', $script, 'O placeholder não deve exibir o card de resumo antes do preview.' );
		$this->assertStringContainsString( 'Loading the document library preview', $script, 'A mensagem de carregamento do preview deve permanecer.' );
	}

	public function test_editor_loading_styles_cover_initial_and_update_states() {
		$css = file_get_contents( dirname( __DIR__ ) . '/includes/block/editor.css' );

		$this->assertStringContainsString( '.lnfb-editor-loading-box', $css, 'O estado inicial precisa de uma caixa de loading.' );
		$this->assertStringContainsString( '.lnfb-editor-loading-veil', $css, 'A troca de configuração precisa de um véu de loading sobre o preview anterior.' );
	}


	public function test_editor_script_translations_point_to_the_plugin_languages() {
		$registered = WP_Block_Type_Registry::get_instance()->get_registered( self::BLOCK_NAME );
		$handle     = $registered->editor_script_handles[0];

		$script = wp_scripts()->registered[ $handle ];
		$this->assertSame( 'linknacional-file-browser', $script->textdomain, 'O script do editor deve usar o text domain do plugin.' );
		$this->assertStringContainsString( 'languages', (string) $script->translations_path, 'As traduções devem apontar para a pasta languages do plugin.' );
	}

	/**
	 * Remove espaços entre tags para comparar só a estrutura.
	 *
	 * @param string $html
	 * @return string
	 */
	private function normalize( $html ) {
		return trim( preg_replace( '/>\s+</', '><', $html ) );
	}
}
