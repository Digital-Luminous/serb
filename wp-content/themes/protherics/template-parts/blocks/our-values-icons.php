<?php
	$title = get_field( 'central_title' );
	$text  = get_field( 'central_text' );
	$items = get_field( 'items' );

	if ( ! is_array( $items ) ) {
		$items = array();
	}

	$color_count   = 3;
	$diagram_items = array_slice( $items, 0, $color_count );

	// The title is rich text so editors can break lines. Keep it inside the heading.
	$title_html = '';
	if ( $title ) {
		$title_html = preg_replace( '#</p>\s*<p[^>]*>#i', '<br>', $title );
		$title_html = preg_replace( '#</?p[^>]*>#i', '', $title_html );
		$title_html = preg_replace( '/(?:<br\s*\/?\s*>|\R|\x{2028}|\x{2029})+/iu', '<br>', $title_html );
		$title_html = preg_replace( '/^(?:\s|<br\s*\/?\s*>)+|(?:\s|<br\s*\/?\s*>)+$/iu', '', $title_html );
		$title_html = wp_kses(
			$title_html,
			array(
				'br'     => array(),
				'strong' => array(),
				'em'     => array(),
				'b'      => array(),
				'i'      => array(),
			)
		);
	}
?>

<section class="c-our-values-icons s-regular-bottom">
	<div class="c-our-values-icons__inner l-inner">
		<div class="c-our-values-icons__diagram">
			<div class="c-our-values-icons__fan">
				<div class="c-our-values-icons__stage">
					<?php if ( ! is_admin() ) : // Decorative diagram: front end only, the CMS preview is unstyled so it would render black. ?>
					<svg class="c-our-values-icons__shapes" viewBox="0 0 1000 510" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false" preserveAspectRatio="xMidYMax meet">
						<!--
							Adjacent 60deg annular sectors. Center 500,500; outer r=490; inner r=130.
							Radial edges are inset so the white strokes overlap the colour and no
							anti-aliased hairline shows along the gap. Square caps run past the arcs.
						-->
						<path class="c-our-values-icons__shape c-our-values-icons__shape--1" d="M10 500 A490 490 0 0 1 252.4 77.1 L432.4 388.9 A130 130 0 0 0 370 500 Z"/>
						<path class="c-our-values-icons__shape c-our-values-icons__shape--2" d="M257.6 74.1 A490 490 0 0 1 742.4 74.1 L562.4 385.9 A130 130 0 0 0 437.6 385.9 Z"/>
						<path class="c-our-values-icons__shape c-our-values-icons__shape--3" d="M747.6 77.1 A490 490 0 0 1 990 500 L630 500 A130 130 0 0 0 567.6 388.9 Z"/>
						<!-- One flat shadow. Gaps are painted after it so they stay clear. -->
						<path class="c-our-values-icons__shadow" d="M310 500 A190 190 0 0 1 690 500 L620 500 A120 120 0 0 0 380 500 Z"/>
						<g class="c-our-values-icons__gaps" fill="none" stroke="#fff" stroke-width="32" stroke-linecap="square">
							<line x1="435" y1="387.4" x2="255" y2="75.6"/>
							<line x1="565" y1="387.4" x2="745" y2="75.6"/>
						</g>
					</svg>
					<?php endif; ?>

					<?php if ( $diagram_items ) : ?>
						<div class="c-our-values-icons__segments">
							<?php foreach ( $diagram_items as $index => $item ) :
								$icon       = ( isset( $item['icon'] ) && is_array( $item['icon'] ) ) ? $item['icon'] : array();
								$icon_url   = isset( $icon['url'] ) ? $icon['url'] : '';
								$icon_alt   = isset( $icon['alt'] ) ? $icon['alt'] : '';
								$item_title = isset( $item['title'] ) ? $item['title'] : '';
								$item_text  = isset( $item['text'] ) ? $item['text'] : '';
								$modifier   = $index + 1;
								?>
								<div class="c-our-values-icons__segment c-our-values-icons__segment--<?php echo esc_attr( (string) $modifier ); ?>">
									<div class="c-our-values-icons__segment-copy">
										<?php if ( $icon_url ) : ?>
											<img
												class="c-our-values-icons__segment-icon"
												src="<?php echo esc_url( $icon_url ); ?>"
												alt="<?php echo esc_attr( $icon_alt ); ?>"
												width="48"
												height="48"
											>
										<?php endif; ?>
										<?php if ( $item_title ) : ?>
											<h3 class="c-our-values-icons__segment-title"><?php echo esc_html( $item_title ); ?></h3>
										<?php endif; ?>
										<?php if ( $item_text ) : ?>
											<div class="c-our-values-icons__segment-text"><?php echo $item_text; ?></div>
										<?php endif; ?>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>

					<?php if ( $title || $text ) : ?>
						<div class="c-our-values-icons__hub">
							<div class="c-our-values-icons__hub-content">
								<?php if ( $title ) : ?>
									<h2 class="c-our-values-icons__heading"><?php echo $title_html; ?></h2>
								<?php endif; ?>
								<?php if ( $text ) : ?>
									<div class="c-our-values-icons__description"><?php echo $text; ?></div>
								<?php endif; ?>
							</div>
						</div>
					<?php endif; ?>

					<div class="c-our-values-icons__base" aria-hidden="true"></div>
				</div>
			</div>
		</div>

		<?php if ( $title || $text ) : ?>
			<div class="c-our-values-icons__mobile-header">
				<?php if ( $title ) : ?>
					<h2 class="c-our-values-icons__heading"><?php echo $title_html; ?></h2>
				<?php endif; ?>
				<?php if ( $text ) : ?>
					<div class="c-our-values-icons__description"><?php echo $text; ?></div>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $items ) : ?>
			<div class="c-our-values-icons__cards">
				<?php foreach ( $items as $index => $item ) :
					$icon       = ( isset( $item['icon'] ) && is_array( $item['icon'] ) ) ? $item['icon'] : array();
					$icon_url   = isset( $icon['url'] ) ? $icon['url'] : '';
					$icon_alt   = isset( $icon['alt'] ) ? $icon['alt'] : '';
					$item_title = isset( $item['title'] ) ? $item['title'] : '';
					$item_text  = isset( $item['text'] ) ? $item['text'] : '';
					$modifier   = ( $index % $color_count ) + 1;
					?>
					<div class="c-our-values-icons__card c-our-values-icons__card--<?php echo esc_attr( (string) $modifier ); ?>">
						<?php if ( $icon_url ) : ?>
							<div class="c-our-values-icons__card-icon-wrap">
								<img
									class="c-our-values-icons__card-icon"
									src="<?php echo esc_url( $icon_url ); ?>"
									alt="<?php echo esc_attr( $icon_alt ); ?>"
									width="48"
									height="48"
								>
							</div>
						<?php endif; ?>
						<?php if ( $item_title ) : ?>
							<h3 class="c-our-values-icons__card-title"><?php echo esc_html( $item_title ); ?></h3>
						<?php endif; ?>
						<?php if ( $item_text ) : ?>
							<div class="c-our-values-icons__card-text"><?php echo $item_text; ?></div>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
