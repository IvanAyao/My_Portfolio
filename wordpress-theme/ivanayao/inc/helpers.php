<?php
/**
 * Template helpers.
 *
 * @package ivanayao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default values for the Customizer settings.
 *
 * @return array
 */
function ivanayao_defaults() {
	return array(
		'name'      => 'Ivan Ayao',
		'role'      => 'UI/UX & Graphic Designer',
		'location'  => 'Philippines',
		'email'     => 'ivan.ayao@gmail.com',
		'phone'     => '+63 927 650 6206',
		'headline'  => 'Design that earns a second look.',
		'hero_text' => 'Ivan Ayao is a UI/UX & graphic designer in the Philippines, making websites, illustration and brand work for teams that want to stand out.',
		'intro'     => 'I design websites, products, characters and brand pieces for teams in fintech, government, nonprofits and faith communities — work that looks as considered as the people behind it.',
		'linkedin'  => 'https://linkedin.com/',
		'instagram' => 'https://instagram.com/',
		'x'         => 'https://x.com/',
		'faqs'      => implode(
			"\n",
			array(
				'How does a new project start? | With a conversation. I get to know your goals, references, timeline and the kind of presence you want to build. From there we shape the scope, agree on a direction and set up a process that feels clear from day one.',
				'What kind of projects do you take on? | Websites and product UI, illustration and character design, logos and print. Some projects are small and focused, others are full systems with many outputs.',
				'Do you only work with established brands? | No. I work with early-stage teams and established organisations alike. What matters is the ambition behind the project, not the size of the brand.',
				'Do you work with developers? | Yes — most of my web projects were built hand in hand with a developer. I prepare clean files, specs and assets, and stay involved through build and launch.',
				'How long does a typical project take? | It depends on scope. A focused landing page can take a couple of weeks; a full website or illustration set takes longer. I’ll give you a clear timeline before we start.',
				"What if I'm not sure what I need yet? | That's completely fine. Many projects start with a hunch or a rough reference. I’ll help turn it into a clear brief before any design work begins.",
			)
		),
	);
}

/**
 * Read a Customizer setting.
 *
 * @param string $key Setting key.
 * @return string
 */
function ivanayao_opt( $key ) {
	$d = ivanayao_defaults();
	return (string) get_theme_mod( 'ivanayao_' . $key, isset( $d[ $key ] ) ? $d[ $key ] : '' );
}

/**
 * Resolve an image path: full URLs pass through, theme-relative paths
 * (like "assets/projects/x/cover.jpg") point into the theme folder.
 *
 * @param string $path Path or URL.
 * @return string
 */
function ivanayao_src( $path ) {
	$path = trim( (string) $path );
	if ( '' === $path ) {
		return '';
	}
	if ( preg_match( '#^(https?:)?//#', $path ) || 0 === strpos( $path, '/' ) ) {
		return $path;
	}
	return get_theme_file_uri( $path );
}

/**
 * The logo image URL (Customizer logo if set, else the bundled one).
 *
 * @return string
 */
function ivanayao_logo_url() {
	$id = get_theme_mod( 'custom_logo' );
	if ( $id ) {
		$src = wp_get_attachment_image_url( $id, 'thumbnail' );
		if ( $src ) {
			return $src;
		}
	}
	return get_theme_file_uri( 'assets/img/logo.png' );
}

/**
 * Social links that have a URL.
 *
 * @return array label => url
 */
function ivanayao_socials() {
	$out = array();
	foreach ( array( 'linkedin' => 'LinkedIn', 'instagram' => 'Instagram', 'x' => 'X' ) as $key => $label ) {
		$url = ivanayao_opt( $key );
		if ( $url ) {
			$out[ $label ] = $url;
		}
	}
	return $out;
}

/**
 * FAQs from the Customizer ("Question | Answer" per line).
 *
 * @return array
 */
function ivanayao_faqs() {
	$out = array();
	foreach ( preg_split( '/\r\n|\r|\n/', ivanayao_opt( 'faqs' ) ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		if ( 2 === count( $parts ) && '' !== $parts[0] ) {
			$out[] = array( 'q' => $parts[0], 'a' => $parts[1] );
		}
	}
	return $out;
}

/**
 * Services (terms of the "service" taxonomy) in their set order.
 *
 * @return WP_Term[]
 */
function ivanayao_services() {
	$terms = get_terms(
		array(
			'taxonomy'   => 'service',
			'hide_empty' => false,
			'meta_key'   => 'ivanayao_order', // phpcs:ignore WordPress.DB.SlowDBQuery
			'orderby'    => 'meta_value_num',
			'order'      => 'ASC',
		)
	);
	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		$terms = get_terms( array( 'taxonomy' => 'service', 'hide_empty' => false ) );
	}
	return is_wp_error( $terms ) ? array() : $terms;
}

