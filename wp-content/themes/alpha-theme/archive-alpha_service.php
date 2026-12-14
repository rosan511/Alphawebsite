<?php
/**
 * Services overview (/services/).
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
get_header();

alpha_page_header( array(
	'title'   => __( 'Our services', 'alpha' ),
	'intro'   => __( 'Six connected practice areas, so one team can look after your audit, accounts, tax, corporate filings and the systems behind them.', 'alpha' ),
	'crumbs'  => array( __( 'Services', 'alpha' ) => '' ),
	'actions' => true,
) );

$services = new WP_Query( array( 'post_type' => 'alpha_service', 'posts_per_page' => 20, 'orderby' => 'menu_order', 'order' => 'ASC', 'no_found_rows' => true ) );
?>
<section class="section">
	<div class="container">
		<?php if ( $services->have_posts() ) : ?>
			<div class="svc-index">
				<?php foreach ( $services->posts as $p ) : ?>
					<?php $offer = array_slice( alpha_pairs( get_post_meta( $p->ID, '_alpha_offerings', true ) ), 0, 4 ); ?>
					<article class="svc-index__item reveal">
						<h2><a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php echo esc_html( alpha_plain( get_the_title( $p ) ) ); ?></a></h2>
						<p><?php echo esc_html( alpha_plain( get_the_excerpt( $p ) ) ); ?></p>
						<?php if ( $offer ) : ?>
							<ul class="dash-list"><?php foreach ( $offer as $o ) : ?><li><?php echo esc_html( $o['title'] ); ?></li><?php endforeach; ?></ul>
						<?php endif; ?>
						<a class="text-link" href="<?php echo esc_url( get_permalink( $p ) ); ?>"><?php esc_html_e( 'Read more', 'alpha' ); ?> <span aria-hidden="true">&rarr;</span><span class="screen-reader-text">: <?php echo esc_html( alpha_plain( get_the_title( $p ) ) ); ?></span></a>
					</article>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<p><?php esc_html_e( 'Services will appear here once they are added in the admin.', 'alpha' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_template_part( 'template-parts/home/working' );
get_template_part( 'template-parts/home/visit' );
get_footer();
