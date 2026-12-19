import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps } from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';

// Otázky závisí na konkrétním produktu, v editoru šablony proto jen popis místo náhledu.
function Edit() {
	return (
		<div { ...useBlockProps( { className: 'vc-faq-placeholder' } ) }>
			<h2>{ __( 'FAQ', 'vvoleman-core' ) }</h2>
			<p>
				{ __(
					'The site shows questions from the product category (Products → Categories) and from the product\'s FAQ tab.',
					'vvoleman-core'
				) }
			</p>
		</div>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
