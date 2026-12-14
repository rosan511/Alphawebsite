<?php
/**
 * Single service page.
 *
 * Sections come from the "Service page sections" box in the admin;
 * an empty box hides its section.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	$id        = get_the_ID();
	$slug      = get_post_field( 'post_name', $id );
	$topic     = alpha_topic_for_service( $slug );
	$offerings = alpha_pairs( get_post_meta( $id, '_alpha_offerings', true ) );
	$benefits  = alpha_lines( get_post_meta( $id, '_alpha_benefits', true ) );
	$uses      = alpha_pairs( get_post_meta( $id, '_alpha_applications', true ) );
	$faqs      = alpha_pairs( get_post_meta( $id, '_alpha_faqs', true ) );
	$services_archive = get_post_type_archive_link( 'alpha_service' );

	$toc = array( 'overview' => __( 'Overview', 'alpha' ) );
	if ( $offerings ) { $toc['what-we-offer'] = __( 'What we offer', 'alpha' ); }
	if ( $benefits ) { $toc['benefits'] = __( 'Benefits', 'alpha' ); }
	if ( $uses ) { $toc['who-it-helps'] = __( 'Who it helps', 'alpha' ); }
	if ( $faqs ) { $toc['faqs'] = __( 'Questions', 'alpha' ); }

	alpha_page_header( array(
		'title'   => alpha_plain( get_the_title() ),
		'intro'   => alpha_plain( get_the_excerpt() ),
		'crumbs'  => array( __( 'Services', 'alpha' ) => $services_archive, alpha_plain( get_the_title() ) => '' ),
		'actions' => true,
		'topic'   => $topic,
	) );
	?>

	<div class="section doc">
		<div class="container doc__grid">
			<nav class="doc__toc" aria-label="<?php esc_attr_e( 'On this page', 'alpha' ); ?>">
				<p><?php esc_html_e( 'On this page', 'alpha' ); ?></p>
				<ol>
					<?php foreach ( $toc as $anchor => $label ) : ?>
						<li><a href="#<?php echo esc_attr( $anchor ); ?>"><?php echo esc_html( $label ); ?></a></li>
					<?php endforeach; ?>
				</ol>
				<a class="btn btn--navy btn--sm" href="<?php echo esc_url( alpha_contact_url( $topic ) ); ?>"><?php esc_html_e( 'Ask about this service', 'alpha' ); ?></a>
			</nav>

			<div class="doc__body">
				<section id="overview" class="doc__section">
					<h2 class="screen-reader-text"><?php esc_html_e( 'Overview', 'alpha' ); ?></h2>
					<div class="prose prose--lead"><?php the_content(); ?></div>
				</section>

				<?php if ( in_array( get_post_field( 'post_name', $id ), array( 'taxation-compliance', 'accounting-bookkeeping' ), true ) ) : ?>
					<?php alpha_price_note( 'price-note--doc' ); ?>
				<?php endif; ?>

				<?php if ( $offerings ) : ?>
					<section id="what-we-offer" class="doc__section" aria-labelledby="h-offer">
						<h2 id="h-offer"><?php esc_html_e( 'What we offer', 'alpha' ); ?></h2>
						<div class="offer-grid">
							<?php foreach ( $offerings as $o ) : ?>
								<div class="offer">
									<h3><?php echo esc_html( $o['title'] ); ?></h3>
									<p><?php alpha_text_with_note( $o['text'] ); ?></p>
								</div>
							<?php endforeach; ?>
						</div>
					</section>
				<?php endif; ?>

				<?php if ( $benefits ) : ?>
					<section id="benefits" class="doc__section doc__section--panel" aria-labelledby="h-benefits">
						<h2 id="h-benefits"><?php esc_html_e( 'What you gain', 'alpha' ); ?></h2>
						<ul class="benefits">
							<?php foreach ( $benefits as $b ) : ?><li><?php echo esc_html( $b ); ?></li><?php endforeach; ?>
						</ul>
					</section>
				<?php endif; ?>

				<?php if ( $uses ) : ?>
					<section id="who-it-helps" class="doc__section" aria-labelledby="h-uses">
						<h2 id="h-uses"><?php esc_html_e( 'Who it helps', 'alpha' ); ?></h2>
						<dl class="def-rows">
							<?php foreach ( $uses as $u ) : ?>
								<div><dt><?php echo esc_html( $u['title'] ); ?></dt><dd><?php alpha_text_with_note( $u['text'] ); ?></dd></div>
							<?php endforeach; ?>
						</dl>
					</section>
				<?php endif; ?>

				<?php if ( $faqs ) : ?>
					<section id="faqs" class="doc__section" aria-labelledby="h-faqs">
						<h2 id="h-faqs"><?php esc_html_e( 'Frequently asked questions', 'alpha' ); ?></h2>
						<div class="faqs">
							<?php foreach ( $faqs as $f ) : ?>
								<details class="faq">
									<summary><?php echo esc_html( $f['title'] ); ?></summary>
									<p><?php alpha_text_with_note( $f['text'] ); ?></p>
								</details>
							<?php endforeach; ?>
						</div>
					</section>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<?php
	get_template_part( 'template-parts/home/visit' );

	// Other services.
	$others = new WP_Query( array( 'post_type' => 'alpha_service', 'post__not_in' => array( $id ), 'posts_per_page' => 6, 'orderby' => 'menu_order', 'order' => 'ASC', 'no_found_rows' => true ) );
	if ( $others->have_posts() ) :
		?>
		<section class="section" aria-labelledby="other-services">
			<div class="container">
				<?php alpha_section_head( array( 'kicker' => __( 'Services', 'alpha' ), 'title' => __( 'Other ways we can help', 'alpha' ), 'id' => 'other-services', 'link_url' => $services_archive, 'link_text' => __( 'All services', 'alpha' ) ) ); ?>
				<ul class="svc-rows">
					<?php foreach ( $others->posts as $p ) : ?>
						<li class="reveal"><a href="<?php echo esc_url( get_permalink( $p ) ); ?>"><span class="svc-rows__title"><?php echo esc_html( alpha_plain( get_the_title( $p ) ) ); ?></span><span class="svc-rows__text"><?php echo esc_html( alpha_plain( get_the_excerpt( $p ) ) ); ?></span><span class="svc-rows__arrow" aria-hidden="true">&rarr;</span></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
		<?php
	endif;
endwhile;

get_footer();
