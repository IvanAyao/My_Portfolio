<?php
/**
 * Ivan Ayao Portfolio — theme setup.
 *
 * Projects:  custom post type "project" (Projects in the admin menu), grouped by the
 *            "service" taxonomy. Fields are in the "Project details" box on each project.
 * Settings:  Appearance → Customize → Portfolio settings.
 * Seed data: on first activation the theme adds the sample services, projects and pages.
 *
 * @package ivanayao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'IVANAYAO_VERSION', '1.6.0' );

require get_template_directory() . '/inc/helpers.php';
require get_template_directory() . '/inc/content-types.php';
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/seed.php';

/**
 * Theme supports and menus.
 */
function ivanayao_setup() {
	load_theme_textdomain( 'ivanayao', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array( 'height' => 96, 'width' => 96, 'flex-width' => true, 'flex-height' => true ) );
	register_nav_menus(
		array(
			'primary' => __( 'Main menu', 'ivanayao' ),
		)
	);
}
add_action( 'after_setup_theme', 'ivanayao_setup' );

/**
 * Front-end styles and scripts.
 */
function ivanayao_assets() {
	wp_enqueue_style( 'ivanayao-fonts', 'https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;600&display=swap', array(), null );
	wp_enqueue_style( 'ivanayao-site', get_theme_file_uri( 'assets/css/site.css' ), array(), IVANAYAO_VERSION );
	wp_enqueue_style( 'ivanayao-wp', get_theme_file_uri( 'assets/css/wp.css' ), array( 'ivanayao-site' ), IVANAYAO_VERSION );
	wp_enqueue_script( 'ivanayao-site', get_theme_file_uri( 'assets/js/site.js' ), array(), IVANAYAO_VERSION, true );
	wp_enqueue_script( 'ivanayao-effects', get_theme_file_uri( 'assets/js/effects.js' ), array(), IVANAYAO_VERSION, true );
	if ( is_singular( 'post' ) && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'ivanayao_assets' );

/**
 * Preconnect for Google Fonts.
 *
 * @param array  $urls          URLs.
 * @param string $relation_type Relation.
 * @return array
 */
function ivanayao_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'ivanayao_resource_hints', 10, 2 );

/**
 * Shorter, plain excerpts for journal cards.
 */
add_filter( 'excerpt_length', function () { return 28; } );
add_filter( 'excerpt_more', function () { return '…'; } );
