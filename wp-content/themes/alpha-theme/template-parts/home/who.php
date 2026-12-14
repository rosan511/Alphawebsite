<?php
/**
 * Homepage: who we work with (the six client types, written as a list beside a photo).
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="block" id="clients" aria-labelledby="clients-title">
	<?php ob_start(); $has_photo = alpha_setting_photo( 'team_image', 'alpha-portrait', 'who__photo', __( 'Hands working on a calculator beside a laptop', 'alpha' ) ); $photo = ob_get_clean(); ?>
	<div class="container who<?php echo $has_photo ? '' : ' who--solo'; ?>">
		<?php echo $photo; // Built and escaped by alpha_setting_photo(). ?>
		<div class="who__text">
			<h2 id="clients-title"><?php echo esc_html( alpha_mod( 'industries_title' ) ); ?></h2>
			<p class="who__intro"><?php echo esc_html( alpha_mod( 'industries_text' ) ); ?></p>
			<dl class="who__list">
				<?php foreach ( alpha_default_industries() as $item ) : ?>
					<div><dt><?php echo esc_html( $item['title'] ); ?></dt><dd><?php echo esc_html( $item['text'] ); ?></dd></div>
				<?php endforeach; ?>
			</dl>
		</div>
	</div>
</section>
