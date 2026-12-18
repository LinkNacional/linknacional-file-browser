/**
 * Editor script for the "Document Library" block.
 *
 * The block is dynamic (rendered in PHP by the same renderer used by the
 * `[linkn_filebrowser]` shortcode). The canvas renders the real library
 * through ServerSideRender, with a loading placeholder while the preview
 * (or a configuration change) resolves.
 */
( function ( blocks, element, blockEditor, components, i18n, ServerSideRender ) {
	'use strict';

	var el = element.createElement;
	var __ = i18n.__;
	var useBlockProps = blockEditor.useBlockProps;
	var InspectorControls = blockEditor.InspectorControls;
	var PanelBody = components.PanelBody;
	var ToggleControl = components.ToggleControl;
	var SelectControl = components.SelectControl;
	var TextControl = components.TextControl;

	function LoadingPlaceholder( props ) {
		var content = el(
			'div',
			{ className: 'lnfb-loading lnfb-editor-loading' },
			el( 'span', { className: 'lnfb-editor-spinner', 'aria-hidden': 'true' } ),
			el( 'span', { className: 'lnfb-editor-loading-text' }, __( 'Loading the document library preview…', 'linknacional-file-browser' ) )
		);

		/* A configuration change re-renders the block: keep the previous
		   preview visible under a light veil instead of flashing a blank box. */
		if ( props.children ) {
			return el(
				'div',
				{ className: 'lnfb-editor-loading-veil' },
				props.children,
				el( 'div', { className: 'lnfb-editor-loading-overlay' }, content )
			);
		}

		return el(
			'div',
			{ className: 'lnfb-editor-loading-box' },
			content
		);
	}

	function Edit( props ) {
		var attributes = props.attributes;
		var setAttributes = props.setAttributes;
		var blockProps = useBlockProps( { className: 'lnfb-block-editor' } );

		var inspector = el(
			InspectorControls,
			null,
			el(
				PanelBody,
				{ title: __( 'Document Library settings', 'linknacional-file-browser' ), initialOpen: true },
				el( SelectControl, {
					label: __( 'Layout', 'linknacional-file-browser' ),
					value: attributes.layout,
					options: [
						{ label: __( 'Grid', 'linknacional-file-browser' ), value: 'grid' },
						{ label: __( 'List', 'linknacional-file-browser' ), value: 'list' }
					],
					onChange: function ( value ) {
						setAttributes( { layout: value } );
					}
				} ),
				el( ToggleControl, {
					label: __( 'Show search', 'linknacional-file-browser' ),
					checked: !! attributes.showSearch,
					onChange: function ( value ) {
						setAttributes( { showSearch: value } );
					}
				} ),
				el( ToggleControl, {
					label: __( 'Show breadcrumb', 'linknacional-file-browser' ),
					checked: !! attributes.showBreadcrumb,
					onChange: function ( value ) {
						setAttributes( { showBreadcrumb: value } );
					}
				} ),
				el( ToggleControl, {
					label: __( 'Show folder tree', 'linknacional-file-browser' ),
					checked: !! attributes.showFolderTree,
					onChange: function ( value ) {
						setAttributes( { showFolderTree: value } );
					}
				} ),
				el( TextControl, {
					label: __( 'Start folder (name or path)', 'linknacional-file-browser' ),
					help: __( 'Leave empty to start at the top-level Home.', 'linknacional-file-browser' ),
					value: attributes.root || '',
					onChange: function ( value ) {
						setAttributes( { root: value } );
					}
				} ),
				el( TextControl, {
					label: __( 'Hide folders (comma-separated)', 'linknacional-file-browser' ),
					help: __( 'Folder names or paths hidden from the library.', 'linknacional-file-browser' ),
					value: attributes.exclude || '',
					onChange: function ( value ) {
						setAttributes( { exclude: value } );
					}
				} ),
				el( TextControl, {
					label: __( 'Folder ID', 'linknacional-file-browser' ),
					help: __( 'Numeric folder ID; overrides the start folder when set.', 'linknacional-file-browser' ),
					type: 'number',
					min: 0,
					value: attributes.folderId || 0,
					onChange: function ( value ) {
						setAttributes( { folderId: parseInt( value, 10 ) || 0 } );
					}
				} )
			)
		);

		return el(
			element.Fragment,
			null,
			inspector,
			el(
				'div',
				blockProps,
				el( ServerSideRender, {
					block: 'linknacional/file-browser',
					attributes: attributes,
					LoadingResponsePlaceholder: LoadingPlaceholder
				} )
			)
		);
	}

	blocks.registerBlockType( 'linknacional/file-browser', {
		edit: Edit,
		save: function () {
			return null;
		}
	} );
} )(
	window.wp.blocks,
	window.wp.element,
	window.wp.blockEditor,
	window.wp.components,
	window.wp.i18n,
	window.wp.serverSideRender
);
