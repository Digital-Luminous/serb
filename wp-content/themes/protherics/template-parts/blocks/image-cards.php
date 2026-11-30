<?php
	$items = get_field( 'items' );

	if ( empty( $items ) || ! is_array( $items ) ) {
		return;
	}
?>

<section class="l-section s-regular-bottom">
	<div class="l-inner">
		<div class="c-teasers">
			<ul class="c-teasers-list">
				<?php foreach ( $items as $item ) :
					$image = isset( $item['image'] ) && is_array( $item['image'] ) ? $item['image'] : null;
					$title = isset( $item['title'] ) ? $item['title'] : '';
					$text  = isset( $item['text'] ) ? $item['text'] : '';
					?>
					<li class="c-teasers-list__item ui-bg--grey-1-50">
						<article class="c-news-box c-news-box--tall">
							<?php if ( ! empty( $image['url'] ) ) : ?>
								<div class="c-news-box__header">
									<div class="c-news-box__media">
										<figure class="c-news-box__figure">
											<img class="c-news-box__image" src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( $image['alt'] ?? '' ); ?>">
										</figure>
									</div>
								</div>
							<?php endif; ?>

							<?php if ( $title ) : ?>
								<div class="c-news-box__title t-h5 ui-color--purple-1 ui-font-weight--semibold">
									<?php echo esc_html( $title ); ?>
								</div>
							<?php endif; ?>

							<?php if ( $text ) : ?>
								<div class="c-news-box__text t-body ui-color--black-2">
									<div class="c-cms-content">
										<?php echo $text; ?>
									</div>
								</div>
							<?php endif; ?>
						</article>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</section>
