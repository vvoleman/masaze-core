import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps } from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';
import './style.scss';

// Ceny se čtou z variant produktu na serveru; v editoru stačí ukázka tvaru.
function Edit() {
	return (
		<ul { ...useBlockProps( { className: 'annalou-prices' } ) }>
			<li>
				<span className="annalou-prices__label">{ __( '60 min', 'annalou-core' ) }</span>
				<span className="annalou-prices__amount">{ __( '1 000 Kč', 'annalou-core' ) }</span>
			</li>
			<li>
				<span className="annalou-prices__label">{ __( '90 min', 'annalou-core' ) }</span>
				<span className="annalou-prices__amount">{ __( '1 500 Kč', 'annalou-core' ) }</span>
			</li>
		</ul>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
