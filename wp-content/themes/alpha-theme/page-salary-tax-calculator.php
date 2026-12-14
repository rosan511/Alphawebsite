<?php
/**
 * Salary tax calculator (page slug: salary-tax-calculator).
 * Rates live in inc/tax-rates.php; the sums run in assets/js/tax-calculator.js.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
get_header();
$rules = alpha_tax_rules();
$cap   = function ( $n ) { return 'Rs ' . number_format_i18n( $n ); };

while ( have_posts() ) :
	the_post();
	alpha_page_header( array(
		'title'  => alpha_plain( get_the_title() ),
		/* translators: %s: fiscal year, e.g. 2083/84 */
		'intro'  => sprintf( __( 'See the tax on a salary in Nepal for fiscal year %s, the monthly TDS your employer deducts and what reaches your bank account. Results update as you type.', 'alpha' ), $rules['fy'] ),
		'crumbs' => array( alpha_plain( get_the_title() ) => '' ),
	) );
	?>
	<section class="section">
		<div class="container taxcalc is-empty" data-taxcalc>
			<form class="taxcalc__form" novalidate>
				<div class="taxcalc__step">
					<h2><span class="taxcalc__n">1</span><?php esc_html_e( 'Your salary', 'alpha' ); ?></h2>
					<div class="taxcalc__salary">
						<div class="money money--lg"><span>Rs</span><input id="tc-salary" name="salary" inputmode="numeric" autocomplete="off" placeholder="<?php esc_attr_e( 'e.g. 80,000', 'alpha' ); ?>" aria-label="<?php esc_attr_e( 'Gross salary', 'alpha' ); ?>"></div>
						<div class="seg" role="radiogroup" aria-label="<?php esc_attr_e( 'Salary entered per', 'alpha' ); ?>">
							<label><input type="radio" name="period" value="12" checked> <?php esc_html_e( 'a month', 'alpha' ); ?></label>
							<label><input type="radio" name="period" value="1"> <?php esc_html_e( 'a year', 'alpha' ); ?></label>
						</div>
					</div>
					<p class="taxcalc__hint"><?php esc_html_e( 'Gross pay: basic salary plus allowances, before anything is deducted.', 'alpha' ); ?></p>
					<div class="taxcalc__pair taxcalc__pair--end">
						<div class="field">
							<label for="tc-bonus"><?php esc_html_e( 'Dashain bonus and other yearly payments', 'alpha' ); ?></label>
							<small class="field__hint"><?php esc_html_e( '(optional, per year)', 'alpha' ); ?></small>
							<div class="money"><span>Rs</span><input id="tc-bonus" name="bonus" inputmode="numeric" autocomplete="off" placeholder="0"></div>
						</div>
						<div class="field" data-period="12">
							<label for="tc-months"><?php esc_html_e( 'Months paid this year', 'alpha' ); ?></label>
							<small class="field__hint"><?php esc_html_e( '(less than 12 if you joined or left during the year)', 'alpha' ); ?></small>
							<select id="tc-months" name="months"><option value="12">12</option><option value="11">11</option><option value="10">10</option><option value="9">9</option><option value="8">8</option><option value="7">7</option><option value="6">6</option><option value="5">5</option><option value="4">4</option><option value="3">3</option><option value="2">2</option><option value="1">1</option></select>
						</div>
					</div>
					<label class="check"><input type="checkbox" name="female"> <?php esc_html_e( 'I am a woman and salary is my only income', 'alpha' ); ?> <span class="muted"><?php esc_html_e( '(10% off the tax)', 'alpha' ); ?></span></label>
				</div>

				<div class="taxcalc__step">
					<h2><span class="taxcalc__n">2</span><?php esc_html_e( 'Retirement fund', 'alpha' ); ?></h2>
					<div class="seg seg--3" role="radiogroup" aria-label="<?php esc_attr_e( 'Retirement fund', 'alpha' ); ?>">
						<label><input type="radio" name="fund" value="ssf"> <?php esc_html_e( 'SSF', 'alpha' ); ?></label>
						<label><input type="radio" name="fund" value="pf"> <?php esc_html_e( 'PF / CIT', 'alpha' ); ?></label>
						<label><input type="radio" name="fund" value="none"> <?php esc_html_e( 'None', 'alpha' ); ?></label>
					</div>
					<div data-show="ssf" class="taxcalc__sub">
						<p class="taxcalc__hint"><?php esc_html_e( 'SSF takes 11% of your basic salary and your employer adds 20%. That 31% is not taxed, and SSF members pay nothing on the first Rs 10 lakh.', 'alpha' ); ?></p>
						<div class="field">
							<label for="tc-basic"><?php esc_html_e( 'Basic salary', 'alpha' ); ?> <span class="muted"><?php esc_html_e( '(same period as above; blank = 60% of gross)', 'alpha' ); ?></span></label>
							<div class="money"><span>Rs</span><input id="tc-basic" name="basic" inputmode="numeric" autocomplete="off" placeholder=""></div>
						</div>
						<div class="field">
							<label for="tc-cit"><?php esc_html_e( 'Extra CIT you pay a month', 'alpha' ); ?> <span class="muted"><?php esc_html_e( '(optional)', 'alpha' ); ?></span></label>
							<div class="money"><span>Rs</span><input id="tc-cit" name="cit" inputmode="numeric" autocomplete="off" placeholder="0"></div>
						</div>
					</div>
					<div data-show="pf" class="taxcalc__sub">
						<div class="taxcalc__pair">
							<div class="field">
								<label for="tc-own"><?php esc_html_e( 'Your PF + CIT a month', 'alpha' ); ?></label>
								<div class="money"><span>Rs</span><input id="tc-own" name="own" inputmode="numeric" autocomplete="off" placeholder="0"></div>
							</div>
							<div class="field">
								<label for="tc-emp"><?php esc_html_e( "Employer's PF a month", 'alpha' ); ?></label>
								<div class="money"><span>Rs</span><input id="tc-emp" name="emp" inputmode="numeric" autocomplete="off" placeholder="0"></div>
							</div>
						</div>
					</div>
					<p class="taxcalc__hint" data-show="pf none"><?php esc_html_e( 'Outside SSF, the first Rs 10 lakh a year is taxed at 1%.', 'alpha' ); ?></p>
				</div>

				<div class="taxcalc__step taxcalc__more">
					<h2><span class="taxcalc__n">3</span><?php esc_html_e( 'Insurance and remote area', 'alpha' ); ?> <span class="muted"><?php esc_html_e( '(optional)', 'alpha' ); ?></span></h2>
					<div class="taxcalc__pair">
						<div class="field">
							<label for="tc-life"><?php esc_html_e( 'Life insurance premium a year', 'alpha' ); ?></label>
							<div class="money"><span>Rs</span><input id="tc-life" name="life" inputmode="numeric" autocomplete="off" placeholder="0"></div>
							<small><?php /* translators: %s: amount */ printf( esc_html__( 'Counts up to %s', 'alpha' ), esc_html( $cap( $rules['life_cap'] ) ) ); ?></small>
						</div>
						<div class="field">
							<label for="tc-health"><?php esc_html_e( 'Health insurance premium a year', 'alpha' ); ?></label>
							<div class="money"><span>Rs</span><input id="tc-health" name="health" inputmode="numeric" autocomplete="off" placeholder="0"></div>
							<small><?php printf( esc_html__( 'Counts up to %s', 'alpha' ), esc_html( $cap( $rules['health_cap'] ) ) ); ?></small>
						</div>
						<div class="field">
							<label for="tc-house"><?php esc_html_e( 'House insurance premium a year', 'alpha' ); ?></label>
							<div class="money"><span>Rs</span><input id="tc-house" name="house" inputmode="numeric" autocomplete="off" placeholder="0"></div>
							<small><?php printf( esc_html__( 'Your own house, up to %s', 'alpha' ), esc_html( $cap( $rules['house_cap'] ) ) ); ?></small>
						</div>
						<div class="field">
							<label for="tc-tuition"><?php esc_html_e( "Children's school or college fees a year", 'alpha' ); ?></label>
							<div class="money"><span>Rs</span><input id="tc-tuition" name="tuition" inputmode="numeric" autocomplete="off" placeholder="0"></div>
							<small><?php /* translators: %s: amount */ printf( esc_html__( 'New in 2083/84: 25%% of tuition fees, up to %s', 'alpha' ), esc_html( $cap( $rules['tuition_cap'] ) ) ); ?></small>
						</div>
						<div class="field">
							<label for="tc-remote"><?php esc_html_e( 'Working in a remote area', 'alpha' ); ?></label>
							<select id="tc-remote" name="remote">
								<?php foreach ( $rules['remote'] as $value => $label ) : ?>
									<option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
				</div>
				<p class="taxcalc__hint"><?php esc_html_e( 'Married or single makes no difference: since 2083/84 everyone uses the same tax bands.', 'alpha' ); ?></p>
			</form>

			<aside class="taxcalc__result" id="tc-result" aria-live="polite">
				<p class="taxcalc__fy"><?php /* translators: %s: fiscal year */ printf( esc_html__( 'Fiscal year %s', 'alpha' ), esc_html( $rules['fy'] ) ); ?></p>
				<p class="taxcalc__empty"><?php esc_html_e( 'Enter your salary to see your tax for the year, the monthly TDS and what reaches your bank account.', 'alpha' ); ?></p>
				<div class="taxcalc__hero">
					<span><?php esc_html_e( 'You take home each month', 'alpha' ); ?></span>
					<strong data-out="takehome">Rs 0</strong>
				</div>
				<?php get_template_part( 'template-parts/components/pay-bar' ); ?>
				<div class="taxcalc__big">
					<div><span><?php esc_html_e( 'Tax for the year', 'alpha' ); ?></span><strong data-out="tax">Rs 0</strong></div>
					<div><span><?php esc_html_e( 'TDS a month', 'alpha' ); ?></span><strong data-out="tds">Rs 0</strong></div>
					<div><span><?php esc_html_e( 'Share of pay', 'alpha' ); ?></span><strong data-out="rate">0%</strong></div>
				</div>
				<details class="taxcalc__how" open>
					<summary><?php esc_html_e( 'How this is worked out', 'alpha' ); ?></summary>
					<table class="taxcalc__sheet">
						<colgroup><col><col class="c-rate"><col class="c-amt"></colgroup>
						<thead><tr><th scope="col"><?php esc_html_e( '1. Taxable income', 'alpha' ); ?></th><th scope="col"></th><th scope="col">Rs</th></tr></thead>
						<tbody>
							<tr><th scope="row"><?php esc_html_e( 'Income for the year', 'alpha' ); ?></th><td></td><td data-out="income">0</td></tr>
							<tr><th scope="row"><?php esc_html_e( 'Less: retirement fund', 'alpha' ); ?></th><td></td><td data-out="retire">0</td></tr>
							<tr><th scope="row"><?php esc_html_e( 'Less: insurance, school fees, remote area', 'alpha' ); ?></th><td></td><td data-out="other">0</td></tr>
							<tr class="is-sum"><th scope="row"><?php esc_html_e( 'Taxable income', 'alpha' ); ?></th><td></td><td data-out="taxable">0</td></tr>
						</tbody>
						<tbody class="taxcalc__bands">
							<tr class="is-head"><th scope="col"><?php esc_html_e( '2. Tax by band', 'alpha' ); ?></th><th scope="col"><?php esc_html_e( 'Rate', 'alpha' ); ?></th><th scope="col"><?php esc_html_e( 'Tax', 'alpha' ); ?></th></tr>
						</tbody>
						<tbody data-out="slabs"></tbody>
						<tfoot>
							<tr data-row="rebate" hidden><th scope="row" colspan="2"><?php esc_html_e( 'Less: 10% rebate for women', 'alpha' ); ?></th><td data-out="rebate"></td></tr>
							<tr class="is-sum"><th scope="row" colspan="2"><?php esc_html_e( 'Tax for the year', 'alpha' ); ?></th><td data-out="tax-n">0</td></tr>
						</tfoot>
					</table>
				</details>
				<p class="taxcalc__note"><?php echo esc_html( $rules['fy_note'] ); ?> <?php esc_html_e( 'An estimate for planning, not tax advice. Payroll can differ for arrears or other income.', 'alpha' ); ?></p>
				<p class="taxcalc__tools"><button type="button" class="btn btn--line btn--sm" data-print><?php esc_html_e( 'Print or save as PDF', 'alpha' ); ?></button> <button type="button" class="btn btn--line btn--sm" data-share><?php esc_html_e( 'Copy link to this result', 'alpha' ); ?></button></p>
				<div class="taxcalc__tips" data-tips hidden>
					<h3><?php esc_html_e( 'Ways to pay less tax', 'alpha' ); ?> <span><?php esc_html_e( 'You save a year', 'alpha' ); ?></span></h3>
					<ul></ul>
					<p class="taxcalc__hint"><?php esc_html_e( 'Deductions allowed by the Income Tax Act. Keep the receipts and give copies to your employer so payroll can use them.', 'alpha' ); ?></p>
				</div>
				<p class="taxcalc__cta"><a class="btn btn--navy btn--sm" href="<?php echo esc_url( alpha_contact_url( 'tax' ) ); ?>"><?php esc_html_e( 'Ask us to check your tax', 'alpha' ); ?></a> <a class="btn btn--line btn--sm" href="<?php echo esc_url( home_url( '/services/taxation-compliance/' ) ); ?>"><?php esc_html_e( 'Our tax services', 'alpha' ); ?></a></p>
			</aside>
			<a class="taxcalc__bar" href="#tc-result" aria-hidden="true" tabindex="-1">
				<span><?php esc_html_e( 'Take-home / month', 'alpha' ); ?> <strong data-out="takehome">Rs 0</strong></span>
				<span><?php esc_html_e( 'TDS / month', 'alpha' ); ?> <strong data-out="tds">Rs 0</strong></span>
			</a>
		</div>
	</section>
	<?php
endwhile;
get_footer();
