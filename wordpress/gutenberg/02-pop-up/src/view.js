/**
 * Abre el pop-up solo, después de los segundos elegidos en el editor.
 *
 * @param {HTMLDialogElement} dialog La ventana del pop-up.
 */
function openAfterDelay( dialog ) {
	const seconds = Number( dialog.dataset.delay );

	if ( seconds > 0 ) {
		setTimeout( () => dialog.showModal(), seconds * 1000 );
	}
}

/**
 * Prepara un pop-up: conecta el botón con su ventana.
 *
 * @param {HTMLElement} popup El contenedor del bloque.
 */
function initPopup( popup ) {
	const button = popup.querySelector( '.popup__open' );
	const dialog = popup.querySelector( '.popup__window' );

	button.addEventListener( 'click', () => dialog.showModal() );
	openAfterDelay( dialog );
}

const popups = document.querySelectorAll( '.popup' );
popups.forEach( initPopup );
