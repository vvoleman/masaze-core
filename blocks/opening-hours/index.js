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
							label={ __( 'Vzhled', 'annalou-core' ) }
							value={ attributes.layout }
							options={ [
								{ label: __( 'Řádky textu', 'annalou-core' ), value: 'lines' },
								{ label: __( 'Tabulka', 'annalou-core' ), value: 'table' },
							] }
							onChange={ ( layout ) => setAttributes( { layout } ) }
							__nextHasNoMarginBottom
							__next40pxDefaultSize
						/>
						<ToggleControl
							label={ __( 'Zobrazit poznámku k objednání', 'annalou-core' ) }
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
