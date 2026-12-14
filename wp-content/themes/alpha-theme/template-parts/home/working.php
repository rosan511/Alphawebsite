<?php
/**
 * Homepage (also About and Services): why clients work with us + how an engagement runs.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="block block--grey" id="working" aria-labelledby="working-title">
	<div class="container working">
		<div class="working__why">
			<h2 id="working-title"><?php echo esc_html( alpha_mod( 'why_title' ) ); ?></h2>
			<p class="working__intro"><?php echo esc_html( alpha_mod( 'why_text' ) ); ?></p>
			<?php foreach ( alpha_default_why() as $item ) : ?>
				<p class="reason"><strong><?php echo esc_html( $item['title'] ); ?>.</strong> <?php echo esc_html( $item['text'] ); ?></p>
			<?php endforeach; ?>
		</div>
		<div class="working__steps">
			<h3><?php echo esc_html( alpha_mod( 'approach_title' ) ); ?></h3>
			<ol class="steps">
				<?php foreach ( alpha_default_approach() as $step ) : ?>
					<li><strong><?php echo esc_html( $step['title'] ); ?></strong><span><?php echo esc_html( $step['text'] ); ?></span></li>
				<?php endforeach; ?>
			</ol>
		</div>
	</div>
</section>
