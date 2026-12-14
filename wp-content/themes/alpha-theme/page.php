<?php
/**
 * Default page template.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	alpha_page_header( array(
		'title'  => alpha_plain( get_the_title() ),
		'intro'  => has_excerpt() ? alpha_plain( get_the_excerpt() ) : '',
		'crumbs' => array( alpha_plain( get_the_title() ) => '' ),
	) );
	?>
	<section class="section">
		<div class="container"><div class="prose prose--page"><?php the_content(); ?></div></div>
	</section>
	<?php
endwhile;
get_footer();
