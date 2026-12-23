<?php

namespace LinkNacional\Filebrowser\Includes;

use LinkNacional\Filebrowser\Public\LinkNacionalFilebrowserPublic;

/**
 * Gutenberg block "Document Library" (issue #5).
 *
 * Dynamic block: the editor stores only the attributes and the server renders
 * the same `.linknacional-filebrowser-public` container produced by the
 * `[linkn_filebrowser]` shortcode, through the same renderer.
 */
class LinkNacionalFilebrowserBlocks {

	/**
	 * Shortcode renderer shared with the block.
	 *
	 * @var LinkNacionalFilebrowserPublic
	 */
	private $renderer;

	public function __construct( LinkNacionalFilebrowserPublic $renderer ) {
		$this->renderer = $renderer;
	}

	/**
	 * Register the block from its block.json metadata.
	 * Hook: init.
	 */
	public function register_blocks() {
		$metadata_dir = LINKNACIONAL_FILEBROWSER_PLUGIN_PATH . 'includes/block';

		if ( ! function_exists( 'register_block_type' ) || ! file_exists( $metadata_dir . '/block.json' ) ) {
			return;
		}

		register_block_type(
			$metadata_dir,
			array( 'render_callback' => array( $this, 'render_block' ) )
		);

		if ( function_exists( 'wp_set_script_translations' ) ) {
			wp_set_script_translations(
				generate_block_asset_handle( 'linknacional/file-browser', 'editorScript' ),
				'linknacional-file-browser',
				LINKNACIONAL_FILEBROWSER_PLUGIN_PATH . 'languages'
			);
		}
	}

	/**
	 * Render the block through the shortcode renderer.
	 *
	 * @param array    $attributes Block attributes.
	 * @param string   $content    Saved content (unused: dynamic block).
	 * @param mixed    $block      Block instance (unused).
	 * @return string
	 */
	public function render_block( $attributes, $content = '', $block = null ) {
		$attributes = is_array( $attributes ) ? $attributes : array();

		$layout = isset( $attributes['layout'] ) ? sanitize_key( (string) $attributes['layout'] ) : 'grid';
		$layout = in_array( $layout, array( 'grid', 'list' ), true ) ? $layout : 'grid';

		$atts = array(
			'folder_id'       => isset( $attributes['folderId'] ) ? absint( $attributes['folderId'] ) : 0,
			'root'            => isset( $attributes['root'] ) ? sanitize_text_field( (string) $attributes['root'] ) : '',
			// phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude -- Block attribute name, not a WP_Query/get_posts() parameter.
			'exclude'         => isset( $attributes['exclude'] ) ? sanitize_text_field( (string) $attributes['exclude'] ) : '',
			'show_search'     => ! empty( $attributes['showSearch'] ) ? 'true' : 'false',
			'show_breadcrumb' => ! empty( $attributes['showBreadcrumb'] ) ? 'true' : 'false',
			'show_folder_tree' => ! empty( $attributes['showFolderTree'] ) ? 'true' : 'false',
			'layout'          => $layout,
		);

		return $this->renderer->render_filebrowser_shortcode( $atts );
	}

	/**
	 * Enqueue the public assets inside the block editor canvas.
	 *
	 * Hook: enqueue_block_assets. Core collects the iframed editor assets by
	 * firing this action with the editor scripts flag forced off, so this is
	 * where the public CSS/JS and the localized strings enter the canvas
	 * without loading on every admin screen.
	 */
	public function enqueue_editor_preview_assets() {
		if ( ! is_admin() ) {
			return;
		}
		if ( ! has_filter( 'should_load_block_editor_scripts_and_styles', '__return_false' ) ) {
			return;
		}
		$this->enqueue_preview_assets();
	}

	/**
	 * Enqueue the same CSS/JS/localized strings used by the shortcode.
	 */
	public function enqueue_preview_assets() {
		$this->renderer->enqueue_public_assets();
	}
}
