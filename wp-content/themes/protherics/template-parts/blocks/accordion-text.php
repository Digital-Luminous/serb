<?php
    $title     = get_field( 'title' );
    $text      = get_field( 'text' );
    $image     = get_field( 'image' );
    $accordion = get_field( 'accordion' );
    $has_intro = $title || $text || ! empty( $image['url'] );
?>

<?php if ( $has_intro || $accordion ) : ?>
    <section class="l-sec s-regular-bottom">
        <div class="l-inner">
            <div class="c-accordion-text<?php echo $has_intro ? ' c-accordion-text--has-intro' : ''; ?>">
                <?php if ( $has_intro ) : ?>
                    <div class="c-accordion-text__intro">
                        <?php if ( $title ) : ?>
                            <h2 class="c-accordion-text__title">
                                <?php echo esc_html( $title ); ?>
                            </h2>
                        <?php endif; ?>

                        <?php if ( $text ) : ?>
                            <div class="c-accordion-text__text c-cms-content">
                                <?php echo $text; ?>
                            </div>
                        <?php endif; ?>

                        <?php if ( ! empty( $image['url'] ) ) : ?>
                            <figure class="c-accordion-text__figure">
                                <img class="c-accordion-text__image" src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( $image['alt'] ?? '' ); ?>">
                            </figure>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if ( $accordion ) : ?>
                    <div class="c-accordion-text__accordion c-accordions">
                        <ul class="c-accordion-list">
                            <?php foreach ( $accordion as $item ) : ?>
                                <li class="c-accordion-list__item">
                                    <div class="c-accordion js-accordion">
                                        <button class="c-accordion__header">
                                            <h4 class="c-accordion__heading">
                                                <?php if ( isset( $item['title'] ) && $item['title'] ) : ?>
                                                    <div class="">
                                                        <?php echo $item['title']; ?>
                                                    </div>
                                                <?php endif; ?>
                                            </h4>
                                            <img class="c-accordion__icon js-injected-svg" src="<?php echo get_template_directory_uri() . '/front/static/images/icon-chevron-down.svg'; ?>" alt="Search icon">
                                        </button>
                                        <div class="c-accordion__body">
                                            <article class="c-accordion__content c-cms-content js-accordion-content">
                                                <?php if ( isset( $item['text'] ) && $item['text'] ) : ?>
                                                    <div class="">
                                                        <?php echo $item['text']; ?>
                                                    </div>
                                                <?php endif; ?>
                                            </article>
                                        </div>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?>
