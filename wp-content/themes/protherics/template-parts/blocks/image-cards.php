<?php
	$items = get_field( 'items' );

	if ( empty( $items ) || ! is_array( $items ) ) {
		return;
	}
?>

<section class="l-section s-regular-bottom">
	<div class="l-inner">
		<ul class="c-image-cards">
			<?php foreach ( $items as $item ) :
				$image = isset( $item['image'] ) && is_array( $item['image'] ) ? $item['image'] : null;
				$title = isset( $item['title'] ) ? $item['title'] : '';
				$text  = isset( $item['text'] ) ? $item['text'] : '';
				?>
				<li class="c-image-cards__item">
					<article class="c-image-cards__card">
						<?php if ( ! empty( $image['url'] ) ) : ?>
							<figure class="c-image-cards__media">
								<img class="c-image-cards__image" src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( $image['alt'] ?? '' ); ?>">
							</figure>
						<?php else : ?>
							<div class="c-image-cards__media c-image-cards__media--placeholder" aria-hidden="true"></div>
						<?php endif; ?>

						<div class="c-image-cards__body">
							<?php if ( $title ) : ?>
								<h3 class="c-image-cards__title"><?php echo esc_html( $title ); ?></h3>
							<?php endif; ?>

							<?php if ( $text ) : ?>
								<div class="c-image-cards__text"><?php echo $text; ?></div>
							<?php endif; ?>
						</div>
					</article>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
