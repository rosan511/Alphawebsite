<?php
/**
 * Homepage: about the firm, in a few plain paragraphs with vision and mission.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="block" id="about" aria-labelledby="about-title">
	<div class="container firm">
		<div class="firm__text">
			<h2 id="about-title"><?php echo esc_html( alpha_mod( 'about_title' ) ); ?></h2>
			<?php echo alpha_paragraphs( alpha_mod( 'about_text' ) ); // Escaped inside. ?>
			<p><a class="more" href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>"><?php esc_html_e( 'More about the firm', 'alpha' ); ?></a></p>
		</div>
		<div class="firm__side">
			<div class="firm__statement">
				<h3><?php esc_html_e( 'Our vision', 'alpha' ); ?></h3>
				<p><?php echo esc_html( alpha_mod( 'about_vision' ) ); ?></p>
			</div>
			<div class="firm__statement">
				<h3><?php esc_html_e( 'Our mission', 'alpha' ); ?></h3>
				<p><?php echo esc_html( alpha_mod( 'about_mission' ) ); ?></p>
			</div>
		</div>
	</div>
</section>
