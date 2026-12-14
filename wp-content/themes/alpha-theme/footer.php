<?php
/**
 * Site footer.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
$alpha_phone = alpha_mod( 'phone' );
$alpha_email = alpha_mod( 'email' );
$alpha_social = array_filter( array(
	'facebook' => alpha_mod( 'facebook' ),
	'linkedin' => alpha_mod( 'linkedin' ),
) );
?>
</main>

<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<div>
				<?php echo alpha_brand( 'footer' ); // Escaped inside. ?>
				<p><?php esc_html_e( 'Accounting, tax, internal audit, company services and business software, from our office in Anamnagar, Kathmandu.', 'alpha' ); ?></p>
				<?php if ( $alpha_social ) : ?>
					<ul class="social">
						<?php foreach ( $alpha_social as $network => $url ) : ?>
							<li><a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><span class="screen-reader-text"><?php echo esc_html( ucfirst( $network ) ); ?></span><?php echo alpha_icon( $network ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>

			<div>
				<h2><?php esc_html_e( 'Quick links', 'alpha' ); ?></h2>
				<?php
				wp_nav_menu( array(
					'theme_location' => 'footer',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => function () {
						$links = array(
							__( 'About Us', 'alpha' )            => '/about-us/',
							__( 'Our Projects', 'alpha' )        => '/projects/',
							__( 'Insights and articles', 'alpha' ) => '/insights/',
							__( 'FAQs', 'alpha' )                => '/faq/',
							__( 'Downloads', 'alpha' )           => '/downloads/',
							__( 'Salary tax calculator', 'alpha' ) => '/salary-tax-calculator/',
							__( 'Payroll tax calculator', 'alpha' ) => '/payroll-tax-calculator/',
							__( 'Notices', 'alpha' )             => '/notices/',
							__( 'Contact Us', 'alpha' )          => '/contact/',
						);
						echo '<ul>';
						foreach ( $links as $label => $path ) {
							printf( '<li><a href="%s">%s</a></li>', esc_url( home_url( $path ) ), esc_html( $label ) );
						}
						echo '</ul>';
					},
				) );
				?>
			</div>

			<div>
				<h2><?php esc_html_e( 'Services', 'alpha' ); ?></h2>
				<ul>
					<li><a href="<?php echo esc_url( home_url( '/services/internal-audit/' ) ); ?>"><?php esc_html_e( 'Internal Audit & Audit Support', 'alpha' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/services/business-consultancy/' ) ); ?>"><?php esc_html_e( 'Business Consultancy', 'alpha' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/services/accounting-bookkeeping/' ) ); ?>"><?php esc_html_e( 'Accounting & Bookkeeping', 'alpha' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/services/taxation-compliance/' ) ); ?>"><?php esc_html_e( 'Taxation & Compliance', 'alpha' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/services/corporate-regulatory-services/' ) ); ?>"><?php esc_html_e( 'Corporate Services', 'alpha' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/services/it-software-development/' ) ); ?>"><?php esc_html_e( 'IT & Software Solutions', 'alpha' ); ?></a></li>
				</ul>
			</div>

			<div>
				<h2><?php esc_html_e( 'Contact', 'alpha' ); ?></h2>
				<ul class="footer-contact">
					<li><span><?php echo esc_html( alpha_mod( 'address' ) ); ?></span><?php if ( alpha_mod( 'map_url' ) ) : ?> <a href="<?php echo esc_url( alpha_mod( 'map_url' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Map', 'alpha' ); ?></a><?php endif; ?></li>
					<li><a href="tel:<?php echo esc_attr( alpha_tel( $alpha_phone ) ); ?>"><?php echo esc_html( $alpha_phone ); ?></a></li>
					<?php foreach ( alpha_chat_links() as $alpha_chat ) : ?>
						<li><a class="footer-chat" href="<?php echo esc_url( $alpha_chat['url'], array( 'https', 'viber' ) ); ?>"<?php echo 'whatsapp' === $alpha_chat['key'] ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo alpha_brand_icon( $alpha_chat['key'] ); // Static markup. ?> <?php echo esc_html( $alpha_chat['label'] ); ?></a></li>
					<?php endforeach; ?>
					<li><a href="mailto:<?php echo esc_attr( antispambot( $alpha_email ) ); ?>"><?php echo esc_html( antispambot( $alpha_email ) ); ?></a></li>
					<li><span><?php echo esc_html( alpha_mod( 'hours' ) ); ?></span></li>
				</ul>
			</div>
		</div>

		<div class="footer-bottom">
			<span>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( alpha_mod( 'company_name' ) ); ?>. <?php esc_html_e( 'All rights reserved.', 'alpha' ); ?> <a href="<?php echo esc_url( get_privacy_policy_url() ?: home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy policy', 'alpha' ); ?></a></span>
			<span>
				<?php echo esc_html( sprintf( /* translators: %s: year established */ __( 'Established %s', 'alpha' ), alpha_mod( 'established' ) ) ); ?>
				<?php if ( alpha_mod( 'pan' ) ) : ?> &middot; <?php echo esc_html( sprintf( /* translators: %s: PAN */ __( 'PAN %s', 'alpha' ), alpha_mod( 'pan' ) ) ); ?><?php endif; ?>
			</span>
		</div>
	</div>
</footer>

<?php
$alpha_chats = alpha_chat_links();
if ( $alpha_chats && '1' === (string) alpha_mod( 'chat_float' ) ) :
	?>
	<div class="chat-float" data-chat-float>
		<div class="chat-float__menu" id="chat-float-menu" hidden>
			<p><?php esc_html_e( 'Message us', 'alpha' ); ?></p>
			<?php foreach ( $alpha_chats as $alpha_chat ) : ?>
				<a class="chat-float__link chat-float__link--<?php echo esc_attr( $alpha_chat['key'] ); ?>" href="<?php echo esc_url( $alpha_chat['url'], array( 'https', 'viber' ) ); ?>"<?php echo 'whatsapp' === $alpha_chat['key'] ? ' target="_blank" rel="noopener"' : ''; ?>><?php echo alpha_brand_icon( $alpha_chat['key'] ); // Static markup. ?><span><?php echo esc_html( $alpha_chat['label'] ); ?></span></a>
			<?php endforeach; ?>
		</div>
		<button class="chat-float__toggle" type="button" aria-expanded="false" aria-controls="chat-float-menu">
			<?php echo alpha_brand_icon( 'whatsapp' ); // Static markup. ?>
			<span><?php esc_html_e( 'Chat with us', 'alpha' ); ?></span>
		</button>
	</div>
<?php endif; ?>

<?php get_template_part( 'template-parts/components/popup' ); ?>

<?php wp_footer(); ?>
</body>
</html>
