<?php
/**
 * Primary menu walker — standard dropdown navigation
 */

class Protherics_Walker_Nav_Menu extends Walker_Nav_Menu {

	/**
	 * Open a nested list.
	 * Depth 0 children are opened manually in start_el; depth 1 opens level 3.
	 */
	function start_lvl( &$output, $depth = 0, $args = array() ) {
		if ( $depth === 0 ) {
			return;
		}

		if ( $depth === 1 ) {
			$output .= '<ul class="c-main-nav-sub__sublist">';
		}
	}

	function start_el( &$output, $item, $depth = 0, $args = array(), $id = 0 ) {
		global $wp;
		$current_url = home_url( $wp->request );
		$classes     = empty( $item->classes ) ? array() : (array) $item->classes;
		$classes[]   = 'menu-item-' . $item->ID;

		$classes = apply_filters( 'nav_menu_item_classes', $classes, $item, $depth );
		$args    = apply_filters( 'nav_menu_item_args', $args, $item, $depth );

		$title     = $item->title;
		$permalink = $item->url;
		$has_children = in_array( 'menu-item-has-children', $item->classes, true );

		$active = (
			in_array( 'current-menu-ancestor', $classes, true )
			|| in_array( 'current-menu-item', $classes, true )
			|| in_array( 'current_page_item', $classes, true )
			|| in_array( 'current_page_parrent', $classes, true )
			|| $permalink == $current_url
		) ? 'is-active ' : '';

		// TOP LEVEL
		if ( $depth === 0 ) {
			if ( $has_children ) {
				$classes[] = 'c-main-nav-list__item--has-children';
			}

			$output .= '<li class="c-main-nav-list__item ' . $active . esc_attr( implode( ' ', $classes ) ) . '">';

			if ( $has_children ) {
				$output .= '<button type="button" class="c-main-nav-list__button c-main-nav-list__link t-h5--mobile t-h7--desktop ui-font-weight--bold ui-color--purple-1 js-menu-btn" aria-expanded="false" aria-haspopup="true">';
				$output .= esc_html( $title );
				$output .= '</button>';
				$output .= '<div class="c-main-nav-list__submenu">';
				$output .= '<ul class="c-main-nav-sublist">';
			} else {
				$output .= '<a href="' . esc_url( $permalink ) . '" class="c-main-nav-list__link t-h5--mobile t-h7--desktop ui-font-weight--bold ui-color--purple-1">';
				$output .= esc_html( $title );
				$output .= '</a>';
			}

		// SECOND LEVEL
		} elseif ( $depth === 1 ) {
			if ( $has_children ) {
				$classes[] = 'c-main-nav-sublist__item--has-children';
			}

			$output .= '<li class="c-main-nav-sublist__item ' . esc_attr( implode( ' ', $classes ) ) . '">';
			$output .= '<a href="' . esc_url( $permalink ) . '" class="c-main-nav-sublist__link t-body--mobile t-body-small--desktop">';
			$output .= esc_html( $title );
			$output .= '</a>';

		// THIRD LEVEL
		} elseif ( $depth === 2 ) {
			$output .= '<li class="c-main-nav-sub-sublist__item ' . esc_attr( implode( ' ', $classes ) ) . '">';
			$output .= '<a href="' . esc_url( $permalink ) . '" class="c-main-nav-sublist__link t-body--mobile t-body-small--desktop">';
			$output .= esc_html( $title );
			$output .= '</a>';
			$output .= '</li>';
		}
	}

	function end_el( &$output, $item, $depth = 0, $args = array() ) {
		if ( $depth === 0 ) {
			if ( in_array( 'menu-item-has-children', $item->classes, true ) ) {
				$output .= '</ul>'; // .c-main-nav-sublist
				$output .= '</div>'; // .c-main-nav-list__submenu
			}
			$output .= '</li>';
		} elseif ( $depth === 1 ) {
			$output .= '</li>';
		}
	}

	public function end_lvl( &$output, $depth = 0, $args = null ) {
		if ( $depth === 0 ) {
			return;
		}

		if ( $depth === 1 ) {
			$output .= '</ul>';
		}
	}
}
