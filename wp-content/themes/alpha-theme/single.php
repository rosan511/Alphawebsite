<?php
/**
 * Single article (Insights).
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	$cats = get_the_category();
	?>
	<article <?php post_class(); ?>>
		<header class="page-header page-header--article">
			<div class="container">
				<nav class="crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'alpha' ); ?>">
					<ol>
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'alpha' ); ?></a></li>
						<li><a href="<?php echo esc_url( alpha_insights_url() ); ?>"><?php esc_html_e( 'Insights', 'alpha' ); ?></a></li>
						<?php if ( $cats ) : ?><li><a href="<?php echo esc_url( get_category_link( $cats[0] ) ); ?>"><?php echo esc_html( $cats[0]->name ); ?></a></li><?php endif; ?>
					</ol>
				</nav>
				<h1><?php echo esc_html( alpha_plain( get_the_title() ) ); ?></h1>
				<p class="article-meta"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time> &middot; <?php the_author(); ?></p>
			</div>
		</header>
		<div class="section">
			<div class="container article">
				<div class="article__body">
					<?php if ( has_post_thumbnail() ) : ?><figure class="article__media"><?php the_post_thumbnail( 'alpha-hero' ); ?></figure><?php endif; ?>
					<div class="prose"><?php the_content(); ?></div>
					<p class="article__disclaimer"><?php esc_html_e( 'This article is general information, not professional advice for your specific situation. Please contact us before acting on it.', 'alpha' ); ?></p>
				</div>
				<aside class="article__aside">
					<p class="aside-title"><?php esc_html_e( 'Need help with this?', 'alpha' ); ?></p>
					<p><?php esc_html_e( 'Speak to our team about how it applies to your organization.', 'alpha' ); ?></p>
					<a class="btn btn--navy btn--sm" href="<?php echo esc_url( alpha_contact_url() ); ?>"><?php esc_html_e( 'Request a consultation', 'alpha' ); ?></a>
				</aside>
			</div>
		</div>
	</article>
	<?php
endwhile;
get_footer();
