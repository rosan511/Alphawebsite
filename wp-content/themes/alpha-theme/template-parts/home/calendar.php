<?php
/**
 * Homepage: recurring tax and compliance dates (edited in Customizer).
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
$rows = array();
foreach ( alpha_lines( alpha_mod( 'calendar' ) ) as $line ) {
	$p = array_map( 'trim', explode( '|', $line ) );
	$rows[] = array( $p[0], isset( $p[1] ) ? $p[1] : '', isset( $p[2] ) ? $p[2] : '' );
}
if ( ! $rows ) {
	return;
}
?>
<section class="block block--navy" id="dates" aria-labelledby="dates-title">
	<div class="container calendar">
		<div class="calendar__head">
			<h2 id="dates-title"><?php echo esc_html( alpha_mod( 'calendar_title' ) ); ?></h2>
			<p><?php echo esc_html( alpha_mod( 'calendar_text' ) ); ?></p>
			<a class="btn btn--gold" href="<?php echo esc_url( alpha_contact_url( 'tax' ) ); ?>"><?php esc_html_e( 'Ask about your deadlines', 'alpha' ); ?></a>
			<p class="calendar__calc"><a href="<?php echo esc_url( home_url( '/salary-tax-calculator/' ) ); ?>"><?php esc_html_e( 'Work out the tax on a salary', 'alpha' ); ?> <span aria-hidden="true">&rarr;</span></a></p>
		</div>
		<table class="calendar__table">
			<thead><tr><th scope="col"><?php esc_html_e( 'When', 'alpha' ); ?></th><th scope="col"><?php esc_html_e( 'What is due', 'alpha' ); ?></th><th scope="col"><?php esc_html_e( 'Applies to', 'alpha' ); ?></th></tr></thead>
			<tbody>
				<?php foreach ( $rows as $r ) : ?>
					<tr><th scope="row"><?php echo esc_html( $r[0] ); ?></th><td><?php echo esc_html( $r[1] ); ?></td><td><?php echo esc_html( $r[2] ); ?></td></tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</section>
