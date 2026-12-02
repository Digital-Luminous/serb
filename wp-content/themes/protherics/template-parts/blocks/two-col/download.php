<?php
    $image = get_sub_field( 'image' );
    $link  = get_sub_field( 'link' );
    $text  = get_sub_field( 'text' );
?>

<div class="c-download-card">
	<?php if ( $image ) : ?>
		<div class="c-download-card__media">
			<?php if ( ! empty( $link['url'] ) ) : ?>
				<a class="c-download-card__link" href="<?php echo esc_url( $link['url'] ); ?>" target="<?php echo esc_attr( $link['target'] ? $link['target'] : '_self' ); ?>">
			<?php endif; ?>
				<img class="c-download-card__image" src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( $image['alt'] ?? '' ); ?>">
			<?php if ( ! empty( $link['url'] ) ) : ?>
				</a>
			<?php endif; ?>
		</div>
	<?php endif; ?>
	<?php if ( $text ) : ?>
		<div class="c-download-card__text c-cms-content">
			<?php echo $text; ?>
		</div>
	<?php endif; ?>
</div>
