<?php
    $title     = get_field( 'title' );
    $text      = get_field( 'text' );
    $image     = get_field( 'image' );
    $accordion = get_field( 'accordion' );
?>

<?php if ( $title || $text || $image || $accordion ) : ?>
    <section class="l-sec s-regular-bottom">
        <div class="l-inner">
            <?php if ( $title ) : ?>
                <h2 class="t-h2 ui-color--purple-1 ui-font-weight--semibold s-medium-bottom">
                    <?php echo esc_html( $title ); ?>
                </h2>
            <?php endif; ?>

            <?php if ( $text ) : ?>
                <div class="c-cms-content t-body ui-color--black-2 s-medium-bottom">
                    <?php echo $text; ?>
                </div>
            <?php endif; ?>

            <?php if ( ! empty( $image['url'] ) ) : ?>
                <figure class="s-medium-bottom">
                    <img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( $image['alt'] ?? '' ); ?>">
                </figure>
            <?php endif; ?>

            <?php if ( $accordion ) : ?>
            <div class="c-accordions">
                <ul class="c-accordion-list">
                    <?php foreach ( $accordion as $item ) : ?>
                        <li class="c-accordion-list__item">
                            <div class="c-accordion js-accordion">
                                <button class="c-accordion__header">
                                    <h4 class="c-accordion__heading t-h5 ui-color--purple-1">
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
    </section>
<?php endif; ?>
