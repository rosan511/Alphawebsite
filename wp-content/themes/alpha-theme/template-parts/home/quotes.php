<?php
/**
 * Homepage: what clients say (Admin > Client quotes).
 * Hidden from visitors until at least one quote is published.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
$quotes = alpha_get_quotes( true, 3 );
if ( ! $quotes && ! alpha_show_placeholders() ) {
	return;
}
?>
<section class="block" id="clients-say" aria-labelledby="quotes-title">
	<div class="container saying">
		<div class="saying__head">
			<h2 id="quotes-title"><?php echo esc_html( alpha_mod( 'quotes_title' ) ); ?></h2>
			<?php if ( alpha_mod( 'quotes_text' ) ) : ?><p><?php echo esc_html( alpha_mod( 'quotes_text' ) ); ?></p><?php endif; ?>
		</div>
		<?php if ( $quotes ) : ?>
			<div class="saying__list">
				<?php foreach ( $quotes as $i => $q ) : ?>
					<figure class="saying__item<?php echo 0 === $i ? ' saying__item--lead' : ''; ?>">
						<blockquote><?php echo wp_kses_post( wpautop( $q->post_content ) ); ?></blockquote>
						<figcaption>
							<strong><?php echo esc_html( alpha_plain( get_the_title( $q ) ) ); ?></strong>
							<?php $role = get_post_meta( $q->ID, '_alpha_author_role', true ); ?>
							<?php if ( $role ) : ?><span><?php echo esc_html( $role ); ?></span><?php endif; ?>
						</figcaption>
					</figure>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<div class="saying__empty photo--empty">
				<?php echo alpha_placeholder_note( __( 'Add client names and quotes in the admin: Client quotes > Add new. This section stays hidden from visitors until the first quote is published.', 'alpha' ) ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
