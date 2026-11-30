<?php
	$title = get_field( 'central_title' );
	$text  = get_field( 'central_text' );
	$items = get_field( 'items' );
?>

<section class="c-our-values s-regular-bottom">
	<div class="c-our-values__inner l-inner">
		<?php if ( $title || $text ) : ?>
			<div class="c-our-values__header">
				<?php if ( $title ) : ?>
					<h2 class="c-our-values__heading"><?php echo esc_html( $title ); ?></h2>
				<?php endif; ?>
				<?php if ( $text ) : ?>
					<div class="c-our-values__description"><?php echo $text; ?></div>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $items ) : ?>
			<div class="c-our-values__cards">
				<?php foreach ( $items as $item ) :
					$icon       = isset( $item['icon'] ) && is_array( $item['icon'] ) ? $item['icon'] : null;
					$item_title = isset( $item['title'] ) ? $item['title'] : '';
					$item_text  = isset( $item['text'] ) ? $item['text'] : '';
					?>
					<div class="c-our-values__card">
						<?php if ( ! empty( $icon['url'] ) ) : ?>
							<img class="c-our-values__card-icon" src="<?php echo esc_url( $icon['url'] ); ?>" alt="<?php echo esc_attr( $icon['alt'] ?? '' ); ?>">
						<?php endif; ?>
						<?php if ( $item_title ) : ?>
							<h4 class="c-our-values__card-title"><?php echo esc_html( $item_title ); ?></h4>
						<?php endif; ?>
						<?php if ( $item_text ) : ?>
							<div class="c-our-values__card-text"><?php echo $item_text; ?></div>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
