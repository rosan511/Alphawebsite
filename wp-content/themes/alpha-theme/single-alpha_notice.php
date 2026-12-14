<?php
/**
 * Single notice.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$file = get_post_meta( get_the_ID(), '_alpha_notice_file', true );
	alpha_page_header( array(
		'title'  => alpha_plain( get_the_title() ),
		'intro'  => sprintf( /* translators: %s: date */ __( 'Published %s', 'alpha' ), get_the_date() ),
		'crumbs' => array( __( 'Notices', 'alpha' ) => get_post_type_archive_link( 'alpha_notice' ), alpha_plain( get_the_title() ) => '' ),
	) );
	?>
	<section class="section">
		<div class="container article">
			<div class="article__body">
				<div class="prose"><?php the_content(); ?></div>
				<?php if ( $file ) : ?><p><a class="btn btn--navy" href="<?php echo esc_url( $file ); ?>"><?php esc_html_e( 'Download attachment', 'alpha' ); ?></a></p><?php endif; ?>
			</div>
			<aside class="article__aside">
				<p><a class="text-link" href="<?php echo esc_url( get_post_type_archive_link( 'alpha_notice' ) ); ?>"><span aria-hidden="true">&larr;</span> <?php esc_html_e( 'All notices', 'alpha' ); ?></a></p>
			</aside>
		</div>
	</section>
	<?php
endwhile;
get_footer();
