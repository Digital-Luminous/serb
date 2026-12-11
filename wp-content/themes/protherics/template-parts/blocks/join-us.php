<?php
	$text             = get_field( 'text' );
	$show_button_raw  = get_field( 'show_button' );
	// Legacy content (before the toggle existed) should keep showing the button.
	$show_button      = ( null === $show_button_raw ) ? true : (bool) $show_button_raw;
	$link             = get_field( 'link' );

	if ( is_string( $text ) ) {
		$text = trim( $text );
	}

	$has_text = ! empty( $text );
	$has_link = $show_button && ! empty( $link['url'] ) && ! empty( $link['title'] );

	if ( ! $has_text && ! $has_link ) {
		return;
	}
?>

<section class="c-join-us s-regular-bottom">
	<div class="c-join-us__inner l-inner">
		<div class="c-join-us__pill">
			<?php if ( $has_text ) : ?>
				<div class="c-join-us__text">
					<?php echo wp_kses_post( $text ); ?>
				</div>
			<?php endif; ?>

			<?php if ( $has_link ) : ?>
				<div class="c-join-us__action">
					<a
						class="c-btn c-btn--primary c-btn--arrowed c-join-us__link"
						href="<?php echo esc_url( $link['url'] ); ?>"
						target="<?php echo esc_attr( $link['target'] ); ?>"
					>
						<?php echo esc_html( $link['title'] ); ?>
					</a>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
