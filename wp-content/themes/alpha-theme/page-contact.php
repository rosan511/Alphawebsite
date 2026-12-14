<?php
/**
 * Contact page (slug: contact). Prints the consultation form from Alpha Core.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	alpha_page_header( array(
		'title'  => alpha_plain( get_the_title() ),
		'intro'  => __( 'Tell us a little about your organization and what you need. We usually reply within one working day.', 'alpha' ),
		'crumbs' => array( alpha_plain( get_the_title() ) => '' ),
	) );
	$phone = alpha_mod( 'phone' );
	$email = alpha_mod( 'email' );
	$map   = alpha_mod( 'map_url' );
	?>
	<section class="section">
		<div class="container contact">
			<div class="contact__form" id="inquiry">
				<h2><?php esc_html_e( 'Request a consultation', 'alpha' ); ?></h2>
				<?php if ( '' !== trim( get_the_content() ) ) : ?><div class="prose"><?php the_content(); ?></div><?php endif; ?>
				<?php
				if ( shortcode_exists( 'alpha_contact_form' ) ) {
					echo do_shortcode( '[alpha_contact_form]' );
				} else {
					echo '<p>' . esc_html__( 'Please activate the Alpha Core plugin to show the inquiry form.', 'alpha' ) . '</p>';
				}
				?>
			</div>
			<aside class="contact__details">
				<dl class="facts-list">
					<div><dt><?php esc_html_e( 'Telephone', 'alpha' ); ?></dt><dd><a href="tel:<?php echo esc_attr( alpha_tel( $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></dd></div>
					<?php if ( alpha_chat_links() ) : ?><div><dt><?php esc_html_e( 'WhatsApp and Viber', 'alpha' ); ?></dt><dd><?php alpha_chat_buttons( 'chat-links--contact' ); ?></dd></div><?php endif; ?>
					<div><dt><?php esc_html_e( 'Email', 'alpha' ); ?></dt><dd><a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a></dd></div>
					<div><dt><?php esc_html_e( 'Office', 'alpha' ); ?></dt><dd><?php echo esc_html( alpha_mod( 'address' ) ); ?></dd></div>
					<div><dt><?php esc_html_e( 'Office hours', 'alpha' ); ?></dt><dd><?php echo esc_html( alpha_mod( 'hours' ) ); ?><?php if ( alpha_mod( 'onsite' ) ) : ?><br><span class="muted"><?php echo esc_html( alpha_mod( 'onsite' ) ); ?></span><?php endif; ?></dd></div>
				</dl>
				<?php if ( $map ) : ?>
					<a class="text-link" href="<?php echo esc_url( $map ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Open in Google Maps', 'alpha' ); ?> <span aria-hidden="true">&rarr;</span></a>
				<?php else : ?>
					<?php echo alpha_placeholder_note( __( 'Add the Google Maps link in Customizer > Company details', 'alpha' ) ); ?>
				<?php endif; ?>
			</aside>
		</div>
	</section>
	<?php $embed = alpha_mod( 'map_embed' ); ?>
	<?php if ( $embed ) : ?>
		<section class="contact-map" aria-label="<?php esc_attr_e( 'Map to our office', 'alpha' ); ?>">
			<iframe src="<?php echo esc_url( $embed ); ?>" title="<?php esc_attr_e( 'Map to our office', 'alpha' ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
		</section>
	<?php endif; ?>
	<?php
endwhile;
get_footer();
