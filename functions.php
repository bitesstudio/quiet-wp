<?php
/**
 * Quiet theme bootstrap.
 *
 * @package Quiet
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'QUIET_VERSION', '1.2.0' );

/**
 * Theme setup.
 */
function quiet_setup() {
	load_theme_textdomain( 'quiet', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 96,
			'width'       => 96,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	register_nav_menus(
		array(
			'primary' => __( '顶部导航', 'quiet' ),
			'footer'  => __( '页脚导航', 'quiet' ),
		)
	);

	add_image_size( 'quiet-thumb', 96, 96, true );
}
add_action( 'after_setup_theme', 'quiet_setup' );

/**
 * Content width.
 */
function quiet_content_width() {
	$GLOBALS['content_width'] = 720;
}
add_action( 'after_setup_theme', 'quiet_content_width', 0 );

/**
 * Assets. No external fonts, no jQuery.
 */
function quiet_scripts() {
	wp_enqueue_style( 'quiet-style', get_stylesheet_uri(), array(), QUIET_VERSION );
	wp_enqueue_script(
		'quiet-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		QUIET_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'quiet_scripts' );

/**
 * Pingback header.
 */
function quiet_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'quiet_pingback_header' );

/**
 * Excerpt tuning (CJK friendly: WordPress counts characters for Chinese).
 */
function quiet_excerpt_length( $length ) {
	return 60;
}
add_filter( 'excerpt_length', 'quiet_excerpt_length' );

function quiet_excerpt_more( $more ) {
	return '…';
}
add_filter( 'excerpt_more', 'quiet_excerpt_more' );

/**
 * Body class.
 */
function quiet_body_classes( $classes ) {
	$classes[] = 'quiet-theme';
	return $classes;
}
add_filter( 'body_class', 'quiet_body_classes' );

/**
 * Fallback menu: top-level pages.
 */
function quiet_menu_fallback() {
	echo '<ul class="nav-list">';
	wp_list_pages(
		array(
			'title_li' => '',
			'depth'    => 1,
		)
	);
	echo '</ul>';
}

require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/login.php';

/**
 * Editor-only assets: the Quiet notice block.
 */
function quiet_editor_blocks() {
	wp_enqueue_script(
		'quiet-blocks',
		get_template_directory_uri() . '/assets/js/blocks.js',
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' ),
		QUIET_VERSION,
		true
	);
}
add_action( 'enqueue_block_editor_assets', 'quiet_editor_blocks' );

/**
 * Print the color-scheme bootstrap before first paint (no flash).
 */
function quiet_theme_bootstrap() {
	$scheme = quiet_mod( 'quiet_color_scheme' );
	echo '<script>(function(){var d=document.documentElement;var s=null;try{s=localStorage.getItem("quietTheme");}catch(e){}var def=' . wp_json_encode( $scheme ) . ';var dark=s?(s==="dark"):(def==="dark"||(def==="auto"&&window.matchMedia&&window.matchMedia("(prefers-color-scheme: dark)").matches));d.setAttribute("data-theme",dark?"dark":"light");})();</script>' . "\n";
}
add_action( 'wp_head', 'quiet_theme_bootstrap', 0 );

add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );

/**
 * Memorial mode: grayscale the whole site, switched on in the Customizer.
 */
function quiet_memorial_attr( $output ) {
	if ( quiet_mod( 'quiet_memorial' ) ) {
		$output .= ' class="quiet-memorial"';
	}
	return $output;
}
add_filter( 'language_attributes', 'quiet_memorial_attr' );
