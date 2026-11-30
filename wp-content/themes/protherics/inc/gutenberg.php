<?php

/**
 * Render ACF block as a Gutenberg block.
 *
 * @param array $block
 * @return void
 */
function protherics_render_acf_block( $block ) {
    $slug = str_replace( 'acf/', '', $block['name'] );
    // include a template part from within the "/block" folder
    if ( file_exists( get_template_directory() . "/template-parts/blocks/{$slug}.php" ) ) {
        include( get_template_directory() . "/template-parts/blocks/{$slug}.php" );
    }
}


/**
 * Add custom block category (Gutenberg editor).
 */
add_filter( 'block_categories', function( $categories, $post ) {
    $categories[] = array(
        'slug' => 'protherics-blocks',
        'title' => __( 'Protherics - customs blocks', 'protherics' ),
        'icon' => ''
    );
    return $categories;
}, 10, 2 );

function protherics_acf_gutenberg_blocks() {
    if( function_exists( 'acf_register_block' ) ) {

        acf_register_block(
            array(
                'name' => 'hero',
                'title' => __( 'Hero', 'protherics' ),
                'description' => __( 'Hero section', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'welcome-widgets-menus',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'subpage-header',
                'title' => __( 'Subpage Header', 'protherics' ),
                'description' => __( 'Subpage Header section', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'welcome-widgets-menus',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'video-module',
                'title' => __( 'Video Module', 'protherics' ),
                'description' => __( 'Video Module', 'section', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'welcome-widgets-menus',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'our-experts',
                'title' => __( 'Our Experts', 'protherics' ),
                'description' => __( 'Our Experts', 'section', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'welcome-widgets-menus',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'quote-slider',
                'title' => __( 'Quote slider', 'protherics' ),
                'description' => __( 'Quote slider', 'section', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'welcome-widgets-menus',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'two-col',
                'title' => __( 'Two columns', 'protherics' ),
                'description' => __( 'Two colums section', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'columns',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'img-text',
                'title' => __( 'Image with text', 'protherics' ),
                'description' => __( 'Image with text section', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'image-flip-horizontal',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'latest-insights',
                'title' => __( 'Latest insights', 'protherics' ),
                'description' => __( 'Latest insights section', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'image-flip-horizontal',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'latest-news-social',
                'title' => __( 'Latest news with social', 'protherics' ),
                'description' => __( 'Latest news with social section', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'image-flip-horizontal',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'hero-text',
                'title' => __( 'Hero with text', 'protherics' ),
                'description' => __( 'Hero with text section', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'image-flip-horizontal',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'hero-second',
                'title' => __('Hero Veriton', 'protherics'),
                'description' => __('Hero with title, subtitle and text sections', 'protherics'),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'image-flip-horizontal',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'text',
                'title' => __( 'Text', 'protherics' ),
                'description' => __( 'Text section', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'image-flip-horizontal',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'banner-slider',
                'title' => __( 'Banner', 'protherics' ),
                'description' => __( 'Banner section', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'image-flip-horizontal',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'banner-slider-light',
                'title' => __( 'Banner light', 'protherics' ),
                'description' => __( 'Banner light section', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'image-flip-horizontal',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'team-members',
                'title' => __( 'Members', 'protherics' ),
                'description' => __( 'Members section', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'image-flip-horizontal',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'table',
                'title' => __( 'Table', 'protherics' ),
                'description' => __( 'Table section', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'image-flip-horizontal',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'table-insights',
                'title' => __( 'Table insights', 'protherics' ),
                'description' => __( 'Table section', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'image-flip-horizontal',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'table-block',
                'title' => __('Table Veriton', 'protherics'),
                'description' => __('Table section', 'protherics'),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'image-flip-horizontal',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'cta',
                'title' => __( 'CTA', 'protherics' ),
                'description' => __( 'CTA section', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'image-flip-horizontal',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'icons-text',
                'title' => __( 'Icons with text', 'protherics' ),
                'description' => __( 'Icons with text section', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'image-flip-horizontal',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'accordion-text',
                'title' => __( 'Accordion with text', 'protherics' ),
                'description' => __( 'Accordion with text section', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'image-flip-horizontal',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'timeline-news',
                'title' => __( 'Timeline news', 'protherics' ),
                'description' => __( 'Timeline news section', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'image-flip-horizontal',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'insights-listing',
                'title' => __( 'Insights listing', 'protherics' ),
                'description' => __( 'Insights listing section', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'image-flip-horizontal',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'locations',
                'title' => __( 'Locations', 'protherics' ),
                'description' => __( 'Locations section', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'image-flip-horizontal',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'location-map',
                'title' => __( 'Location map', 'protherics' ),
                'description' => __( 'Location map section', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'location-alt',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'products',
                'title' => __( 'Products', 'protherics' ),
                'description' => __( 'Products section', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'image-flip-horizontal',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'three-columns',
                'title' => __( 'Three columns', 'protherics' ),
                'description' => __( 'Three columns section', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'image-flip-horizontal',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'timeline',
                'title' => __( 'Timeline', 'protherics' ),
                'description' => __( 'Timeline section', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'image-flip-horizontal',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'home-carousel',
                'title' => __( 'Home Carousel', 'protherics' ),
                'description' => __( 'Home carousel section', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'image-flip-horizontal',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'hero-banner',
                'title' => __( 'Hero Banner', 'protherics' ),
                'description' => __( 'Hero banner section', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'image-flip-horizontal',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'about-page-banner',
                'title' => __( 'About Page Banner', 'protherics' ),
                'description' => __( 'Heading and description on the left, framed image on the right', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'image-flip-horizontal',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'image-text-slider',
                'title' => __( 'Image Text Slider', 'protherics' ),
                'description' => __( 'Slider with image on the left, title and body text on the right', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'image-flip-horizontal',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'our-values',
                'title' => __( 'Our Values', 'protherics' ),
                'description' => __( 'Heading, subheading, description, and up to 3 value cards', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'image-flip-horizontal',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'statistic',
                'title' => __( 'Statistic', 'protherics' ),
                'description' => __( 'Purple pill row with up to 6 animated count-up stats', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'chart-bar',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'join-us',
                'title' => __( 'Join Us', 'protherics' ),
                'description' => __( 'Text with a single link/button', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'groups',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'our-strategy',
                'title' => __( 'Our Strategy', 'protherics' ),
                'description' => __( 'Heading, subheading, and a 6-tile grid (purple highlight tiles + standard tiles)', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'grid-view',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'image-cards',
                'title' => __( 'Image text cards', 'protherics' ),
                'description' => __( 'Repeater of cards with image, title and text', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'grid-view',
                'keywords' => array(),
            )
        );

        acf_register_block(
            array(
                'name' => 'our-values-icons',
                'title' => __( 'Our values icons', 'protherics' ),
                'description' => __( 'Central title and central text, then a repeater of items with icon, title and text', 'protherics' ),
                'render_callback' => 'protherics_render_acf_block',
                'category' => 'protherics-blocks',
                'icon' => 'grid-view',
                'keywords' => array(),
            )
        );

    }
}
add_action( 'acf/init', 'protherics_acf_gutenberg_blocks' );

/**
 * List of the blocks allowed
 * Only custom blocks (AFC) are allowed
 */
function protherics_allowed_block_types( $allowed_blocks, $post ) {
    $blocks = array();
    if ( $post->post->post_type == 'insights' || $post->post->post_type == 'news' ) {
        $blocks = array(
            'core/heading',
            'core/paragraph',
            'core/image',
            'core/embed',
            'core/quote',
			'core/gallery',
            'core/list',
            'acf/table-insights',
        );
    } else if ( $post->post->post_type == 'members' ) {
        $blocks = array(
            'core/heading',
            'core/paragraph',
        );
    } else {
        $blocks = array(
            'acf/two-col',
            'acf/hero',
            'acf/subpage-header',
            'acf/quote-slider',
            'acf/video-module',
            'acf/our-experts',
            'acf/hero-second',
            'acf/img-text',
            'acf/latest-insights',
            'acf/latest-news-social',
            'acf/hero-text',
            'acf/text',
            'acf/banner-slider',
            'acf/banner-slider-light',
            'acf/team-members',
            'acf/table',
            'acf/table-block',
            'acf/cta',
            'acf/icons-text',
            'acf/accordion-text',
            'acf/timeline-news',
            'acf/insights-listing',
            'acf/locations',
            'acf/location-map',
            'acf/products',
            'core/shortcode',
            'acf/three-columns',
            'acf/timeline',
            'acf/home-carousel',
            'acf/hero-banner',
            'acf/about-page-banner',
            'acf/image-text-slider',
            'acf/our-values',
            'acf/statistic',
            'acf/join-us',
            'acf/our-strategy',
            'acf/image-cards',
            'acf/our-values-icons',
        );
    }
    return $blocks;
}
add_filter( 'allowed_block_types_all', 'protherics_allowed_block_types', 10, 2 );
