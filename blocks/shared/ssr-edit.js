import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, ExternalLink } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';
import { __ } from '@wordpress/i18n';
import { settingsUrl } from './site-info';

/**
 * Edit komponenta pro dynamické bloky s údaji salonu: náhled ze serveru + odkaz do nastavení.
 *
 * @param {Object}   props
 * @param {string}   props.name       Název bloku.
 * @param {Object}   props.attributes Atributy.
 * @param {Function} props.controls   Volitelné ovládací prvky do postranního panelu.
 */
export function SiteInfoEdit( { name, attributes, controls = null } ) {
	return (
		<div { ...useBlockProps() }>
			<InspectorControls>
				<PanelBody title={ __( 'Údaje salonu', 'annalou-core' ) }>
					{ controls }
					{ settingsUrl && (
						<p>
							<ExternalLink href={ settingsUrl }>
								{ __( 'Upravit ve Nastavení → Údaje salonu', 'annalou-core' ) }
							</ExternalLink>
						</p>
					) }
				</PanelBody>
			</InspectorControls>
			<ServerSideRender block={ name } attributes={ attributes } skipBlockSupportAttributes />
		</div>
	);
}
