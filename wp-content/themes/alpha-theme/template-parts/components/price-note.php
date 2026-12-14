<?php
/**
 * Price note: "VAT filing from just Rs 1,000*" with its footnote.
 * Text is edited in Appearance > Customize > Alpha website settings > Prices.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
$a = wp_parse_args( $args, array( 'class' => '' ) );
?>
<aside class="price-note <?php echo esc_attr( $a['class'] ); ?>" aria-label="<?php esc_attr_e( 'Price', 'alpha' ); ?>">
	<div class="price-note__main">
		<p class="price-note__title"><?php echo esc_html( alpha_mod( 'price_title' ) ); ?></p>
		<?php if ( alpha_mod( 'price_text' ) ) : ?><p class="price-note__text"><?php echo esc_html( alpha_mod( 'price_text' ) ); ?></p><?php endif; ?>
	</div>
	<a class="btn btn--navy btn--sm" href="<?php echo esc_url( alpha_contact_url( 'tax' ) ); ?>"><?php esc_html_e( 'Ask for a quote', 'alpha' ); ?></a>
	<?php if ( alpha_mod( 'price_note' ) ) : ?><p class="price-note__fine"><?php echo esc_html( alpha_mod( 'price_note' ) ); ?></p><?php endif; ?>
</aside>
