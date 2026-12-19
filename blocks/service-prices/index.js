import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps } from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';
import './style.scss';

// Ceny se čtou z variant produktu na serveru; v editoru stačí ukázka tvaru.
function Edit() {
	return (
		<ul { ...useBlockProps( { className: 'vc-prices' } ) }>
			<li>
				<span className="vc-prices__label">{ __( '60 min', 'vvoleman-core' ) }</span>
				<span className="vc-prices__amount">{ __( '$10', 'vvoleman-core' ) }</span>
			</li>
			<li>
				<span className="vc-prices__label">{ __( '90 min', 'vvoleman-core' ) }</span>
				<span className="vc-prices__amount">{ __( '$15', 'vvoleman-core' ) }</span>
			</li>
		</ul>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
