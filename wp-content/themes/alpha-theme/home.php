<?php
/**
 * Insights and Resources: the blog index (page set as "Posts page").
 * Also used for category archives via archive.php.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
get_header();

$is_cat = is_category();
alpha_page_header( array(
	'title'  => $is_cat ? single_cat_title( '', false ) : __( 'Insights and Resources', 'alpha' ),
	'intro'  => $is_cat && category_description() ? wp_strip_all_tags( category_description() ) : alpha_mod( 'insights_text' ),
	'crumbs' => $is_cat ? array( __( 'Insights', 'alpha' ) => alpha_insights_url(), single_cat_title( '', false ) => '' ) : array( __( 'Insights', 'alpha' ) => '' ),
) );

$cats = get_categories( array( 'hide_empty' => true ) );
?>
<section class="section">
	<div class="container">
		<?php if ( $cats ) : ?>
			<nav class="filters" aria-label="<?php esc_attr_e( 'Topics', 'alpha' ); ?>">
				<a href="<?php echo esc_url( alpha_insights_url() ); ?>" <?php echo $is_cat ? '' : 'aria-current="page"'; ?>><?php esc_html_e( 'All topics', 'alpha' ); ?></a>
				<?php foreach ( $cats as $c ) : ?>
					<a href="<?php echo esc_url( get_category_link( $c ) ); ?>" <?php echo is_category( $c->term_id ) ? 'aria-current="page"' : ''; ?>><?php echo esc_html( $c->name ); ?></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<div class="post-list">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/components/post-card' );
				endwhile;
				?>
			</div>
			<?php the_posts_pagination( array( 'prev_text' => __( 'Newer', 'alpha' ), 'next_text' => __( 'Older', 'alpha' ) ) ); ?>
		<?php else : ?>
			<div class="empty">
				<p><?php esc_html_e( 'Our first articles are on the way. We will publish practical updates on:', 'alpha' ); ?></p>
				<ul class="dash-list">
					<li><?php esc_html_e( 'Accounting and financial reporting', 'alpha' ); ?></li>
					<li><?php esc_html_e( 'Income tax, VAT and withholding tax', 'alpha' ); ?></li>
					<li><?php esc_html_e( 'Audit preparation and internal controls', 'alpha' ); ?></li>
					<li><?php esc_html_e( 'Company and regulatory compliance', 'alpha' ); ?></li>
					<li><?php esc_html_e( 'Business software and technology', 'alpha' ); ?></li>
				</ul>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_template_part( 'template-parts/home/visit' );
get_footer();