/**
 * Projects, in menu order.
 *
 * @param array $args Extra WP_Query args.
 * @return WP_Post[]
 */
function ivanayao_projects( $args = array() ) {
	return get_posts(
		array_merge(
			array(
				'post_type'      => 'project',
				'posts_per_page' => -1,
				'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
				'post_status'    => 'publish',
			),
			$args
		)
	);
}

/**
 * Everything a template needs about one project.
 *
 * @param WP_Post|int $post Project.
 * @return array
 */
function ivanayao_project( $post ) {
	$post = get_post( $post );
	$m    = function ( $key ) use ( $post ) {
		return (string) get_post_meta( $post->ID, 'ivanayao_' . $key, true );
	};
	$lines = function ( $text ) {
		return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $text ) ) ) );
	};
	$terms   = get_the_terms( $post, 'service' );
	$service = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
	$cover   = has_post_thumbnail( $post ) ? get_the_post_thumbnail_url( $post, 'large' ) : ivanayao_src( $m( 'cover' ) );

	return array(
		'id'        => $post->ID,
		'slug'      => $post->post_name,
		'title'     => get_the_title( $post ),
		'link'      => get_permalink( $post ),
		'excerpt'   => has_excerpt( $post ) ? get_the_excerpt( $post ) : '',
		'service'   => $service,
		'category'  => $m( 'category' ),
		'tag'       => $m( 'tag' ),
		'role'      => $m( 'role' ),
		'tools'     => $m( 'tools' ),
		'cover'     => $cover,
		'full'      => ivanayao_src( $m( 'full' ) ),
		'reel'      => ivanayao_src( $m( 'reel' ) ),
		'gallery'   => array_map( 'ivanayao_src', $lines( $m( 'gallery' ) ) ),
		'url'       => $m( 'url' ),
		'overview'  => $m( 'overview' ),
		'challenge' => $m( 'challenge' ),
		'approach'  => $m( 'approach' ),
		'outcome'   => $m( 'outcome' ),
		'credits'   => $lines( $m( 'credits' ) ),
		'quote'     => $m( 'quote' ),
		'quote_by'  => $m( 'quote_by' ),
	);
}

/**
 * "1 project" / "5 projects".
 *
 * @param int $n Count.
 * @return string
 */
function ivanayao_count( $n ) {
	/* translators: %d: number of projects */
	return sprintf( _n( '%d project', '%d projects', $n, 'ivanayao' ), $n );
}

/**
 * Arrow glyph.
 *
 * @param string $dir Arrow.
 * @return string
 */
function ivanayao_arrow( $dir = '→' ) {
	return '<span class="ar" aria-hidden="true">' . esc_html( $dir ) . '</span>';
}

/**
 * Link to the work index, optionally filtered by a service.
 *
 * @param string $service Service slug.
 * @return string
 */
function ivanayao_work_url( $service = '' ) {
	$url = get_post_type_archive_link( 'project' );
	return $service ? add_query_arg( 'filter', $service, $url ) : $url;
}

/**
 * Permalink of the page using a slug (About / Contact), with a fallback.
 *
 * @param string $slug Page slug.
 * @return string
 */
function ivanayao_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/**
 * Journal (posts page) URL.
 *
 * @return string
 */
function ivanayao_journal_url() {
	$id = (int) get_option( 'page_for_posts' );
	return $id ? get_permalink( $id ) : home_url( '/?post_type=post' );
}

/**
 * Print a project card.
 *
 * @param array $p     Project data.
 * @param array $args  ratio, excerpt, parallax, class.
 */
function ivanayao_card( $p, $args = array() ) {
	$args = wp_parse_args( $args, array( 'ratio' => 'r-34', 'excerpt' => false, 'parallax' => false, 'class' => '' ) );
	?>
	<a class="card hover-zoom <?php echo esc_attr( $args['class'] ); ?>" href="<?php echo esc_url( $p['link'] ); ?>" data-cursor="<?php esc_attr_e( 'View case', 'ivanayao' ); ?>" data-service="<?php echo esc_attr( $p['service'] ? $p['service']->slug : '' ); ?>">
		<div class="media <?php echo esc_attr( $args['ratio'] ); ?>"<?php echo $args['parallax'] ? ' data-parallax="6"' : ''; ?>>
			<?php if ( $p['cover'] ) : ?>
				<img src="<?php echo esc_url( $p['cover'] ); ?>" alt="<?php echo esc_attr( $p['title'] . ( $p['category'] ? ' — ' . $p['category'] : '' ) ); ?>" loading="lazy" draggable="false">
			<?php endif; ?>
		</div>
		<div class="cap"><span class="t"><?php echo esc_html( $p['title'] ); ?></span><span class="m"><?php echo esc_html( $p['tag'] ); ?></span></div>
		<?php if ( $args['excerpt'] && $p['excerpt'] ) : ?>
			<p class="ex"><?php echo esc_html( $p['excerpt'] ); ?></p>
		<?php endif; ?>
	</a>
	<?php
}

