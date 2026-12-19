import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl, ToggleControl } from '@wordpress/components';
import { useEntityRecords } from '@wordpress/core-data';
import ServerSideRender from '@wordpress/server-side-render';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';

function Edit( { name, attributes, setAttributes } ) {
	const { records: categories } = useEntityRecords( 'taxonomy', 'product_cat', { per_page: -1, hide_empty: false } );
	const options = ( categories ?? [] ).map( ( term ) => ( { label: term.name, value: term.slug } ) );

	return (
		<div { ...useBlockProps() }>
			<InspectorControls>
				<PanelBody title={ __( 'Ceník', 'annalou-core' ) }>
					<SelectControl
						label={ __( 'Kategorie produktů', 'annalou-core' ) }
						value={ attributes.category }
						options={ options.length ? options : [ { label: attributes.category, value: attributes.category } ] }
						onChange={ ( category ) => setAttributes( { category } ) }
						__nextHasNoMarginBottom
						__next40pxDefaultSize
					/>
					<ToggleControl
						label={ __( 'Název odkazuje na produkt (poukaz)', 'annalou-core' ) }
						checked={ attributes.linkToProduct }
						onChange={ ( linkToProduct ) => setAttributes( { linkToProduct } ) }
						__nextHasNoMarginBottom
					/>
				</PanelBody>
			</InspectorControls>
			<ServerSideRender block={ name } attributes={ attributes } skipBlockSupportAttributes />
		</div>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
