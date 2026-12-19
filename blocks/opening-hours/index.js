import { registerBlockType } from '@wordpress/blocks';
import { SelectControl, ToggleControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';
import { SiteInfoEdit } from '../shared/ssr-edit';

registerBlockType( metadata.name, {
	edit: ( props ) => {
		const { attributes, setAttributes } = props;
		return (
			<SiteInfoEdit
				{ ...props }
				controls={
					<>
						<SelectControl
							label={ __( 'Style', 'vvoleman-core' ) }
							value={ attributes.layout }
							options={ [
								{ label: __( 'Text lines', 'vvoleman-core' ), value: 'lines' },
								{ label: __( 'Table', 'vvoleman-core' ), value: 'table' },
							] }
							onChange={ ( layout ) => setAttributes( { layout } ) }
							__nextHasNoMarginBottom
							__next40pxDefaultSize
						/>
						<ToggleControl
							label={ __( 'Show booking note', 'vvoleman-core' ) }
							checked={ attributes.showNote }
							onChange={ ( showNote ) => setAttributes( { showNote } ) }
							__nextHasNoMarginBottom
						/>
					</>
				}
			/>
		);
	},
	save: () => null,
} );
