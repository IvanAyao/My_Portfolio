<?php
/**
 * Customizer: Appearance → Customize → Portfolio settings.
 *
 * @package ivanayao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register settings.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function ivanayao_customize( $wp_customize ) {
	$wp_customize->add_section(
		'ivanayao',
		array(
			'title'       => __( 'Portfolio settings', 'ivanayao' ),
			'priority'    => 30,
			'description' => __( 'Your details and the home page copy. Projects and services are edited under Projects in the admin menu.', 'ivanayao' ),
		)
	);

	$fields = array(
		'name'      => array( __( 'Your name', 'ivanayao' ), 'text' ),
		'role'      => array( __( 'Role', 'ivanayao' ), 'text' ),
		'location'  => array( __( 'Location', 'ivanayao' ), 'text' ),
		'email'     => array( __( 'Email', 'ivanayao' ), 'email' ),
		'phone'     => array( __( 'Phone', 'ivanayao' ), 'text' ),
		'headline'  => array( __( 'Home headline', 'ivanayao' ), 'text' ),
		'hero_text' => array( __( 'Home text beside the headline', 'ivanayao' ), 'textarea' ),
		'intro'     => array( __( 'Home intro statement', 'ivanayao' ), 'textarea' ),
		'linkedin'  => array( __( 'LinkedIn URL', 'ivanayao' ), 'url' ),
		'instagram' => array( __( 'Instagram URL', 'ivanayao' ), 'url' ),
		'x'         => array( __( 'X URL', 'ivanayao' ), 'url' ),
		'faqs'      => array( __( 'FAQs — one per line, “Question | Answer”', 'ivanayao' ), 'textarea' ),
	);
	$defaults = ivanayao_defaults();

	foreach ( $fields as $key => $f ) {
		$sanitize = 'sanitize_text_field';
		if ( 'email' === $f[1] ) {
			$sanitize = 'sanitize_email';
		} elseif ( 'url' === $f[1] ) {
			$sanitize = 'esc_url_raw';
		} elseif ( 'textarea' === $f[1] ) {
			$sanitize = 'sanitize_textarea_field';
		}
		$wp_customize->add_setting(
			'ivanayao_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => $sanitize,
			)
		);
		$wp_customize->add_control(
			'ivanayao_' . $key,
			array(
				'label'   => $f[0],
				'section' => 'ivanayao',
				'type'    => $f[1],
			)
		);
	}
}
add_action( 'customize_register', 'ivanayao_customize' );
