<?php
/**
 * Fallback template (search results and anything without a specific template).
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
get_header();
alpha_page_header( array(
	'title'  => is_search() ? sprintf( /* translators: %s: search term */ __( 'Search results for "%s"', 'alpha' ), get_search_query() ) : wp_strip_all_tags( get_the_archive_title() ),
	'crumbs' => array( is_search() ? __( 'Search', 'alpha' ) : __( 'Archive', 'alpha' ) => '' ),
) );
?>
<section class="section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="post-list">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/components/post-card' );
				endwhile;
				?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p class="empty"><?php esc_html_e( 'Nothing was found.', 'alpha' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
