<?php
/**
 * Millhouses theme functions.
 *
 * @package millhouses
 */

defined( 'ABSPATH' ) || exit;

/**
 * Front-end and editor stylesheet for the few things theme.json can't express.
 */
function millhouses_enqueue_styles() {
	$ver = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'millhouses', get_theme_file_uri( 'assets/css/theme.css' ), array(), $ver );
}
add_action( 'wp_enqueue_scripts', 'millhouses_enqueue_styles' );

function millhouses_editor_styles() {
	add_editor_style( 'assets/css/theme.css' );
}
add_action( 'after_setup_theme', 'millhouses_editor_styles' );

/**
 * Pattern category for the theme's own patterns.
 */
function millhouses_pattern_categories() {
	register_block_pattern_category(
		'millhouses',
		array( 'label' => __( 'Millhouses', 'millhouses' ) )
	);
}
add_action( 'init', 'millhouses_pattern_categories' );

/**
 * Block styles used across the site.
 */
function millhouses_block_styles() {
	register_block_style(
		'core/group',
		array(
			'name'  => 'card',
			'label' => __( 'Card', 'millhouses' ),
		)
	);
	register_block_style(
		'core/list',
		array(
			'name'  => 'checks',
			'label' => __( 'Ticks', 'millhouses' ),
		)
	);
}
add_action( 'init', 'millhouses_block_styles' );

/**
 * Remove emoji scripts: the site doesn't need them.
 */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
