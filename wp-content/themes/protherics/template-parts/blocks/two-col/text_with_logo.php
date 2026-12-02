<?php
    $logo = get_sub_field( 'logo' );
    $text = get_sub_field( 'text' );
?>

<div class="c-text-with-logo">
	<?php if ( $logo ) : ?>
		<img class="c-text-with-logo__logo" src="<?php echo esc_url( $logo['url'] ); ?>" alt="<?php echo esc_attr( $logo['alt'] ?? '' ); ?>">
	<?php endif; ?>
	<?php if ( $text ) : ?>
		<div class="c-text-with-logo__text c-cms-content">
			<?php echo $text; ?>
		</div>
	<?php endif; ?>
</div>
