import { registerBlockType } from '@wordpress/blocks';
import metadata from './block.json';
import { SiteInfoEdit } from '../shared/ssr-edit';
import { registerSiteInfoSource } from '../shared/site-info';
import './style.scss';

registerSiteInfoSource();

registerBlockType( metadata.name, {
	edit: ( props ) => <SiteInfoEdit { ...props } />,
	save: () => null,
} );
