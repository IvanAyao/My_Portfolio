<?php
/**
 * Header.
 *
 * @package ivanayao
 */

$ivanayao_name  = ivanayao_opt( 'name' );
$ivanayao_links = array(
	array( ivanayao_work_url(), __( 'Work', 'ivanayao' ), is_post_type_archive( 'project' ) || is_singular( 'project' ) ),
	array( home_url( '/#services' ), __( 'Services', 'ivanayao' ), false ),
	array( ivanayao_page_url( 'about' ), __( 'About', 'ivanayao' ), is_page( 'about' ) ),
	array( ivanayao_journal_url(), __( 'Journal', 'ivanayao' ), is_home() || is_singular( 'post' ) ),
);
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?> id="top">
<?php wp_body_open(); ?>
<a class="screen-reader-text skip-link" href="#content"><?php esc_html_e( 'Skip to content', 'ivanayao' ); ?></a>

<header class="site-head">
	<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( $ivanayao_name ); ?>">
		<img src="<?php echo esc_url( ivanayao_logo_url() ); ?>" alt="" width="28" height="28"><?php echo esc_html( $ivanayao_name ); ?>
	</a>
	<nav class="nav" aria-label="<?php esc_attr_e( 'Main', 'ivanayao' ); ?>">
		<?php if ( has_nav_menu( 'primary' ) ) : ?>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'items_wrap'     => '%3$s',
					'depth'          => 1,
					'walker'         => new Ivanayao_Flat_Walker(),
				)
			);
			?>
		<?php else : ?>
			<?php foreach ( $ivanayao_links as $l ) : ?>
				<a class="u<?php echo $l[2] ? ' on' : ''; ?>" href="<?php echo esc_url( $l[0] ); ?>"><?php echo esc_html( $l[1] ); ?></a>
			<?php endforeach; ?>
		<?php endif; ?>
		<a class="pill" href="<?php echo esc_url( ivanayao_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Work with me', 'ivanayao' ); ?></a>
	</nav>
	<button class="menu-btn" type="button" aria-expanded="false" aria-controls="menu"><?php esc_html_e( 'Menu', 'ivanayao' ); ?></button>
</header>

<div class="menu" id="menu" role="dialog" aria-label="<?php esc_attr_e( 'Menu', 'ivanayao' ); ?>">
	<div class="menu-top">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( ivanayao_logo_url() ); ?>" alt="" width="28" height="28"><?php echo esc_html( $ivanayao_name ); ?></a>
		<button class="menu-btn" style="display:block" type="button" data-close><?php esc_html_e( 'Close', 'ivanayao' ); ?></button>
	</div>
	<nav class="menu-links" aria-label="<?php esc_attr_e( 'Mobile', 'ivanayao' ); ?>">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'ivanayao' ); ?></a>
		<?php foreach ( $ivanayao_links as $l ) : ?>
			<a href="<?php echo esc_url( $l[0] ); ?>"><?php echo esc_html( $l[1] ); ?></a>
		<?php endforeach; ?>
		<a href="<?php echo esc_url( ivanayao_page_url( 'contact' ) ); ?>"><?php esc_html_e( 'Contact', 'ivanayao' ); ?></a>
	</nav>
	<div class="menu-foot">
		<span class="muted"><?php echo esc_html( ivanayao_opt( 'role' ) . ', ' . ivanayao_opt( 'location' ) ); ?></span>
		<span><?php echo esc_html( ivanayao_opt( 'email' ) ); ?></span>
		<span><?php echo esc_html( ivanayao_opt( 'phone' ) ); ?></span>
	</div>
</div>

<main id="content">
