import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps } from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';

// Otázky závisí na konkrétním produktu, v editoru šablony proto jen popis místo náhledu.
function Edit() {
	return (
		<div { ...useBlockProps( { className: 'annalou-faq-placeholder' } ) }>
			<h2>{ __( 'Časté dotazy', 'annalou-core' ) }</h2>
			<p>
				{ __(
					'Na webu se ukážou otázky z kategorie produktu (Produkty → Kategorie) a ze záložky Časté dotazy u produktu.',
					'annalou-core'
				) }
			</p>
		</div>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
