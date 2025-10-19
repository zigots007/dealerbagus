<?php
/**
 * Custom Tailwind Navigation Walker
 * Supports up to 3-level menu with dropdowns
 *
 * @package Sarasvati
 */

if ( ! class_exists( 'Tailwind_Navwalker' ) ) {
	/**
	 * Tailwind Navwalker Class
	 */
	class Tailwind_Navwalker extends Walker_Nav_Menu {

		/**
		 * Start Level.
		 *
		 * @param string   $output Used to append additional content (passed by reference).
		 * @param int      $depth  Depth of menu item. Used for padding.
		 * @param stdClass $args   An object of wp_nav_menu() arguments.
		 *
		 * @return void
		 */
		public function start_lvl( &$output, $depth = 0, $args = null ) {
			$indent  = str_repeat( "\t", $depth );
			$classes = ( 0 === $depth ) ? 'dropdown' : 'dropdown dropdown-sub';
			$output .= "\n$indent<ul class=\"$classes\">\n";
		}


		/**
		 * Start Element.
		 *
		 * @param string   $output Used to append additional content (passed by reference).
		 * @param WP_Post  $item   Menu item data object.
		 * @param int      $depth  Depth of menu item. Used for padding.
		 * @param stdClass $args   An object of wp_nav_menu() arguments.
		 * @param int      $id     Current item ID.
		 *
		 * @return void
		 */
		public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
			$indent       = ( $depth ) ? str_repeat( "\t", $depth ) : '';
			$classes      = empty( $item->classes ) ? array() : (array) $item->classes;
			$has_children = in_array( 'menu-item-has-children', $classes, true );
			$is_active    = in_array( 'current-menu-item', $classes, true ) || in_array( 'current_page_item', $classes, true );

			$class_names = implode(
				' ',
				array_filter(
					array(
						'menu-item',
						$is_active ? 'active' : '',
						$has_children ? 'has-submenu' : '',
					)
				)
			);

			$output .= $indent . '<li class="' . esc_attr( $class_names ) . '">';

			// Link.
			$atts         = array();
			$atts['href'] = ! empty( $item->url ) ? $item->url : '';
			$link_class   = 'menu-link';
			if ( $depth > 0 ) {
				$link_class .= ' dropdown-item';
			}

			$atts['class'] = $link_class;
			$attributes    = '';
			foreach ( $atts as $attr => $value ) {
				if ( ! empty( $value ) ) {
					$value       = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
					$attributes .= ' ' . $attr . '="' . $value . '"';
				}
			}

			$output .= '<a' . $attributes . '>';
			$output .= esc_html( $item->title );
			$output .= '</a>';

			// Add toggle button for mobile if it has submenu.
			if ( $has_children ) {
				$output .= '<button class="submenu-toggle ml-2 inline-block xs:hidden" aria-label="Toggle submenu">
					<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" d="M6 9l6 6 6-6"/>
					</svg>
				</button>';
			}
		}

		/**
		 * End Element.
		 *
		 * @param string   $output Used to append additional content (passed by reference).
		 * @param WP_Post  $item   Menu item data object.
		 * @param int      $depth  Depth of menu item. Used for padding.
		 * @param stdClass $args   An object of wp_nav_menu() arguments.
		 *
		 * @return void
		 */
		public function end_el( &$output, $item, $depth = 0, $args = null ) {
			$output .= "</li>\n";
		}

		/**
		 * End Level.
		 *
		 * @param string   $output Used to append additional content (passed by reference).
		 * @param int      $depth  Depth of menu item. Used for padding.
		 * @param stdClass $args   An object of wp_nav_menu() arguments.
		 *
		 * @return void
		 */
		public function end_lvl( &$output, $depth = 0, $args = null ) {
			$output .= "</ul>\n";
		}
	}
}
