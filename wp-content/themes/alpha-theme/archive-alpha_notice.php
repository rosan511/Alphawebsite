<?php
/**
 * Notices (/notices/).
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
get_header();
alpha_page_header( array(
	'title'  => __( 'Notices', 'alpha' ),
	'intro'  => __( 'Official announcements from the firm, including office closures, deadlines and important updates for clients.', 'alpha' ),
	'crumbs' => array( __( 'Notices', 'alpha' ) => '' ),
) );
?>
<section class="section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="notice-list">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/components/notice-row' );
				endwhile;
				?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p class="empty"><?php esc_html_e( 'There are no notices at the moment. New notices will be listed here with their date.', 'alpha' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
