import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps } from '@wordpress/block-editor';
import metadata from './block.json';

/**
 * Lo que se ve en el editor.
 */
function Edit() {
	return <p { ...useBlockProps() }>Hello world from the editor</p>;
}

/**
 * Lo que se guarda y se ve en la página.
 */
function Save() {
	return <p { ...useBlockProps.save() }>Hello world from the browser</p>;
}

registerBlockType( metadata.name, {
	edit: Edit,
	save: Save,
} );
