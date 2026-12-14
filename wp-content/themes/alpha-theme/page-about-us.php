<?php
/**
 * About Us page (slug: about-us).
 *
 * Page text: the page's own content if staff have written it, otherwise the
 * About text from Customizer > Homepage: About. Team and testimonials come
 * from their own sections in the admin.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	$has_content = '' !== trim( get_the_content() );

	alpha_page_header( array(
		'title'  => alpha_plain( get_the_title() ),
		'intro'  => alpha_mod( 'about_title' ),
		'crumbs' => array( alpha_plain( get_the_title() ) => '' ),
	) );
	?>
	<section class="section">
		<div class="container about">
			<div>
				<div class="about__text prose">
					<?php
					if ( $has_content ) {
						the_content();
					} else {
						echo alpha_paragraphs( alpha_mod( 'about_text' ) ); // Escaped inside.
					}
					?>
				</div>
				<?php $points = alpha_lines( alpha_mod( 'about_points' ) ); ?>
				<?php if ( $points ) : ?>
					<ul class="dash-list about__points"><?php foreach ( $points as $point ) : ?><li><?php echo esc_html( $point ); ?></li><?php endforeach; ?></ul>
				<?php endif; ?>
			</div>
			<aside class="about__side">
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="about__photo"><?php the_post_thumbnail( 'alpha-card' ); ?></figure>
				<?php else : ?>
					<?php alpha_setting_photo( 'about_image', 'alpha-card', 'about__photo', __( 'Reviewing documents with a calculator and laptop', 'alpha' ) ); ?>
				<?php endif; ?>
				<div class="statement"><h3><?php esc_html_e( 'Vision', 'alpha' ); ?></h3><p><?php echo esc_html( alpha_mod( 'about_vision' ) ); ?></p></div>
				<div class="statement"><h3><?php esc_html_e( 'Mission', 'alpha' ); ?></h3><p><?php echo esc_html( alpha_mod( 'about_mission' ) ); ?></p></div>
				<dl class="facts-list">
					<div><dt><?php esc_html_e( 'Registered name', 'alpha' ); ?></dt><dd><?php echo esc_html( alpha_mod( 'company_name' ) ); ?></dd></div>
					<div><dt><?php esc_html_e( 'Established', 'alpha' ); ?></dt><dd><?php echo esc_html( alpha_mod( 'established' ) ); ?></dd></div>
					<div><dt><?php esc_html_e( 'Office', 'alpha' ); ?></dt><dd><?php echo esc_html( alpha_mod( 'address' ) ); ?></dd></div>
				</dl>
			</aside>
		</div>
	</section>

	<?php
	get_template_part( 'template-parts/home/working' );

	// Team.
	$team = new WP_Query( array( 'post_type' => 'alpha_team', 'posts_per_page' => 24, 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ), 'no_found_rows' => true ) );
	if ( $team->have_posts() ) :
		?>
		<section class="section" id="team" aria-labelledby="team-title">
			<div class="container">
				<?php alpha_section_head( array( 'title' => __( 'Our team', 'alpha' ), 'text' => __( 'The people who lead our work and look after our clients.', 'alpha' ), 'id' => 'team-title' ) ); ?>
				<div class="people">
					<?php foreach ( $team->posts as $m ) : ?>
						<?php get_template_part( 'template-parts/components/person', null, array( 'post' => $m ) ); ?>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
	endif;

	// Client quotes (Admin > Client quotes).
	$quotes = alpha_get_quotes( false, 6 );
	if ( $quotes ) :
		?>
		<section class="section section--tint" aria-labelledby="quotes-title">
			<div class="container">
				<?php alpha_section_head( array( 'title' => alpha_mod( 'quotes_title' ), 'id' => 'quotes-title' ) ); ?>
				<div class="quotes">
					<?php foreach ( $quotes as $q ) : ?>
						<figure class="quote reveal">
							<blockquote><?php echo wp_kses_post( wpautop( $q->post_content ) ); ?></blockquote>
							<figcaption><strong><?php echo esc_html( alpha_plain( get_the_title( $q ) ) ); ?></strong><?php if ( get_post_meta( $q->ID, '_alpha_author_role', true ) ) : ?><span><?php echo esc_html( get_post_meta( $q->ID, '_alpha_author_role', true ) ); ?></span><?php endif; ?></figcaption>
						</figure>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
	endif;

	get_template_part( 'template-parts/home/visit' );
endwhile;

get_footer();
