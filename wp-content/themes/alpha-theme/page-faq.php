<?php
/**
 * FAQ page (slug: faq). Questions come from Admin > FAQs, grouped by FAQ topic.
 * The page's own text (if any) is shown above the questions.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
get_header();

/**
 * Questions grouped by topic, in the order staff set.
 *
 * @return array[] Each: term (WP_Term|null), items (WP_Post[]).
 */
function alpha_faq_groups() {
	if ( ! post_type_exists( 'alpha_faq' ) ) {
		return array();
	}
	$groups = array();
	$terms  = get_terms( array( 'taxonomy' => 'alpha_faq_group', 'hide_empty' => true, 'orderby' => 'term_id', 'order' => 'ASC' ) );
	foreach ( is_wp_error( $terms ) ? array() : $terms as $t ) {
		$items = get_posts( array( 'post_type' => 'alpha_faq', 'numberposts' => 100, 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'ASC' ), 'tax_query' => array( array( 'taxonomy' => 'alpha_faq_group', 'terms' => $t->term_id ) ) ) );
		if ( $items ) {
			$groups[] = array( 'term' => $t, 'items' => $items );
		}
	}
	$loose = get_posts( array( 'post_type' => 'alpha_faq', 'numberposts' => 100, 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'ASC' ), 'tax_query' => array( array( 'taxonomy' => 'alpha_faq_group', 'operator' => 'NOT EXISTS' ) ) ) );
	if ( $loose ) {
		$groups[] = array( 'term' => null, 'items' => $loose );
	}
	return $groups;
}

while ( have_posts() ) :
	the_post();
	$groups = alpha_faq_groups();
	alpha_page_header( array(
		'title'   => alpha_plain( get_the_title() ),
		'intro'   => has_excerpt() ? alpha_plain( get_the_excerpt() ) : __( 'Straight answers to the questions clients ask us most about tax, VAT, company registration and working with us.', 'alpha' ),
		'crumbs'  => array( alpha_plain( get_the_title() ) => '' ),
		'actions' => true,
		'topic'   => 'tax',
	) );
	?>
	<div class="section doc">
		<div class="container doc__grid">
			<nav class="doc__toc" aria-label="<?php esc_attr_e( 'Topics', 'alpha' ); ?>">
				<p><?php esc_html_e( 'Topics', 'alpha' ); ?></p>
				<ol>
					<?php foreach ( $groups as $g ) : ?>
						<?php $anchor = $g['term'] ? 'faq-' . $g['term']->slug : 'faq-other'; ?>
						<li><a href="#<?php echo esc_attr( $anchor ); ?>"><?php echo esc_html( $g['term'] ? $g['term']->name : __( 'Other questions', 'alpha' ) ); ?></a></li>
					<?php endforeach; ?>
				</ol>
				<a class="text-link" href="<?php echo esc_url( home_url( '/downloads/' ) ); ?>"><?php esc_html_e( 'Checklists and charts to download', 'alpha' ); ?> <span aria-hidden="true">&rarr;</span></a>
			</nav>

			<div class="doc__body">
				<?php if ( '' !== trim( get_the_content() ) ) : ?><div class="prose"><?php the_content(); ?></div><?php endif; ?>

				<?php foreach ( $groups as $g ) : ?>
					<?php $anchor = $g['term'] ? 'faq-' . $g['term']->slug : 'faq-other'; ?>
					<section id="<?php echo esc_attr( $anchor ); ?>" class="doc__section" aria-labelledby="<?php echo esc_attr( $anchor ); ?>-h">
						<h2 id="<?php echo esc_attr( $anchor ); ?>-h"><?php echo esc_html( $g['term'] ? $g['term']->name : __( 'Other questions', 'alpha' ) ); ?></h2>
						<div class="faqs">
							<?php foreach ( $g['items'] as $f ) : ?>
								<details class="faq">
									<summary><?php echo esc_html( alpha_plain( get_the_title( $f ) ) ); ?></summary>
									<div class="faq__answer"><?php echo wp_kses_post( wpautop( $f->post_content ) ); ?></div>
								</details>
							<?php endforeach; ?>
						</div>
					</section>
				<?php endforeach; ?>

				<?php if ( ! $groups ) : ?>
					<p class="empty"><?php esc_html_e( 'Questions will appear here once they are added under FAQs in the admin.', 'alpha' ); ?></p>
				<?php endif; ?>

				<?php alpha_price_note( 'price-note--doc' ); ?>
			</div>
		</div>
	</div>
	<?php
	// FAQPage structured data.
	$entities = array();
	foreach ( $groups as $g ) {
		foreach ( $g['items'] as $f ) {
			$entities[] = array(
				'@type'          => 'Question',
				'name'           => alpha_plain( get_the_title( $f ) ),
				'acceptedAnswer' => array( '@type' => 'Answer', 'text' => alpha_plain( $f->post_content ) ),
			);
		}
	}
	if ( $entities ) {
		echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $entities ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
	}
	get_template_part( 'template-parts/home/visit' );
endwhile;
get_footer();
