<?php
/**
 * Mega Mag Child theme setup and asset loading.
 *
 * @package mega-mag-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_enqueue_scripts', 'mega_mag_child_enqueue_styles', 20 );
/**
 * Enqueue parent-generated user custom CSS (when present) and the child stylesheet.
 */
function mega_mag_child_enqueue_styles() {
	$deps = wp_style_is( 'theme-style', 'enqueued' ) ? array( 'theme-style' ) : array();

	$user_style_rel  = '/assets/css/user-style.css';
	$user_style_path = get_stylesheet_directory() . $user_style_rel;
	if ( file_exists( $user_style_path ) ) {
		wp_enqueue_style(
			'mega-mag-child-user-style',
			get_stylesheet_directory_uri() . $user_style_rel,
			$deps,
			(string) filemtime( $user_style_path )
		);
		$deps[] = 'mega-mag-child-user-style';
	}

	$child_style_path = get_stylesheet_directory() . '/style.css';
	wp_enqueue_style(
		'mega-mag-child-style',
		get_stylesheet_uri(),
		$deps,
		file_exists( $child_style_path ) ? (string) filemtime( $child_style_path ) : '1.0.0'
	);
}
