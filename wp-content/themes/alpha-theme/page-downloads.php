<?php
/**
 * Downloads page (slug: downloads). Files come from Admin > Downloads.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	$files = post_type_exists( 'alpha_download' ) ? get_posts( array( 'post_type' => 'alpha_download', 'numberposts' => 50, 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'DESC' ) ) ) : array();
	alpha_page_header( array(
		'title'  => alpha_plain( get_the_title() ),
		'intro'  => has_excerpt() ? alpha_plain( get_the_excerpt() ) : __( 'Free checklists and rate charts for businesses in Nepal. Print them, share them with your accounts team, or call us if anything is unclear.', 'alpha' ),
		'crumbs' => array( alpha_plain( get_the_title() ) => '' ),
	) );
	?>
	<section class="section">
		<div class="container">
			<?php if ( '' !== trim( get_the_content() ) ) : ?><div class="prose"><?php the_content(); ?></div><?php endif; ?>
			<?php if ( $files ) : ?>
				<ul class="files">
					<?php foreach ( $files as $f ) : ?>
						<?php
						$url  = get_post_meta( $f->ID, '_alpha_file_url', true );
						$meta = get_post_meta( $f->ID, '_alpha_file_meta', true );
						if ( ! $url ) {
							continue;
						}
						?>
						<li class="file">
							<div class="file__text">
								<h2 class="file__title"><a href="<?php echo esc_url( $url ); ?>" download><?php echo esc_html( alpha_plain( get_the_title( $f ) ) ); ?></a></h2>
								<?php if ( $f->post_excerpt ) : ?><p><?php echo esc_html( $f->post_excerpt ); ?></p><?php endif; ?>
							</div>
							<?php if ( $meta ) : ?><span class="file__meta"><?php echo esc_html( $meta ); ?></span><?php endif; ?>
							<a class="btn btn--line btn--sm" href="<?php echo esc_url( $url ); ?>" download><?php esc_html_e( 'Download', 'alpha' ); ?></a>
						</li>
					<?php endforeach; ?>
				</ul>
				<p class="files__note"><?php esc_html_e( 'These summaries are for general guidance and reflect the law on the date shown on each file. Rates and deadlines change with each budget, so check with us before you act on them.', 'alpha' ); ?></p>
			<?php else : ?>
				<p class="empty"><?php esc_html_e( 'Files will appear here once they are added under Downloads in the admin.', 'alpha' ); ?></p>
			<?php endif; ?>
		</div>
	</section>
	<?php
	get_template_part( 'template-parts/home/visit' );
endwhile;
get_footer();
