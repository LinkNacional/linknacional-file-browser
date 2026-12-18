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
