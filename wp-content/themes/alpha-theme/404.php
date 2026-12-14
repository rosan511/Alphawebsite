<?php
/**
 * Not found.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="section">
	<div class="container section-head section-head--center">
		<span class="label"><?php esc_html_e( 'Page not found', 'alpha' ); ?></span>
		<h1><?php esc_html_e( 'We could not find that page.', 'alpha' ); ?></h1>
		<p class="lead"><?php esc_html_e( 'It may have moved when we updated our website.', 'alpha' ); ?></p>
		<a class="btn btn--navy" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to homepage', 'alpha' ); ?></a>
	</div>
</section>
<?php
get_footer();
