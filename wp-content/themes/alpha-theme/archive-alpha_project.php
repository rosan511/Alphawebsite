<?php
/**
 * Projects archive (/projects/).
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
get_header();
alpha_page_header( array(
	'title'  => __( 'Our projects', 'alpha' ),
	'intro'  => alpha_mod( 'projects_text' ),
	'crumbs' => array( __( 'Projects', 'alpha' ) => '' ),
) );
?>
<section class="section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="proj-list">
				<?php
				while ( have_posts() ) :
					the_post();
					$terms = get_the_terms( get_the_ID(), 'alpha_project_type' );
					?>
					<article class="proj-row reveal">
						<?php $img = alpha_post_image( get_the_ID(), 'alpha-card' ); ?>
						<?php if ( $img ) : ?><a class="proj-row__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php echo $img; // Escaped in alpha_post_image(). ?></a><?php endif; ?>
						<div class="proj-row__head">
							<?php if ( $terms && ! is_wp_error( $terms ) ) : ?><p class="proj__cat"><?php echo esc_html( $terms[0]->name ); ?></p><?php endif; ?>
							<h2><a href="<?php the_permalink(); ?>"><?php echo esc_html( alpha_plain( get_the_title() ) ); ?></a></h2>
						</div>
						<div class="proj-row__body">
							<p><?php echo esc_html( alpha_plain( get_the_excerpt() ) ); ?></p>
							<?php if ( get_post_meta( get_the_ID(), '_alpha_placeholder', true ) ) : ?><?php echo alpha_placeholder_note( __( 'Placeholder: project details and screenshots needed', 'alpha' ) ); ?><?php endif; ?>
							<p><a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'View project', 'alpha' ); ?> <span aria-hidden="true">&rarr;</span></a></p>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<p class="empty"><?php esc_html_e( 'Projects will appear here once they are added.', 'alpha' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_template_part( 'template-parts/home/visit' );
get_footer();