/**
 * Print the FAQ list.
 */
function ivanayao_faq_list() {
	$faqs = ivanayao_faqs();
	if ( ! $faqs ) {
		return;
	}
	echo '<div class="faq">';
	foreach ( $faqs as $f ) {
		printf( '<details><summary>%s</summary><p>%s</p></details>', esc_html( $f['q'] ), esc_html( $f['a'] ) );
	}
	echo '</div>';
}

/**
 * Print the services list.
 *
 * @param bool $thumbs Show hover thumbnails.
 */
function ivanayao_services_list( $thumbs = true ) {
	echo '<div class="svc-list">';
	foreach ( ivanayao_services() as $s ) {
		$items = ivanayao_projects( array( 'tax_query' => array( array( 'taxonomy' => 'service', 'terms' => $s->term_id ) ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		?>
		<a class="svc" href="<?php echo esc_url( ivanayao_work_url( $s->slug ) ); ?>">
			<span class="name"><?php echo esc_html( $s->name ); ?></span>
			<span class="line"><?php echo esc_html( get_term_meta( $s->term_id, 'ivanayao_line', true ) ); ?></span>
			<p><?php echo esc_html( $s->description ); ?></p>
			<span class="count"><?php echo esc_html( ivanayao_count( count( $items ) ) ); ?> <?php echo ivanayao_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
			<?php if ( $thumbs ) : ?>
				<span class="thumbs" aria-hidden="true">
					<?php
					foreach ( array_slice( $items, 0, 5 ) as $item ) {
						$d = ivanayao_project( $item );
						if ( $d['cover'] ) {
							printf( '<img src="%s" alt="" loading="lazy">', esc_url( $d['cover'] ) );
						}
					}
					?>
				</span>
			<?php endif; ?>
		</a>
		<?php
	}
	echo '</div>';
}

/**
 * Section heading: small label left, statement right.
 *
 * @param string $label     Label.
 * @param string $statement Statement.
 * @param string $extra     Optional HTML under the statement (already escaped).
 * @param string $tag       Heading tag.
 */
function ivanayao_sec_head( $label, $statement, $extra = '', $tag = 'h2' ) {
	printf(
		'<div class="sec-head"><p class="label">%1$s</p><%3$s class="statement">%2$s</%3$s>%4$s</div>',
		esc_html( $label ),
		esc_html( $statement ),
		tag_escape( $tag ),
		$extra ? '<div class="row-end">' . $extra . '</div>' : '' // phpcs:ignore WordPress.Security.EscapeOutput
	);
}

/**
 * Prints menu items as plain links (no list markup) to match the header design.
 */
class Ivanayao_Flat_Walker extends Walker_Nav_Menu {
	/**
	 * No sub-menu wrappers.
	 *
	 * @param string   $output Output.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Args.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {}

	/**
	 * No sub-menu wrappers.
	 *
	 * @param string   $output Output.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Args.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {}

	/**
	 * One link per item.
	 *
	 * @param string   $output Output.
	 * @param WP_Post  $item   Item.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Args.
	 * @param int      $id     ID.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$current = in_array( 'current-menu-item', (array) $item->classes, true ) || in_array( 'current-menu-ancestor', (array) $item->classes, true );
		$output .= sprintf(
			'<a class="u%s" href="%s"%s>%s</a>',
			$current ? ' on' : '',
			esc_url( $item->url ),
			$item->target ? ' target="' . esc_attr( $item->target ) . '" rel="noopener"' : '',
			esc_html( $item->title )
		);
	}

	/**
	 * Nothing to close.
	 *
	 * @param string   $output Output.
	 * @param WP_Post  $item   Item.
	 * @param int      $depth  Depth.
	 * @param stdClass $args   Args.
	 */
	public function end_el( &$output, $item, $depth = 0, $args = null ) {}
}

/**
 * Small numbers as words ("four") for headings.
 *
 * @param int $n Number.
 * @return string
 */
function ivanayao_number_word( $n ) {
	$words = array( 'no', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten' );
	return isset( $words[ $n ] ) ? $words[ $n ] : (string) $n;
}
