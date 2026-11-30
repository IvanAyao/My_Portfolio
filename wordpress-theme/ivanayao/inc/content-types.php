<?php
/**
 * Projects post type, Services taxonomy and their admin fields.
 *
 * @package ivanayao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the post type and taxonomy.
 */
function ivanayao_register_types() {
	register_post_type(
		'project',
		array(
			'labels'       => array(
				'name'          => __( 'Projects', 'ivanayao' ),
				'singular_name' => __( 'Project', 'ivanayao' ),
				'add_new_item'  => __( 'Add new project', 'ivanayao' ),
				'edit_item'     => __( 'Edit project', 'ivanayao' ),
				'all_items'     => __( 'All projects', 'ivanayao' ),
				'menu_name'     => __( 'Projects', 'ivanayao' ),
			),
			'public'       => true,
			'has_archive'  => 'work',
			'rewrite'      => array( 'slug' => 'work', 'with_front' => false ),
			'menu_icon'    => 'dashicons-portfolio',
			'menu_position' => 5,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
			'show_in_rest' => true,
		)
	);

	register_taxonomy(
		'service',
		'project',
		array(
			'labels'            => array(
				'name'          => __( 'Services', 'ivanayao' ),
				'singular_name' => __( 'Service', 'ivanayao' ),
				'add_new_item'  => __( 'Add new service', 'ivanayao' ),
				'edit_item'     => __( 'Edit service', 'ivanayao' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'service' ),
		)
	);
}
add_action( 'init', 'ivanayao_register_types' );

/**
 * Service archive pages go to the filtered work index.
 */
function ivanayao_service_redirect() {
	if ( is_tax( 'service' ) ) {
		$term = get_queried_object();
		wp_safe_redirect( ivanayao_work_url( $term->slug ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'ivanayao_service_redirect' );

/**
 * Show every project on the work archive (filters work client-side).
 *
 * @param WP_Query $q Query.
 */
function ivanayao_archive_query( $q ) {
	if ( ! is_admin() && $q->is_main_query() && $q->is_post_type_archive( 'project' ) ) {
		$q->set( 'posts_per_page', -1 );
		$q->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
	}
}
add_action( 'pre_get_posts', 'ivanayao_archive_query' );

/* ---------- Service fields: tagline and order ---------- */

/**
 * Fields on the "add service" screen.
 */
function ivanayao_service_add_fields() {
	?>
	<div class="form-field">
		<label for="ivanayao_line"><?php esc_html_e( 'Tagline', 'ivanayao' ); ?></label>
		<input type="text" name="ivanayao_line" id="ivanayao_line" value="">
		<p><?php esc_html_e( 'One short punchy line, e.g. “Make the complex feel obvious.”', 'ivanayao' ); ?></p>
	</div>
	<div class="form-field">
		<label for="ivanayao_order"><?php esc_html_e( 'Order', 'ivanayao' ); ?></label>
		<input type="number" name="ivanayao_order" id="ivanayao_order" value="10">
	</div>
	<?php
}
add_action( 'service_add_form_fields', 'ivanayao_service_add_fields' );

/**
 * Fields on the "edit service" screen.
 *
 * @param WP_Term $term Term.
 */
function ivanayao_service_edit_fields( $term ) {
	?>
	<tr class="form-field">
		<th scope="row"><label for="ivanayao_line"><?php esc_html_e( 'Tagline', 'ivanayao' ); ?></label></th>
		<td><input type="text" name="ivanayao_line" id="ivanayao_line" value="<?php echo esc_attr( get_term_meta( $term->term_id, 'ivanayao_line', true ) ); ?>">
		<p class="description"><?php esc_html_e( 'Shown beside the service name. The Description field is the longer text.', 'ivanayao' ); ?></p></td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="ivanayao_order"><?php esc_html_e( 'Order', 'ivanayao' ); ?></label></th>
		<td><input type="number" name="ivanayao_order" id="ivanayao_order" value="<?php echo esc_attr( get_term_meta( $term->term_id, 'ivanayao_order', true ) ); ?>"></td>
	</tr>
	<?php
}
add_action( 'service_edit_form_fields', 'ivanayao_service_edit_fields' );

/**
 * Save service fields.
 *
 * @param int $term_id Term ID.
 */
function ivanayao_service_save( $term_id ) {
	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}
	// Core verifies the term form nonce before these hooks run.
	// phpcs:disable WordPress.Security.NonceVerification.Missing
	if ( isset( $_POST['ivanayao_line'] ) ) {
		update_term_meta( $term_id, 'ivanayao_line', sanitize_text_field( wp_unslash( $_POST['ivanayao_line'] ) ) );
	}
	if ( isset( $_POST['ivanayao_order'] ) ) {
		update_term_meta( $term_id, 'ivanayao_order', (int) $_POST['ivanayao_order'] );
	}
	// phpcs:enable
}
add_action( 'created_service', 'ivanayao_service_save' );
add_action( 'edited_service', 'ivanayao_service_save' );

/* ---------- Project details box ---------- */

/**
 * Field definitions: key => [label, type, help].
 *
 * @return array
 */
function ivanayao_project_fields() {
	return array(
		'category'  => array( __( 'Discipline', 'ivanayao' ), 'text', __( 'e.g. UI/UX Design', 'ivanayao' ) ),
		'tag'       => array( __( 'Sector', 'ivanayao' ), 'text', __( 'e.g. Fintech', 'ivanayao' ) ),
		'role'      => array( __( 'Role in the project', 'ivanayao' ), 'textarea', '' ),
		'tools'     => array( __( 'Tools', 'ivanayao' ), 'text', '' ),
		'url'       => array( __( 'Live website URL', 'ivanayao' ), 'url', __( 'Optional. Shows a “Visit website” button.', 'ivanayao' ) ),
		'cover'     => array( __( 'Cover image (3:4)', 'ivanayao' ), 'image', __( 'Used in grids and sliders. A Featured image, if set, takes priority.', 'ivanayao' ) ),
		'full'      => array( __( 'Full-page screenshot', 'ivanayao' ), 'image', __( 'Optional. A tall website screenshot shown in a scrolling browser frame.', 'ivanayao' ) ),
		'reel'      => array( __( 'Home reel image (16:9)', 'ivanayao' ), 'image', __( 'Optional. Projects with this image appear in the home page slider.', 'ivanayao' ) ),
		'gallery'   => array( __( 'Gallery images', 'ivanayao' ), 'gallery', __( 'One image URL per line.', 'ivanayao' ) ),
		'overview'  => array( __( 'Overview', 'ivanayao' ), 'textarea', __( 'Optional case-study text. Sections only show when filled in.', 'ivanayao' ) ),
		'challenge' => array( __( 'Challenge', 'ivanayao' ), 'textarea', '' ),
		'approach'  => array( __( 'Approach', 'ivanayao' ), 'textarea', '' ),
		'outcome'   => array( __( 'Outcome', 'ivanayao' ), 'textarea', '' ),
		'credits'   => array( __( 'Credits', 'ivanayao' ), 'textarea', __( 'One per line, e.g. “Jane Cruz (Development)”.', 'ivanayao' ) ),
		'quote'     => array( __( 'Client quote', 'ivanayao' ), 'textarea', '' ),
		'quote_by'  => array( __( 'Quote by', 'ivanayao' ), 'text', '' ),
	);
}

/**
 * Register the box.
 */
function ivanayao_project_box() {
	add_meta_box( 'ivanayao_project', __( 'Project details', 'ivanayao' ), 'ivanayao_project_box_html', 'project', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'ivanayao_project_box' );

/**
 * Box markup.
 *
 * @param WP_Post $post Post.
 */
function ivanayao_project_box_html( $post ) {
	wp_nonce_field( 'ivanayao_project', 'ivanayao_project_nonce' );
	echo '<p>' . esc_html__( 'The editor above is the main project description. The Excerpt is the one-line summary used on cards. Image fields take a Media Library URL or a theme path like assets/projects/udial-remit/cover.jpg.', 'ivanayao' ) . '</p>';
	echo '<table class="form-table ivanayao-fields"><tbody>';
	foreach ( ivanayao_project_fields() as $key => $f ) {
		list( $label, $type, $help ) = $f;
		$name  = 'ivanayao_' . $key;
		$value = get_post_meta( $post->ID, $name, true );
		echo '<tr><th scope="row"><label for="' . esc_attr( $name ) . '">' . esc_html( $label ) . '</label></th><td>';
		if ( 'textarea' === $type || 'gallery' === $type ) {
			printf( '<textarea class="large-text" rows="%d" name="%s" id="%s">%s</textarea>', 'gallery' === $type ? 5 : 3, esc_attr( $name ), esc_attr( $name ), esc_textarea( $value ) );
		} else {
			printf( '<input class="large-text" type="%s" name="%s" id="%s" value="%s">', 'url' === $type ? 'url' : 'text', esc_attr( $name ), esc_attr( $name ), esc_attr( $value ) );
		}
		if ( 'image' === $type || 'gallery' === $type ) {
			printf( ' <button type="button" class="button ivanayao-pick" data-target="%s" data-multiple="%d">%s</button>', esc_attr( $name ), 'gallery' === $type ? 1 : 0, esc_html__( 'Choose from Media Library', 'ivanayao' ) );
			if ( 'image' === $type && $value ) {
				printf( '<br><img src="%s" alt="" style="max-height:90px;margin-top:8px;border-radius:4px">', esc_url( ivanayao_src( $value ) ) );
			}
		}
		if ( $help ) {
			echo '<p class="description">' . esc_html( $help ) . '</p>';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
}

/**
 * Save the box.
 *
 * @param int $post_id Post ID.
 */
function ivanayao_project_save( $post_id ) {
	if ( ! isset( $_POST['ivanayao_project_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ivanayao_project_nonce'] ) ), 'ivanayao_project' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( ivanayao_project_fields() as $key => $f ) {
		$name = 'ivanayao_' . $key;
		if ( ! isset( $_POST[ $name ] ) ) {
			continue;
		}
		$raw = wp_unslash( $_POST[ $name ] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		if ( 'url' === $f[1] ) {
			$val = esc_url_raw( $raw );
		} elseif ( in_array( $f[1], array( 'textarea', 'gallery' ), true ) ) {
			$val = sanitize_textarea_field( $raw );
		} else {
			$val = sanitize_text_field( $raw );
		}
		update_post_meta( $post_id, $name, $val );
	}
}
add_action( 'save_post_project', 'ivanayao_project_save' );

/**
 * Media Library picker for the image fields.
 *
 * @param string $hook Admin page.
 */
function ivanayao_admin_assets( $hook ) {
	$screen = get_current_screen();
	if ( ! $screen || 'project' !== $screen->post_type || ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script( 'ivanayao-admin', get_theme_file_uri( 'assets/js/admin.js' ), array( 'jquery' ), IVANAYAO_VERSION, true );
}
add_action( 'admin_enqueue_scripts', 'ivanayao_admin_assets' );

/**
 * Thumbnail column in the projects list.
 *
 * @param array $cols Columns.
 * @return array
 */
function ivanayao_project_columns( $cols ) {
	$out = array();
	foreach ( $cols as $k => $v ) {
		if ( 'title' === $k ) {
			$out['ivanayao_cover'] = __( 'Cover', 'ivanayao' );
		}
		$out[ $k ] = $v;
	}
	return $out;
}
add_filter( 'manage_project_posts_columns', 'ivanayao_project_columns' );

/**
 * Thumbnail column content.
 *
 * @param string $col     Column.
 * @param int    $post_id Post ID.
 */
function ivanayao_project_column( $col, $post_id ) {
	if ( 'ivanayao_cover' === $col ) {
		$p = ivanayao_project( $post_id );
		if ( $p['cover'] ) {
			printf( '<img src="%s" alt="" style="width:48px;height:64px;object-fit:cover;border-radius:3px">', esc_url( $p['cover'] ) );
		}
	}
}
add_action( 'manage_project_posts_custom_column', 'ivanayao_project_column', 10, 2 );
