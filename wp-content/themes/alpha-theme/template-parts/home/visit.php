<?php
/**
 * Closing block on most pages: visit or call us, with a map when one is set.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
$phone = alpha_mod( 'phone' );
$email = alpha_mod( 'email' );
$embed = alpha_mod( 'map_embed' );
$map   = alpha_mod( 'map_url' );
?>
<section class="block visit" id="consultation" aria-labelledby="visit-title">
	<div class="container visit__grid">
		<div class="visit__text">
			<h2 id="visit-title"><?php echo esc_html( alpha_mod( 'cta_title' ) ); ?></h2>
			<p><?php echo esc_html( alpha_mod( 'cta_text' ) ); ?></p>
			<p class="visit__phone"><a href="tel:<?php echo esc_attr( alpha_tel( $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></p>
			<?php alpha_chat_buttons( 'chat-links--visit' ); ?>
			<dl class="visit__facts">
				<div><dt><?php esc_html_e( 'Email', 'alpha' ); ?></dt><dd><a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a></dd></div>
				<div><dt><?php esc_html_e( 'Address', 'alpha' ); ?></dt><dd><?php echo esc_html( alpha_mod( 'address' ) ); ?></dd></div>
				<div><dt><?php esc_html_e( 'Hours', 'alpha' ); ?></dt><dd><?php echo esc_html( alpha_mod( 'hours' ) ); ?><?php if ( alpha_mod( 'onsite' ) ) : ?><br><span class="muted"><?php echo esc_html( alpha_mod( 'onsite' ) ); ?></span><?php endif; ?></dd></div>
			</dl>
			<p><a class="btn btn--navy" href="<?php echo esc_url( alpha_contact_url() ); ?>"><?php echo esc_html( alpha_mod( 'cta_btn_text' ) ); ?></a></p>
		</div>
		<div class="visit__map">
			<?php if ( $embed ) : ?>
				<iframe src="<?php echo esc_url( $embed ); ?>" title="<?php esc_attr_e( 'Map to our office', 'alpha' ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
				<?php if ( $map ) : ?><a class="visit__maplink" href="<?php echo esc_url( $map ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Get directions', 'alpha' ); ?> <span aria-hidden="true">&rarr;</span></a><?php endif; ?>
			<?php else : ?>
				<div class="visit__mapcard">
					<p class="visit__np" lang="ne"><?php echo esc_html( alpha_mod( 'company_name_np' ) ); ?></p>
					<p><?php echo esc_html( alpha_mod( 'address' ) ); ?></p>
					<?php if ( $map ) : ?><p><a class="btn btn--gold" href="<?php echo esc_url( $map ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Get directions on Google Maps', 'alpha' ); ?></a></p><?php endif; ?>
					<?php echo alpha_placeholder_note( __( 'Optional: paste a Google Maps embed link in Customizer > Company details to show a live map here', 'alpha' ) ); ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
