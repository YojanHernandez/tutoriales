import {
	InnerBlocks,
	InspectorControls,
	RichText,
	useBlockProps,
} from '@wordpress/block-editor';
import { PanelBody, RangeControl } from '@wordpress/components';

// El contenido inicial del pop-up.
const TEMPLATE = [
	[ 'core/heading', { placeholder: 'Título' } ],
	[ 'core/paragraph', { placeholder: 'Escribe tu mensaje' } ],
];

/**
 * Lo que se ve en el editor.
 *
 * @param {Object}   props               Los datos que nos da WordPress.
 * @param {Object}   props.attributes    Los valores guardados del bloque.
 * @param {Function} props.setAttributes Guarda los valores nuevos.
 */
export default function Edit( { attributes, setAttributes } ) {
	const { buttonText, delay } = attributes;
	const blockProps = useBlockProps( { className: 'popup' } );

	const onChangeButtonText = ( value ) => {
		setAttributes( { buttonText: value } );
	};

	const onChangeDelay = ( value ) => {
		setAttributes( { delay: value } );
	};

	return (
		<div { ...blockProps }>
			<InspectorControls>
				<PanelBody title="Opciones">
					<RangeControl
						label="Abrir solo después de (segundos)"
						help="Con 0 solo se abre con el botón."
						min={ 0 }
						max={ 30 }
						value={ delay }
						onChange={ onChangeDelay }
					/>
				</PanelBody>
			</InspectorControls>

			<RichText
				tagName="span"
				className="popup__open"
				allowedFormats={ [] }
				value={ buttonText }
				onChange={ onChangeButtonText }
			/>

			<div className="popup__window">
				<InnerBlocks template={ TEMPLATE } />
			</div>
		</div>
	);
}
