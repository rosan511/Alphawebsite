<?php
/**
 * Team member card.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
$m = $args['post'];
$q   = get_post_meta( $m->ID, '_alpha_qualification', true );
$img = alpha_post_image( $m, 'alpha-portrait' );
?>
<article class="person">
	<div class="person__photo<?php echo $img ? '' : ' person__photo--empty'; ?>">
		<?php if ( $img ) : ?>
			<?php echo $img; // Escaped in alpha_post_image(). ?>
		<?php else : ?>
			<span class="person__initials" aria-hidden="true"><?php echo esc_html( alpha_initials( get_the_title( $m ) ) ); ?></span>
			<?php echo alpha_placeholder_note( __( 'Portrait photo', 'alpha' ) ); ?>
		<?php endif; ?>
	</div>
	<h3><?php echo esc_html( alpha_plain( get_the_title( $m ) ) ); ?></h3>
	<p class="person__role"><?php echo esc_html( get_post_meta( $m->ID, '_alpha_role', true ) ); ?></p>
	<?php if ( $q ) : ?><p class="person__qual"><?php echo esc_html( $q ); ?></p><?php endif; ?>
</article>
