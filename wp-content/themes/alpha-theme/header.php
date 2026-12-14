<?php
/**
 * Site header.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
$alpha_phone = alpha_mod( 'phone' );
$alpha_email = alpha_mod( 'email' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#142B49">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'alpha' ); ?></a>

<div class="topbar">
	<div class="container">
		<ul class="topbar__list">
			<li><a href="tel:<?php echo esc_attr( alpha_tel( $alpha_phone ) ); ?>"><?php echo esc_html( $alpha_phone ); ?></a></li>
			<li><a href="mailto:<?php echo esc_attr( antispambot( $alpha_email ) ); ?>"><?php echo esc_html( antispambot( $alpha_email ) ); ?></a></li>
		</ul>
		<ul class="topbar__list">
			<li class="hide-sm"><?php echo esc_html( alpha_mod( 'address' ) ); ?></li>
			<li class="hide-sm"><?php echo esc_html( alpha_mod( 'hours' ) ); ?></li>
		</ul>
	</div>
</div>

<header class="site-header" id="site-header">
	<div class="container">
		<?php echo alpha_brand( 'header' ); // Escaped inside. ?>

		<nav class="primary-nav" id="primary-nav" aria-label="<?php esc_attr_e( 'Main', 'alpha' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'menu',
				'depth'          => 2,
				'fallback_cb'    => 'alpha_fallback_menu',
			) );
			?>
			<a class="btn btn--navy mobile-cta" href="<?php echo esc_url( alpha_link( alpha_mod( 'cta_btn_url' ) ) ); ?>"><?php echo esc_html( alpha_mod( 'cta_btn_text' ) ); ?></a>
		</nav>

		<a class="btn btn--navy btn--sm header-cta" href="<?php echo esc_url( alpha_link( alpha_mod( 'cta_btn_url' ) ) ); ?>"><?php esc_html_e( 'Book a meeting', 'alpha' ); ?></a>

		<button class="nav-toggle" type="button" aria-controls="primary-nav" aria-expanded="false">
			<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'alpha' ); ?></span>
			<?php echo alpha_icon( 'menu', 'icon-open' ); ?>
		</button>
	</div>
</header>

<main id="main" class="site-main">
