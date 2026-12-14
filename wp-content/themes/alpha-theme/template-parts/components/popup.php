<?php
/**
 * Popup notice shown when a visitor opens the site.
 * Managed in Appearance > Customize > Alpha website settings > Popup notice.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;

if ( '1' !== alpha_mod_raw( 'popup_show' ) ) {
	return;
}

$alpha_title = alpha_mod_raw( 'popup_title' );
$alpha_text  = alpha_mod_raw( 'popup_text' );
$alpha_img   = (int) alpha_mod_raw( 'popup_image' );
if ( '' === trim( $alpha_title ) && '' === trim( $alpha_text ) && ! $alpha_img ) {
	return;
}

// Dates are checked here and again in the browser (for cached or static copies).
$alpha_today = wp_date( 'Y-m-d' );
$alpha_start = alpha_mod_raw( 'popup_start' );
$alpha_end   = alpha_mod_raw( 'popup_end' );
if ( ( $alpha_start && $alpha_today < $alpha_start ) || ( $alpha_end && $alpha_today > $alpha_end ) ) {
	return;
}

$alpha_btn_text = alpha_mod_raw( 'popup_btn_text' );
$alpha_btn_url  = alpha_link( alpha_mod_raw( 'popup_btn_url' ) );
$alpha_label    = alpha_mod_raw( 'popup_label' );
// A new key whenever the content changes, so an edited notice shows again.
$alpha_key = 'alpha-popup-' . substr( md5( $alpha_title . $alpha_text . $alpha_img . $alpha_btn_url ), 0, 10 );
?>
<div class="popup" id="site-popup" hidden data-popup data-key="<?php echo esc_attr( $alpha_key ); ?>" data-every="<?php echo is_customize_preview() ? '1' : esc_attr( alpha_mod_raw( 'popup_every' ) ); ?>" data-start="<?php echo esc_attr( $alpha_start ); ?>" data-end="<?php echo esc_attr( $alpha_end ); ?>">
	<div class="popup__backdrop" data-popup-close></div>
	<div class="popup__panel<?php echo $alpha_img ? ' popup__panel--image' : ''; ?>" role="dialog" aria-modal="true" aria-labelledby="site-popup-title" tabindex="-1">
		<button class="popup__close" type="button" data-popup-close aria-label="<?php esc_attr_e( 'Close', 'alpha' ); ?>"><?php echo alpha_icon( 'close' ); // Static markup. ?></button>
		<?php if ( $alpha_img && wp_attachment_is_image( $alpha_img ) ) : ?>
			<div class="popup__media"><?php echo wp_get_attachment_image( $alpha_img, 'large', false, array( 'loading' => 'lazy', 'decoding' => 'async' ) ); ?></div>
		<?php endif; ?>
		<div class="popup__body">
			<?php if ( $alpha_label ) : ?>
				<p class="popup__label"><?php echo esc_html( $alpha_label ); ?></p>
			<?php endif; ?>
			<?php if ( $alpha_title ) : ?>
				<h2 class="popup__title" id="site-popup-title"><?php echo esc_html( $alpha_title ); ?></h2>
			<?php endif; ?>
			<?php if ( $alpha_text ) : ?>
				<div class="popup__text"><?php echo wp_kses_post( wpautop( esc_html( $alpha_text ) ) ); ?></div>
			<?php endif; ?>
			<div class="popup__actions">
				<?php if ( $alpha_btn_text && $alpha_btn_url ) : ?>
					<a class="btn btn--navy" href="<?php echo esc_url( $alpha_btn_url ); ?>" data-popup-go><?php echo esc_html( $alpha_btn_text ); ?></a>
				<?php endif; ?>
				<button class="popup__skip" type="button" data-popup-close><?php esc_html_e( 'Skip', 'alpha' ); ?></button>
			</div>
		</div>
	</div>
</div>
