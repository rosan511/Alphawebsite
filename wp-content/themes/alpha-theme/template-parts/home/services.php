<?php
/**
 * Homepage: what we do. Audit and Consultancy are written out in full;
 * the other services follow as a short list.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
$services = alpha_get_home_services();
$lead     = array_values( array_filter( $services, function ( $s ) { return ! empty( $s['featured'] ); } ) );
$rest     = array();
if ( post_type_exists( 'alpha_service' ) ) {
	$q = get_posts( array( 'post_type' => 'alpha_service', 'numberposts' => 12, 'orderby' => 'menu_order', 'order' => 'ASC', 'meta_query' => array( array( 'key' => '_alpha_featured', 'compare' => 'NOT EXISTS' ) ) ) );
	foreach ( $q as $p ) {
		$rest[] = array( 'title' => alpha_plain( get_the_title( $p ) ), 'excerpt' => alpha_plain( get_the_excerpt( $p ) ), 'url' => get_permalink( $p ) );
	}
}
if ( ! $rest ) {
	$rest = array_values( array_filter( $services, function ( $s ) { return empty( $s['featured'] ); } ) );
}
?>
<section class="block" id="services" aria-labelledby="services-title">
	<div class="container">
		<div class="whatwedo">
			<div class="whatwedo__intro">
				<h2 id="services-title"><?php echo esc_html( alpha_mod( 'services_title' ) ); ?></h2>
				<p><?php echo esc_html( alpha_mod( 'services_text' ) ); ?></p>
			</div>

			<?php foreach ( $lead as $i => $service ) : ?>
				<article class="lead-service lead-service--<?php echo (int) $i + 1; ?>">
					<h3><a href="<?php echo esc_url( alpha_link( $service['url'] ) ); ?>"><?php echo esc_html( $service['title'] ); ?></a></h3>
					<p><?php echo esc_html( $service['excerpt'] ); ?></p>
					<?php if ( ! empty( $service['points'] ) ) : ?>
						<ul class="plain-list"><?php foreach ( $service['points'] as $point ) : ?><li><?php echo esc_html( $point ); ?></li><?php endforeach; ?></ul>
					<?php endif; ?>
					<a class="more" href="<?php echo esc_url( alpha_link( $service['url'] ) ); ?>"><?php echo esc_html( sprintf( /* translators: %s service */ __( 'More on %s', 'alpha' ), strtolower( $service['title'] ) ) ); ?></a>
				</article>
			<?php endforeach; ?>

			<div class="also">
				<h3 class="also__title"><?php esc_html_e( 'We also handle', 'alpha' ); ?></h3>
				<ul>
					<?php foreach ( $rest as $service ) : ?>
						<li><a href="<?php echo esc_url( alpha_link( $service['url'] ) ); ?>"><strong><?php echo esc_html( $service['title'] ); ?></strong><span><?php echo esc_html( $service['excerpt'] ); ?></span></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
		<?php alpha_price_note( 'price-note--home' ); ?>
	</div>
</section>
