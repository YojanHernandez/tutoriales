<div <?php echo get_block_wrapper_attributes( array( 'class' => 'popup' ) ); ?>>
	<button type="button" class="popup__open">
		<?php echo esc_html( $attributes['buttonText'] ); ?>
	</button>

	<dialog class="popup__window" closedby="any" data-delay="<?php echo esc_attr( $attributes['delay'] ); ?>">
		<form method="dialog">
			<button class="popup__close" aria-label="Cerrar">&times;</button>
		</form>

		<?php echo $content; ?>
	</dialog>
</div>
