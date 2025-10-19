<?php
/**
 * Sarasvati Theme functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Sarasvati
 */

defined( 'ABSPATH' ) || exit;

define( 'CHILD_PATH', get_stylesheet_directory() );
define( 'CHILD_URI', get_stylesheet_directory_uri() );
define( 'CHILD_VERSION', time() );

/**
 * Enqueue styles and scripts.
 */
function sarasvati_enqueue_styles() {
	wp_enqueue_style( 'sarasvati-main', CHILD_URI . '/assets/css/main.css', array(), '1.0', 'all' );
}
add_action( 'wp_enqueue_scripts', 'sarasvati_enqueue_styles' );

/**
 * Enqueue JavaScript files.
 */
function sarasvati_enqueue_scripts() {
	wp_enqueue_script( 'jquery' );
	wp_enqueue_script(
		'sarasvati-main-js',
		CHILD_URI . '/assets/js/main.js',
		array( 'jquery' ),
		CHILD_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'sarasvati_enqueue_scripts' );

/**
 * Theme setup.
 */
function mytheme_setup() {
	add_theme_support( 'title-tag' );
	register_nav_menus(
		array(
			'primary_menu' => __( 'Primary Menu', 'sarasvati-theme' ),
		)
	);
}
add_action( 'after_setup_theme', 'mytheme_setup' );

require get_template_directory() . '/inc/class-tailwind-navwalker.php';

if ( function_exists( 'acf_add_options_page' ) ) {
	acf_add_options_page(
		array(
			'page_title' => 'Theme Settings',
			'menu_title' => 'Theme Settings',
			'menu_slug'  => 'theme-settings',
			'capability' => 'edit_posts',
			'redirect'   => false,
		)
	);
}

/**
 * Dynamic Colors from Customizer
 */
function customizer_dynamic_colors() {
	$colors = array();
	if ( have_rows( 'list_colors', 'option' ) ) :
		while ( have_rows( 'list_colors', 'option' ) ) :
			the_row();
			$slug_color = get_sub_field( 'name_color' );
			$color      = get_sub_field( 'color' );

			if ( $slug_color && $color ) {
				$slug            = sanitize_title( $slug_color );
				$colors[ $slug ] = $color;
			}
		endwhile;
	endif;

	if ( ! empty( $colors ) ) {
		echo '<style>:root {';
		foreach ( $colors as $slug => $color ) {
			echo "--{$slug}-color: {$color};"; //phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		echo '}</style>';
	}
}
add_action( 'wp_head', 'customizer_dynamic_colors' );

/**
 * Get Theme Settings
 *
 * @param string $field    Field name.
 * @param string $subfield Sub field name.
 * @return mixed
 */
function get_theme_settings( $field = '', $subfield = '' ) {
	if ( ! class_exists( 'ACF' ) ) {
		return;
	}

	if ( ! $field ) {
		return;
	}

	$selected_field = get_field( $field, 'option' );
	if ( is_array( $selected_field ) ) {
		if ( $selected_field && $subfield ) {
			return $selected_field[ $subfield ];
		}
	}
}

/**
 * Allow SVG Upload
 *
 * @param array $mimes Mime types.
 * @return array
 */
function cc_mime_types( $mimes ) {
	$mimes['svg'] = 'image/svg+xml';
	return $mimes;
}
add_filter( 'upload_mimes', 'cc_mime_types' );
