<?php
/**
 * Payroll tax calculator for employers (page slug: payroll-tax-calculator).
 * Same rules as the salary calculator (inc/tax-rates.php); sums in assets/js/tax-calculator.js,
 * table, upload and export in assets/js/payroll-calculator.js.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
get_header();
$rules = alpha_tax_rules();
$fy    = str_replace( '/', '-', $rules['fy'] );
$tpl   = ALPHA_URI . '/assets/files/payroll-template-' . $fy;
$cols  = array(
	__( 'Name', 'alpha' ), __( 'Gross a month', 'alpha' ), __( 'Basic a month', 'alpha' ), __( 'Fund', 'alpha' ),
	__( 'Own PF + CIT a month', 'alpha' ), __( 'Employer PF a month', 'alpha' ), __( 'Extra CIT a month', 'alpha' ),
	__( 'Bonus a year', 'alpha' ), __( 'Months', 'alpha' ), __( 'Woman', 'alpha' ), __( 'Life ins. a year', 'alpha' ),
	__( 'Health ins. a year', 'alpha' ), __( 'House ins. a year', 'alpha' ), __( 'Tuition a year', 'alpha' ), __( 'Remote', 'alpha' ),
);

while ( have_posts() ) :
	the_post();
	alpha_page_header( array(
		'title'  => alpha_plain( get_the_title() ),
		/* translators: %s: fiscal year */
		'intro'  => sprintf( __( 'Tax for your whole staff in one go for fiscal year %s: each employee\'s TDS, and what the company deposits each month as Social Security Tax, remuneration tax, SSF and CIT.', 'alpha' ), $rules['fy'] ),
		'crumbs' => array( __( 'Salary Tax Calculator', 'alpha' ) => home_url( '/salary-tax-calculator/' ), alpha_plain( get_the_title() ) => '' ),
	) );
	?>
	<section class="section">
		<div class="container payroll is-empty" data-payroll>
			<div class="payroll__start">
				<div class="payroll__how">
					<h2><?php esc_html_e( 'Add your employees', 'alpha' ); ?></h2>
					<ol>
						<li><?php esc_html_e( 'Download the template and fill in one row for each employee.', 'alpha' ); ?></li>
						<li><?php esc_html_e( 'Upload the file. The table below fills itself in.', 'alpha' ); ?></li>
						<li><?php esc_html_e( 'Or type straight into the table. You can change any figure after uploading.', 'alpha' ); ?></li>
					</ol>
					<p class="payroll__dl">
						<a class="btn btn--navy btn--sm" href="<?php echo esc_url( $tpl . '.xlsx' ); ?>" download><?php esc_html_e( 'Download template (Excel)', 'alpha' ); ?></a>
						<a class="btn btn--line btn--sm" href="<?php echo esc_url( $tpl . '.csv' ); ?>" download><?php esc_html_e( 'CSV version', 'alpha' ); ?></a>
					</p>
				</div>
				<label class="payroll__drop" data-drop>
					<input type="file" accept=".xlsx,.csv,.txt" data-file>
					<strong><?php esc_html_e( 'Upload your filled template', 'alpha' ); ?></strong>
					<span><?php esc_html_e( 'Click to choose a file, or drag it here. Excel (.xlsx) or CSV.', 'alpha' ); ?></span>
					<small><?php esc_html_e( 'The file is read on your own computer. Nothing is sent to us or saved.', 'alpha' ); ?></small>
				</label>
			</div>
			<p class="payroll__status" data-status aria-live="polite"></p>

			<div class="payroll__table" data-table>
				<div class="payroll__head">
					<h2><?php esc_html_e( 'Employees', 'alpha' ); ?></h2>
					<p><button type="button" class="btn btn--line btn--sm" data-add><?php esc_html_e( '+ Add employee', 'alpha' ); ?></button> <button type="button" class="payroll__link" data-clear><?php esc_html_e( 'Clear table', 'alpha' ); ?></button></p>
				</div>
				<div class="payroll__scroll" tabindex="0" role="region" aria-label="<?php esc_attr_e( 'Employee table', 'alpha' ); ?>">
					<table class="payroll__grid">
						<thead><tr><th scope="col">#</th><?php foreach ( $cols as $c ) : ?><th scope="col"><?php echo esc_html( $c ); ?></th><?php endforeach; ?><th><span class="screen-reader-text"><?php esc_html_e( 'Remove', 'alpha' ); ?></span></th></tr></thead>
						<tbody data-rows></tbody>
					</table>
				</div>
				<p class="taxcalc__hint"><?php esc_html_e( 'Basic salary and extra CIT are used for SSF members (blank basic = 60% of gross). Own and employer PF are used for PF / CIT members. Remote area: category A to E.', 'alpha' ); ?></p>
			</div>

			<div class="payroll__result">
				<p class="payroll__empty"><?php esc_html_e( 'Enter at least one monthly salary to see the company totals.', 'alpha' ); ?></p>
				<div class="payroll__totals">
					<div class="payroll__main">
						<span><?php esc_html_e( 'TDS to deposit each month', 'alpha' ); ?> (<span data-out="count"></span>)</span>
						<strong data-out="tds">Rs 0</strong>
						<dl>
							<div><dt><?php esc_html_e( 'Social Security Tax (11211)', 'alpha' ); ?></dt><dd data-out="sst">Rs 0</dd></div>
							<div><dt><?php esc_html_e( 'Remuneration tax (11112)', 'alpha' ); ?></dt><dd data-out="rem">Rs 0</dd></div>
						</dl>
					</div>
					<table class="taxcalc__sheet payroll__side">
						<colgroup><col><col class="c-amt"></colgroup>
						<thead><tr><th scope="col"><?php esc_html_e( 'Deposits each month', 'alpha' ); ?></th><th scope="col">Rs</th></tr></thead>
						<tbody>
							<tr><th scope="row"><?php esc_html_e( 'SSF: employees 11%', 'alpha' ); ?></th><td data-out="n-ssf-own">0</td></tr>
							<tr><th scope="row"><?php esc_html_e( 'SSF: employer 20%', 'alpha' ); ?></th><td data-out="n-ssf-emp">0</td></tr>
							<tr><th scope="row"><?php esc_html_e( 'PF (employee + employer)', 'alpha' ); ?></th><td data-out="n-pf">0</td></tr>
							<tr><th scope="row"><?php esc_html_e( 'Extra CIT (SSF members)', 'alpha' ); ?></th><td data-out="n-cit">0</td></tr>
							<tr class="is-sum"><th scope="row"><?php esc_html_e( 'Total SSF, PF and CIT', 'alpha' ); ?></th><td data-out="n-funds">0</td></tr>
						</tbody>
						<tbody>
							<tr class="is-head"><th scope="col"><?php esc_html_e( 'Salary cost each month', 'alpha' ); ?></th><th scope="col">Rs</th></tr>
							<tr><th scope="row"><?php esc_html_e( 'Gross salaries', 'alpha' ); ?></th><td data-out="n-gross">0</td></tr>
							<tr><th scope="row"><?php esc_html_e( 'Paid to employees (take-home)', 'alpha' ); ?></th><td data-out="n-take">0</td></tr>
							<tr class="is-sum"><th scope="row"><?php esc_html_e( 'Cost to the company', 'alpha' ); ?></th><td data-out="n-cost">0</td></tr>
						</tbody>
						<tbody>
							<tr class="is-head"><th scope="col"><?php esc_html_e( 'Tax for the year', 'alpha' ); ?></th><th scope="col">Rs</th></tr>
							<tr><th scope="row"><?php esc_html_e( 'Social Security Tax (11211)', 'alpha' ); ?></th><td data-out="n-sst-year">0</td></tr>
							<tr><th scope="row"><?php esc_html_e( 'Remuneration tax (11112)', 'alpha' ); ?></th><td data-out="n-rem-year">0</td></tr>
							<tr class="is-sum"><th scope="row"><?php esc_html_e( 'Total tax for the year', 'alpha' ); ?></th><td data-out="n-tax-year">0</td></tr>
						</tbody>
					</table>
				</div>

				<h2><?php esc_html_e( 'Tax for each employee', 'alpha' ); ?></h2>
				<div class="payroll__scroll">
					<table class="payroll__out">
						<thead><tr>
							<th scope="col"><?php esc_html_e( 'Employee', 'alpha' ); ?> <span class="payroll__unit">Rs</span></th>
							<th scope="col"><?php esc_html_e( 'Months', 'alpha' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Income a year', 'alpha' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Taxable a year', 'alpha' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Tax a year', 'alpha' ); ?></th>
							<th scope="col"><?php esc_html_e( 'TDS a month', 'alpha' ); ?></th>
							<th scope="col"><?php esc_html_e( 'SST (11211)', 'alpha' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Rem. tax (11112)', 'alpha' ); ?></th>
							<th scope="col"><?php esc_html_e( 'Take-home a month', 'alpha' ); ?></th>
						</tr></thead>
						<tbody data-results></tbody>
						<tfoot><tr>
							<th scope="row" colspan="4"><?php esc_html_e( 'Total', 'alpha' ); ?></th>
							<td data-out="f-tax">0</td><td data-out="f-tds">0</td><td data-out="f-sst">0</td><td data-out="f-rem">0</td><td data-out="f-take">0</td>
						</tr></tfoot>
					</table>
				</div>
				<p class="payroll__tools">
					<button type="button" class="btn btn--navy btn--sm" data-export><?php esc_html_e( 'Download results (Excel CSV)', 'alpha' ); ?></button>
					<button type="button" class="btn btn--line btn--sm" data-print><?php esc_html_e( 'Print or save as PDF', 'alpha' ); ?></button>
				</p>
				<p class="taxcalc__note"><?php echo esc_html( $rules['fy_note'] ); ?> <?php esc_html_e( 'Monthly TDS is the year\'s tax spread evenly over the months paid; a bonus paid in one month will shift TDS in your actual payroll. Retirement fund deductions are capped at one third of income or Rs 5 lakh. Deposit TDS by the 25th of the following month. An estimate for planning, not tax advice.', 'alpha' ); ?></p>
				<div class="payroll__cta">
					<p><strong><?php esc_html_e( 'Want us to run your payroll?', 'alpha' ); ?></strong> <?php esc_html_e( 'We can help with monthly payroll, TDS and SSF deposits and e-TDS filing.', 'alpha' ); ?></p>
					<a class="btn btn--navy btn--sm" href="<?php echo esc_url( alpha_contact_url( 'tax' ) ); ?>"><?php esc_html_e( 'Outsource your payroll to us', 'alpha' ); ?></a>
				</div>
			</div>
		</div>
	</section>
	<?php
endwhile;
get_footer();
