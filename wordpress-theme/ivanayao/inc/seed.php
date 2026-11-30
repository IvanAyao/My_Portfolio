<?php
/**
 * First-activation setup: services, the 14 sample projects and the main pages.
 * Runs once; nothing is overwritten if you already have projects.
 *
 * @package ivanayao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Seed content on theme activation.
 */
function ivanayao_activate() {
	ivanayao_register_types();

	if ( ! get_option( 'ivanayao_seeded' ) ) {
		$file = get_template_directory() . '/inc/seed.json';
		$data = file_exists( $file ) ? json_decode( file_get_contents( $file ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( is_array( $data ) ) {
			ivanayao_seed_services( $data['services'] );
			$existing = get_posts( array( 'post_type' => 'project', 'posts_per_page' => 1, 'post_status' => 'any', 'fields' => 'ids' ) );
			if ( ! $existing ) {
				ivanayao_seed_projects( $data['projects'] );
			}
		}
		ivanayao_seed_pages();
		update_option( 'ivanayao_seeded', IVANAYAO_VERSION );
	}

	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'ivanayao_activate' );

/**
 * Services.
 *
 * @param array $services Service rows.
 */
function ivanayao_seed_services( $services ) {
	foreach ( $services as $i => $s ) {
		$term = term_exists( $s['id'], 'service' );
		if ( ! $term ) {
			$term = wp_insert_term( $s['name'], 'service', array( 'slug' => $s['id'], 'description' => $s['text'] ) );
		}
		if ( is_wp_error( $term ) ) {
			continue;
		}
		$id = (int) ( is_array( $term ) ? $term['term_id'] : $term );
		update_term_meta( $id, 'ivanayao_line', $s['line'] );
		update_term_meta( $id, 'ivanayao_order', ( $i + 1 ) * 10 );
	}
}

/**
 * Projects (images stay inside the theme folder; swap them for Media Library images any time).
 *
 * @param array $projects Project rows.
 */
function ivanayao_seed_projects( $projects ) {
	foreach ( $projects as $p ) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'project',
				'post_status'  => 'publish',
				'post_title'   => $p['title'],
				'post_name'    => $p['slug'],
				'post_excerpt' => $p['excerpt'],
				'post_content' => "<!-- wp:paragraph -->\n<p>" . esc_html( $p['about'] ) . "</p>\n<!-- /wp:paragraph -->",
				'menu_order'   => (int) $p['order'],
			)
		);
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		$meta = array(
			'category' => $p['category'],
			'tag'      => $p['tag'],
			'role'     => $p['role'],
			'tools'    => $p['tools'],
			'cover'    => $p['cover'],
			'full'     => $p['full'],
			'reel'     => $p['reel'],
			'gallery'  => implode( "\n", $p['gallery'] ),
		);
		foreach ( $meta as $k => $v ) {
			if ( '' !== $v ) {
				update_post_meta( $id, 'ivanayao_' . $k, $v );
			}
		}
		wp_set_object_terms( $id, $p['service'], 'service' );
	}
}

/**
 * Home, About, Contact and Journal pages, plus reading settings.
 */
function ivanayao_seed_pages() {
	$ids = array();
	foreach ( array( 'home' => __( 'Home', 'ivanayao' ), 'about' => __( 'About', 'ivanayao' ), 'contact' => __( 'Contact', 'ivanayao' ), 'journal' => __( 'Journal', 'ivanayao' ) ) as $slug => $title ) {
		$page = get_page_by_path( $slug );
		$ids[ $slug ] = $page ? $page->ID : wp_insert_post(
			array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'post_title'  => $title,
				'post_name'   => $slug,
			)
		);
	}
	// Only set the front page / posts page if the site hasn't chosen them already.
	if ( 'posts' === get_option( 'show_on_front' ) && ! get_option( 'page_on_front' ) && $ids['home'] && $ids['journal'] ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', (int) $ids['home'] );
		update_option( 'page_for_posts', (int) $ids['journal'] );
	}
}
