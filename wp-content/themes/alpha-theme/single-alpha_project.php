<?php
/**
 * Single project.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$id      = get_the_ID();
	$details = array_filter( array(
		__( 'Client', 'alpha' )     => get_post_meta( $id, '_alpha_client', true ),
		__( 'Technology', 'alpha' ) => get_post_meta( $id, '_alpha_technology', true ),
		__( 'Year', 'alpha' )       => get_post_meta( $id, '_alpha_year', true ),
	) );
	$terms = get_the_terms( $id, 'alpha_project_type' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		$details = array( __( 'Type', 'alpha' ) => $terms[0]->name ) + $details;
	}
	$link = get_post_meta( $id, '_alpha_link', true );

	alpha_page_header( array(
		'title'  => alpha_plain( get_the_title() ),
		'intro'  => alpha_plain( get_the_excerpt() ),
		'crumbs' => array( __( 'Projects', 'alpha' ) => get_post_type_archive_link( 'alpha_project' ), alpha_plain( get_the_title() ) => '' ),
	) );
	?>
	<section class="section">
		<div class="container article">
			<div class="article__body">
				<?php $img = alpha_post_image( $id, 'alpha-hero' ); ?>
				<?php if ( $img ) : ?><figure class="article__media"><?php echo $img; // Escaped in alpha_post_image(). ?></figure><?php endif; ?>
				<div class="prose"><?php echo wp_kses_post( str_replace( '[PLACEHOLDER]', '', apply_filters( 'the_content', get_the_content() ) ) ); ?></div>
				<?php if ( get_post_meta( $id, '_alpha_placeholder', true ) ) : ?><?php echo alpha_placeholder_note( __( 'Placeholder: project details and screenshots needed', 'alpha' ) ); ?><?php endif; ?>
			</div>
			<aside class="article__aside">
				<?php if ( $details ) : ?>
					<dl class="facts-list">
						<?php foreach ( $details as $label => $value ) : ?><div><dt><?php echo esc_html( $label ); ?></dt><dd><?php echo esc_html( $value ); ?></dd></div><?php endforeach; ?>
					</dl>
				<?php endif; ?>
				<?php if ( $link ) : ?><p><a class="text-link" href="<?php echo esc_url( $link ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Visit the live project', 'alpha' ); ?> <span aria-hidden="true">&rarr;</span></a></p><?php endif; ?>
				<p><a class="btn btn--navy btn--sm" href="<?php echo esc_url( alpha_contact_url( 'it' ) ); ?>"><?php esc_html_e( 'Discuss a similar project', 'alpha' ); ?></a></p>
			</aside>
		</div>
	</section>
	<?php
endwhile;
get_footer();
