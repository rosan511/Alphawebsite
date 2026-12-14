<?php
/**
 * Homepage: opening. Headline on the left, office photo on the right,
 * and a notice line underneath.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
$notice     = alpha_latest_notice();
?>
<section class="opening" aria-labelledby="hero-title">
	<div class="opening__text">
		<p class="opening__place"><?php echo esc_html( alpha_mod( 'hero_label' ) ); ?></p>
		<h1 id="hero-title"><?php echo esc_html( alpha_mod( 'hero_title' ) ); ?></h1>
		<p class="opening__lede"><?php echo esc_html( alpha_mod( 'hero_text' ) ); ?></p>
		<p class="opening__actions">
			<a class="btn btn--navy" href="<?php echo esc_url( alpha_link( alpha_mod( 'hero_btn1_url' ) ) ); ?>"><?php echo esc_html( alpha_mod( 'hero_btn1_text' ) ); ?></a>
			<a class="btn btn--line" href="<?php echo esc_url( alpha_link( alpha_mod( 'hero_btn2_url' ) ) ); ?>"><?php echo esc_html( alpha_mod( 'hero_btn2_text' ) ); ?></a>
		</p>
		<p class="opening__call"><?php esc_html_e( 'Or call', 'alpha' ); ?> <a href="tel:<?php echo esc_attr( alpha_tel( alpha_mod( 'phone' ) ) ); ?>"><?php echo esc_html( alpha_mod( 'phone' ) ); ?></a></p>
	</div>

	<div class="opening__media">
		<?php if ( alpha_setting_photo( 'hero_image', 'alpha-hero', 'opening__photo', __( 'Two people going through financial documents at a desk', 'alpha' ) ) ) : ?>
			<?php if ( alpha_has_own_photo( 'hero_image' ) && alpha_mod( 'hero_caption' ) ) : ?><p class="opening__caption"><?php echo esc_html( alpha_mod( 'hero_caption' ) ); ?></p><?php endif; ?>
		<?php else : ?>
			<div class="opening__plate">
				<span class="opening__plate-np" lang="ne" aria-hidden="true">अल्फा</span>
				<span class="opening__plate-line"><?php echo esc_html( alpha_mod( 'company_name' ) ); ?></span>
				<span class="opening__plate-line"><?php echo esc_html( alpha_mod( 'address' ) ); ?></span>
				<?php echo alpha_placeholder_note( __( 'Add an office or team photo in Customizer > Homepage: Hero', 'alpha' ) ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<div class="noticebar">
	<div class="container noticebar__inner">
		<?php if ( $notice ) : ?>
			<strong><?php esc_html_e( 'Notice', 'alpha' ); ?></strong>
			<a href="<?php echo esc_url( get_permalink( $notice ) ); ?>"><?php echo esc_html( alpha_plain( get_the_title( $notice ) ) ); ?></a>
			<time datetime="<?php echo esc_attr( get_the_date( 'c', $notice ) ); ?>"><?php echo esc_html( get_the_date( '', $notice ) ); ?></time>
		<?php else : ?>
			<strong><?php esc_html_e( 'Office hours', 'alpha' ); ?></strong>
			<span><?php echo esc_html( alpha_mod( 'hours' ) ); ?><?php if ( alpha_mod( 'onsite' ) ) : ?>. <?php echo esc_html( alpha_mod( 'onsite' ) ); ?><?php endif; ?></span>
			<a href="<?php echo esc_url( get_post_type_archive_link( 'alpha_notice' ) ?: home_url( '/notices/' ) ); ?>"><?php esc_html_e( 'Notices', 'alpha' ); ?></a>
		<?php endif; ?>
	</div>
</div>
