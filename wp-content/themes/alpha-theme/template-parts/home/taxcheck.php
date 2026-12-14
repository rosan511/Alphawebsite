<?php
/**
 * Homepage: quick salary tax check, linking to the full calculator.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
if ( ! function_exists( 'alpha_tax_rules' ) ) {
	return;
}
$rules = alpha_tax_rules();
$full  = home_url( '/salary-tax-calculator/' );
?>
<section class="block block--grey taxcheck" id="tax-check" aria-labelledby="taxcheck-title">
	<div class="container taxcheck__grid">
		<div class="taxcheck__text">
			<h2 id="taxcheck-title"><?php esc_html_e( 'How much of your salary do you keep?', 'alpha' ); ?></h2>
			<?php /* translators: %s: fiscal year */ ?>
			<p><?php printf( esc_html__( 'Type a monthly salary to see the tax and take-home pay under the %s rates. The first Rs 10 lakh a year is now taxed at 1%%, or nothing if you are in SSF.', 'alpha' ), esc_html( $rules['fy'] ) ); ?></p>
			<p><a class="more" href="<?php echo esc_url( $full ); ?>"><?php esc_html_e( 'Full calculator with bonus, insurance and PF/CIT', 'alpha' ); ?></a></p>
		</div>
		<div class="taxcheck__card" data-taxcalc>
			<form novalidate>
				<label class="taxcheck__label" for="qc-salary"><?php esc_html_e( 'Monthly salary', 'alpha' ); ?></label>
				<div class="money money--lg"><span>Rs</span><input id="qc-salary" name="salary" inputmode="numeric" autocomplete="off" placeholder="80,000"></div>
				<div class="seg seg--sm" role="radiogroup" aria-label="<?php esc_attr_e( 'Social Security Fund', 'alpha' ); ?>">
					<label><input type="radio" name="fund" value="ssf"> <?php esc_html_e( 'I am in SSF', 'alpha' ); ?></label>
					<label><input type="radio" name="fund" value="none"> <?php esc_html_e( 'Not in SSF', 'alpha' ); ?></label>
				</div>
			</form>
			<div class="taxcheck__out" aria-live="polite">
				<div class="taxcheck__nums">
					<div><span><?php esc_html_e( 'Take-home a month', 'alpha' ); ?></span><strong data-out="takehome">Rs 0</strong></div>
					<div><span><?php esc_html_e( 'Tax a month', 'alpha' ); ?></span><strong data-out="tds">Rs 0</strong></div>
					<div><span><?php esc_html_e( 'Tax a year', 'alpha' ); ?></span><strong data-out="tax">Rs 0</strong></div>
				</div>
				<?php get_template_part( 'template-parts/components/pay-bar' ); ?>
				<p class="taxcheck__fine"><?php esc_html_e( 'SSF assumed on 60% of salary as basic. Estimate only.', 'alpha' ); ?> <a href="<?php echo esc_url( $full ); ?>" data-link="<?php echo esc_url( $full ); ?>"><?php esc_html_e( 'Adjust the details', 'alpha' ); ?></a></p>
			</div>
		</div>
	</div>
</section>
