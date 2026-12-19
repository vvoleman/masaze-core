import { registerBlockBindingsSource } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';

const data = window.vvolemanCoreSiteInfo || { labels: {}, values: {}, settings: '' };

/**
 * Zdroj „Údaje provozovny“ pro Block Bindings v editoru (hodnoty jen ke čtení,
 * mění se v Nastavení → Údaje provozovny). Na frontendu je dosazuje PHP.
 */
export function registerSiteInfoSource() {
	if ( typeof registerBlockBindingsSource !== 'function' ) {
		return;
	}
	registerBlockBindingsSource( {
		name: 'vvoleman-core/site-info',
		label: __( 'Site info', 'vvoleman-core' ),
		usesContext: [],
		getValues( { bindings } ) {
			const values = {};
			for ( const [ attribute, binding ] of Object.entries( bindings ) ) {
				const key = binding?.args?.key;
				values[ attribute ] = data.values[ key ] ?? data.labels[ key ] ?? key;
			}
			return values;
		},
		canUserEditValue: () => false,
		getFieldsList() {
			return Object.entries( data.labels ).map( ( [ key, label ] ) => ( {
				label,
				type: 'string',
				args: { key },
			} ) );
		},
	} );
}

export const settingsUrl = data.settings;
