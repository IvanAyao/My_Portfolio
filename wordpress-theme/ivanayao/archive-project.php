<?php
/**
 * Work index (/work/): every project, filter by service, grid or list.
 *
 * @package ivanayao
 */

get_header();

$ivanayao_all      = array();
while ( have_posts() ) {
	the_post();
	$ivanayao_all[] = ivanayao_project( get_post() );
}
$ivanayao_services = ivanayao_services();
$ivanayao_slugs    = wp_list_pluck( $ivanayao_services, 'slug' );
$ivanayao_initial  = isset( $_GET['filter'] ) ? sanitize_title( wp_unslash( $_GET['filter'] ) ) : 'all'; // phpcs:ignore WordPress.Security.NonceVerification
if ( ! in_array( $ivanayao_initial, $ivanayao_slugs, true ) ) {
	$ivanayao_initial = 'all';
}
$ivanayao_counts = array_count_values( array_map( function ( $p ) { return $p['service'] ? $p['service']->slug : ''; }, $ivanayao_all ) );
?>

<section class="page-hero wrap">
	<h1 class="display rise"><?php esc_html_e( 'Case studies', 'ivanayao' ); ?></h1>
	<p class="lead rise" style="--d:.1s"><?php echo esc_html( sprintf( /* translators: %d count */ __( 'Websites, products, characters and print — %d projects for brands across fintech, government, nonprofits, faith and play.', 'ivanayao' ), count( $ivanayao_all ) ) ); ?></p>
</section>

<div class="wrap" data-view="grid" id="work" data-initial="<?php echo esc_attr( $ivanayao_initial ); ?>">
	<div class="toolbar">
		<div class="chips" role="group" aria-label="<?php esc_attr_e( 'Filter by service', 'ivanayao' ); ?>">
			<button class="chip" type="button" data-f="all" aria-pressed="<?php echo 'all' === $ivanayao_initial ? 'true' : 'false'; ?>"><?php esc_html_e( 'All', 'ivanayao' ); ?><sup><?php echo (int) count( $ivanayao_all ); ?></sup></button>
			<?php foreach ( $ivanayao_services as $s ) : ?>
				<button class="chip" type="button" data-f="<?php echo esc_attr( $s->slug ); ?>" aria-pressed="<?php echo $s->slug === $ivanayao_initial ? 'true' : 'false'; ?>"><?php echo esc_html( $s->name ); ?><sup><?php echo (int) ( isset( $ivanayao_counts[ $s->slug ] ) ? $ivanayao_counts[ $s->slug ] : 0 ); ?></sup></button>
			<?php endforeach; ?>
		</div>
		<div class="views" role="group" aria-label="<?php esc_attr_e( 'Layout', 'ivanayao' ); ?>">
			<button type="button" data-v="grid" aria-pressed="true"><?php esc_html_e( 'Grid', 'ivanayao' ); ?></button>
			<button type="button" data-v="list" aria-pressed="false"><?php esc_html_e( 'List', 'ivanayao' ); ?></button>
		</div>
	</div>

	<?php if ( $ivanayao_all ) : ?>
		<div class="index-grid">
			<?php
			foreach ( $ivanayao_all as $p ) {
				ivanayao_card( $p, array( 'excerpt' => true, 'parallax' => true ) );
			}
			?>
		</div>
		<div class="index-list">
			<?php foreach ( $ivanayao_all as $p ) : ?>
				<a class="lrow" href="<?php echo esc_url( $p['link'] ); ?>" data-service="<?php echo esc_attr( $p['service'] ? $p['service']->slug : '' ); ?>">
					<span class="t"><?php echo esc_html( $p['title'] ); ?></span>
					<span class="m"><?php echo esc_html( $p['category'] ); ?></span>
					<span class="m"><?php echo esc_html( $p['tag'] ); ?></span>
					<span class="go"><?php echo ivanayao_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<?php if ( $p['cover'] ) : ?>
						<span class="peek media" aria-hidden="true"><img src="<?php echo esc_url( $p['cover'] ); ?>" alt="" loading="lazy"></span>
					<?php endif; ?>
				</a>
			<?php endforeach; ?>
		</div>
	<?php else : ?>
		<p class="empty"><?php esc_html_e( 'No projects yet. Add one under Projects → Add new project.', 'ivanayao' ); ?></p>
	<?php endif; ?>
</div>

<?php
get_footer();
