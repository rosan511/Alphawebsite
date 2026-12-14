<?php
/**
 * Homepage: the people clients deal with (from Team in the admin).
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
if ( ! post_type_exists( 'alpha_team' ) ) {
	return;
}
$team = get_posts( array( 'post_type' => 'alpha_team', 'numberposts' => 4, 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ) ) );
if ( ! $team ) {
	return;
}
?>
<section class="block" id="people" aria-labelledby="people-title">
	<div class="container">
		<?php alpha_section_head( array( 'title' => __( 'People you will work with', 'alpha' ), 'id' => 'people-title', 'link_url' => '/about-us/#team', 'link_text' => __( 'About the firm', 'alpha' ) ) ); ?>
		<div class="people">
			<?php foreach ( $team as $m ) : ?>
				<?php get_template_part( 'template-parts/components/person', null, array( 'post' => $m ) ); ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>
