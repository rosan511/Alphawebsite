<?php
/**
 * Inner page header: breadcrumb rule, title (left), intro (right), optional actions.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;

$a = wp_parse_args( $args, array( 'title' => '', 'intro' => '', 'crumbs' => array(), 'actions' => false, 'topic' => '' ) );
?>
<header class="page-header">
	<div class="container">
		<nav class="crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'alpha' ); ?>">
			<ol>
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'alpha' ); ?></a></li>
				<?php foreach ( $a['crumbs'] as $label => $url ) : ?>
					<li><?php if ( $url ) : ?><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a><?php else : ?><span aria-current="page"><?php echo esc_html( $label ); ?></span><?php endif; ?></li>
				<?php endforeach; ?>
			</ol>
		</nav>
		<div class="page-header__grid">
			<h1><?php echo esc_html( $a['title'] ); ?></h1>
			<?php if ( $a['intro'] || $a['actions'] ) : ?>
				<div class="page-header__side">
					<?php if ( $a['intro'] ) : ?><p class="page-header__intro"><?php echo esc_html( $a['intro'] ); ?></p><?php endif; ?>
					<?php if ( $a['actions'] ) : ?>
						<div class="page-header__actions">
							<a class="btn btn--navy" href="<?php echo esc_url( alpha_contact_url( $a['topic'] ) ); ?>"><?php esc_html_e( 'Request a consultation', 'alpha' ); ?></a>
							<a class="text-link" href="tel:<?php echo esc_attr( alpha_tel( alpha_mod( 'phone' ) ) ); ?>"><?php echo esc_html( alpha_mod( 'phone' ) ); ?></a>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</header>
