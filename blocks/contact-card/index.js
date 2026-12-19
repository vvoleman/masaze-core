import { registerBlockType } from '@wordpress/blocks';
import { SelectControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';
import { SiteInfoEdit } from '../shared/ssr-edit';
import './style.scss';

registerBlockType( metadata.name, {
	edit: ( props ) => {
		const { attributes, setAttributes } = props;
		return (
			<SiteInfoEdit
				{ ...props }
				controls={
					<SelectControl
						label={ __( 'Style', 'vvoleman-core' ) }
						value={ attributes.layout }
						options={ [
							{ label: __( 'Compact (footer)', 'vvoleman-core' ), value: 'compact' },
							{ label: __( 'Detailed (contact page)', 'vvoleman-core' ), value: 'detailed' },
						] }
						onChange={ ( layout ) => setAttributes( { layout } ) }
						__nextHasNoMarginBottom
						__next40pxDefaultSize
					/>
				}
			/>
		);
	},
	save: () => null,
} );
