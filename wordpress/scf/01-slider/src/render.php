<?php
$slides = get_field( 'slides' );

if ( ! $slides ) {
	echo $is_preview ? '<p>Agrega tu primera diapositiva.</p>' : '';
	return;
}
?>

<div <?php echo get_block_wrapper_attributes( array( 'class' => 'slider' ) ); ?>>
	<swiper-container navigation="true" pagination="true" pagination-clickable="true" rewind="true">
		<?php foreach ( $slides as $slide ) : ?>
			<swiper-slide>
				<div class="slide">
					<?php echo wp_get_attachment_image( $slide['image'], 'full' ); ?>

					<div class="slide__content">
						<h2 class="slide__title"><?php echo esc_html( $slide['title'] ); ?></h2>
						<p class="slide__text"><?php echo esc_html( $slide['text'] ); ?></p>

						<?php if ( $slide['button'] ) : ?>
							<a class="slide__button" href="<?php echo esc_url( $slide['button']['url'] ); ?>">
								<?php echo esc_html( $slide['button']['title'] ); ?>
							</a>
						<?php endif; ?>
					</div>
				</div>
			</swiper-slide>
		<?php endforeach; ?>
	</swiper-container>
</div>
