import { registerBlockType, createBlock } from '@wordpress/blocks';

import metadata from './block.json';
import Edit from './Components/Backend/Edit';
import './editor.scss';
import { productIcon } from './utils/icons';
import './style.scss';


registerBlockType(metadata, {
	icon: productIcon,

	transforms: {
		from: [
			{ type: 'block', blocks: ['wpp/recent-products'], transform: attributes => createBlock('wpp/popular-products', attributes) },
			{ type: 'prefix', prefix: 'wpp', transform: () => createBlock('wpp/popular-products') }
		]
	},

	// Build in Functions
	edit: Edit,

	save: () => null
});
