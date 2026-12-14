<?php
/**
 * Starter library: Insights articles, a notice, FAQs, downloads and the
 * privacy policy text, created once by alpha_core_create_starter_content().
 *
 * Every rate and deadline here was checked on 13 December 2026 against:
 * - Finance Act 2083 (gazetted 30 Asar 2083) and the Inland Revenue
 *   Department's FY 2083/84 notices of 22 Shrawan 2083 (rates for natural
 *   persons, rates for entities, TDS rates) and its Finance Act 2083
 *   information booklet of 22 Bhadau 2083 (ird.gov.np);
 * - the Cabinet decision of 22 September 2026 under section 18(1) of the
 *   Finance Act 2083 cutting capital gains tax on listed shares;
 * - Companies Act 2063, sections 76, 80 and 81.
 * Review all of it after each budget (Jestha) and update the dates shown.
 *
 * Staff can edit or delete any of these items in the admin like any other content.
 *
 * @package AlphaCore
 */

defined( 'ABSPATH' ) || exit;

/** Sources line used at the end of the tax articles. */
function alpha_core_sources_html( $extra = '' ) {
	return '<p class="sources"><strong>Sources:</strong> Finance Act 2083; Income Tax Act 2058 and VAT Act 2052 as amended; Inland Revenue Department notices for FY 2083/84 dated 22 Shrawan 2083 and its Finance Act 2083 information booklet (ird.gov.np)' . ( $extra ? '; ' . $extra : '' ) . '. Checked 13 December 2026.</p>';
}

/**
 * Insights articles.
 */
function alpha_core_starter_posts() {
	$posts = array();

	$posts[] = array(
		'slug'    => 'finance-act-2083-tax-changes',
		'title'   => 'Finance Act 2083: the tax changes that matter for businesses and salaried staff',
		'cat'     => 'Tax and budget',
		'date'    => '2026-12-08 10:00:00',
		'excerpt' => 'New income tax bands with a top rate of 29%, new deductions, higher capital gains tax on land, VAT changes and an amnesty that closes at the end of Poush 2083.',
		'seo'     => 'Finance Act 2083 (FY 2083/84) tax changes in Nepal: income tax slabs, deductions, capital gains, TDS, VAT and the Poush 2083 amnesty.',
		'content' => <<<'HTML'
<p>The federal budget for fiscal year 2083/84 was presented on 15 Jestha 2083. Its tax measures became law through the Finance Act 2083, published in the Nepal Gazette on 30 Asar 2083, and apply from 1 Shrawan 2083. This is a summary of the changes most of our clients need to act on.</p>

<h2>1. Income tax for individuals: wider bands, lower top rate</h2>
<p>The first band, taxed at 1%, doubles from Rs 5 lakh to Rs 10 lakh, and the top effective rate falls from 39% to 29%. The same bands now apply whether you are single or married; the separate couple schedule has gone.</p>
<div class="table-wrap"><table>
<thead><tr><th>Annual taxable income</th><th>Rate 2083/84</th></tr></thead>
<tbody>
<tr><td>Up to Rs 10,00,000</td><td>1%</td></tr>
<tr><td>Rs 10,00,001 to 15,00,000</td><td>10%</td></tr>
<tr><td>Rs 15,00,001 to 25,00,000</td><td>20%</td></tr>
<tr><td>Rs 25,00,001 to 40,00,000</td><td>27%</td></tr>
<tr><td>Above Rs 40,00,000</td><td>27% plus 2 percentage points = 29%</td></tr>
</tbody>
</table></div>
<p>The 1% on the first band is not charged on the income of a registered sole proprietorship, on pension income, or on the income of a person who contributes to a contribution-based retirement fund such as the Social Security Fund (SSF). For a worked example, see our article on <a href="/salary-tax-in-nepal-2083-84/">salary tax for 2083/84</a>.</p>

<h2>2. New and larger deductions</h2>
<ul>
<li><strong>Children's education:</strong> 25% of the tuition fees you pay to a resident school or college for your children, up to Rs 25,000 a year, can now be deducted from taxable income.</li>
<li><strong>House insurance:</strong> the deduction for insuring your own house rises from Rs 5,000 to Rs 10,000 a year.</li>
<li><strong>Donations:</strong> the ceiling on deductible gifts to approved tax-exempt organizations rises from Rs 1 lakh to Rs 3 lakh. The other conditions of section 12 still apply.</li>
<li><strong>Corporate social responsibility:</strong> CSR spending is now deductible up to 1% of taxable income.</li>
<li><strong>Share and debenture issue costs</strong> can now be deducted.</li>
</ul>
<p>Unchanged: retirement contributions (up to one third of income or Rs 5 lakh, whichever is lower), life insurance (Rs 40,000), health insurance (Rs 20,000), the remote-area allowance, and the 10% tax rebate for women whose only income is salary.</p>

<h2>3. Capital gains</h2>
<ul>
<li><strong>Land and buildings</strong> (individuals, non-business property): 7.5% if held for five years or more (was 5%) and 10% if held for less (was 7.5%). A new 2.5% rate applies where the government compulsorily acquires the land. Land or a private building given free of charge to a government is exempt.</li>
<li><strong>Listed shares</strong> (resident individuals): the Finance Act raised the rates to 7.5% and 10%, but a Cabinet decision under section 18(1) of the Finance Act cut them to <strong>3.75%</strong> for shares held more than 365 days and <strong>5%</strong> for shares held 365 days or less, from 22 September 2026.</li>
</ul>

<h2>4. Withholding tax (TDS)</h2>
<ul>
<li>Commission and service fees paid to individual insurance agents: <strong>20%</strong>, treated as final.</li>
<li>Payments by ride-sharing platforms to individual riders and drivers: <strong>1%</strong>, final.</li>
<li>Foreign-currency income of individuals who are not running a business, for software or other electronic services, consultancy, or content uploaded to social media: 5%, now treated as final.</li>
<li>TDS on payments to consumer committees has been removed.</li>
</ul>
<p>Our <a href="/tds-rates-nepal-2083-84/">TDS rate chart for 2083/84</a> lists the rest.</p>

<h2>5. VAT</h2>
<ul>
<li>The government may now set lower VAT rates (never above 13%) for specified goods or services by notice in the Gazette. The standard rate stays at 13%.</li>
<li>Transport services through ride-sharing platforms are taxed at 5%, collected by the platform.</li>
<li>Household electricity: up to 50 units per customer stays exempt; above that, 5%.</li>
<li>A VAT return can be corrected within 7 days of filing.</li>
<li>Small and cottage industries may file VAT returns every four months.</li>
<li>The rule requiring government bodies to withhold 30% of the VAT on contract payments has been repealed.</li>
<li>New exemptions include services of insurance agents, e-libraries, paneer, making charges for gold and silver jewellery, and spectacles prescribed by a doctor.</li>
<li>Penalties for breaking the e-invoicing rules now range from Rs 1 lakh to Rs 5 lakh.</li>
</ul>

<h2>6. Administration</h2>
<ul>
<li>The period within which the tax office can examine a return is cut from four years to three.</li>
<li>The period for claiming a refund is extended from two years to five.</li>
<li>Cash transactions are limited to Rs 25,000 (previously Rs 50,000). Pay larger amounts through a bank or digital channel.</li>
<li>Transfer pricing rules are tightened: the control test for associated persons falls from 50% to 30%, advance pricing agreements of up to five years are possible, and safe-harbour margins are set for IT exports and low value-adding services.</li>
<li>Sweat equity received by employees of IT companies is not taxed, and the 50% exemption on IT service exports continues.</li>
</ul>

<h2>7. Amnesty schemes: deadline end of Poush 2083</h2>
<p>The Act waives fees, interest and penalties for taxpayers who come forward by the end of Poush 2083. This covers people earning taxable income without a PAN, inactive PAN holders, those with unfiled income tax or VAT returns, and those with outstanding or assessed dues. See our <a href="/notices/tax-amnesty-poush-2083/">notice on the amnesty</a> for the conditions.</p>

<h2>What to do now</h2>
<ol>
<li>Make sure payroll uses the new bands and the new tuition deduction when calculating monthly TDS.</li>
<li>Stop paying business expenses above Rs 25,000 in cash.</li>
<li>If you sell land or shares, use the current capital gains rates in your planning.</li>
<li>If any return or tax is outstanding, use the amnesty before the end of Poush 2083.</li>
</ol>
HTML
		. alpha_core_sources_html( 'Cabinet decision of 22 September 2026 on capital gains tax' ),
	);

	$posts[] = array(
		'slug'    => 'salary-tax-in-nepal-2083-84',
		'title'   => 'Salary tax in Nepal for 2083/84, with worked examples',
		'cat'     => 'Tax and budget',
		'date'    => '2026-12-09 10:00:00',
		'excerpt' => 'How the new bands, SSF, PF, CIT and the allowed deductions work together, with three worked examples of the monthly TDS an employer should deduct.',
		'seo'     => 'Salary tax in Nepal FY 2083/84: tax slabs, SSF, PF and CIT, deductions and worked examples of monthly TDS.',
		'content' => <<<'HTML'
<p>From 1 Shrawan 2083 every employee, single or married, is taxed on the same bands. The first Rs 10 lakh of taxable income is taxed at 1%, and nothing at all if you contribute to the Social Security Fund (SSF). Here is how an employer should work out the monthly tax deducted at source (TDS).</p>

<h2>Step 1: total income for the year</h2>
<p>Add up basic salary, allowances, Dashain bonus and other cash payments for the year. Add your employer's contribution to SSF or the provident fund (PF), because the law treats it as part of your pay.</p>

<h2>Step 2: subtract the allowed deductions</h2>
<div class="table-wrap"><table>
<thead><tr><th>Deduction</th><th>Limit for 2083/84</th></tr></thead>
<tbody>
<tr><td>Contributions to an approved retirement fund (SSF, PF, CIT), yours and your employer's together</td><td>One third of income or Rs 5,00,000, whichever is lower</td></tr>
<tr><td>Life insurance premium</td><td>Rs 40,000</td></tr>
<tr><td>Health insurance premium (resident insurer)</td><td>Rs 20,000</td></tr>
<tr><td>Insurance of your own house</td><td>Rs 10,000 (was Rs 5,000)</td></tr>
<tr><td>Children's tuition fees paid to a resident school or college (new)</td><td>25% of the fees, up to Rs 25,000</td></tr>
<tr><td>Remote-area allowance</td><td>Rs 10,000 to Rs 50,000 depending on the area (Category Ka to Nga)</td></tr>
</tbody>
</table></div>

<h2>Step 3: apply the bands</h2>
<div class="table-wrap"><table>
<thead><tr><th>Taxable income</th><th>Rate</th><th>Tax on the full band</th></tr></thead>
<tbody>
<tr><td>First Rs 10,00,000</td><td>1% (0% for SSF contributors)</td><td>Rs 10,000</td></tr>
<tr><td>Next Rs 5,00,000</td><td>10%</td><td>Rs 50,000</td></tr>
<tr><td>Next Rs 10,00,000</td><td>20%</td><td>Rs 2,00,000</td></tr>
<tr><td>Next Rs 15,00,000</td><td>27%</td><td>Rs 4,05,000</td></tr>
<tr><td>Above Rs 40,00,000</td><td>29%</td><td></td></tr>
</tbody>
</table></div>
<p>A woman whose only income is salary then gets 10% off the tax. Divide the annual tax by 12 for the monthly TDS, and adjust in later months if pay changes.</p>

<h2>Example 1: Rs 1,00,000 a month, in SSF</h2>
<p>Basic salary Rs 60,000 a month. SSF takes 11% of basic from the employee (Rs 6,600) and the employer adds 20% (Rs 12,000).</p>
<ul>
<li>Salary for the year: Rs 12,00,000. Employer's SSF: Rs 1,44,000. Income: <strong>Rs 13,44,000</strong>.</li>
<li>Retirement contributions: Rs 79,200 + Rs 1,44,000 = Rs 2,23,200 (below both limits). Taxable income: <strong>Rs 11,20,800</strong>.</li>
<li>Tax: first Rs 10 lakh at 0% (SSF), next Rs 1,20,800 at 10% = <strong>Rs 12,080 a year</strong>, about Rs 1,007 a month.</li>
</ul>

<h2>Example 2: the same Rs 1,00,000 a month, no retirement fund</h2>
<ul>
<li>Taxable income: Rs 12,00,000.</li>
<li>Tax: Rs 10,000 (1% on Rs 10 lakh) + Rs 20,000 (10% on Rs 2 lakh) = <strong>Rs 30,000 a year</strong>, Rs 2,500 a month.</li>
<li>Under the 2082/83 bands a single person on this income paid Rs 1,45,000.</li>
</ul>

<h2>Example 3: Rs 1,50,000 a month with PF and CIT</h2>
<p>Basic Rs 90,000 a month. PF 10% from the employee (Rs 9,000) matched by the employer (Rs 9,000); CIT Rs 5,000 a month; life insurance premium Rs 40,000 a year.</p>
<ul>
<li>Income: Rs 18,00,000 salary + Rs 1,08,000 employer's PF = <strong>Rs 19,08,000</strong>.</li>
<li>Retirement contributions: Rs 1,68,000 (own PF and CIT) + Rs 1,08,000 = Rs 2,76,000. Life insurance: Rs 40,000. Taxable income: <strong>Rs 15,92,000</strong>.</li>
<li>Tax: Rs 10,000 + Rs 50,000 + 20% of Rs 92,000 (Rs 18,400) = <strong>Rs 78,400 a year</strong>, about Rs 6,533 a month.</li>
</ul>

<p class="note">Try your own figures in our <a href="/salary-tax-calculator/">salary tax calculator</a>. It uses the same rules and updates as you type.</p>

<h2>Common mistakes we see</h2>
<ul>
<li>Leaving the employer's SSF or PF contribution out of income (and then also out of the deduction).</li>
<li>Claiming insurance premiums without the receipts or for policies with non-resident insurers.</li>
<li>Not adjusting TDS after a mid-year raise or bonus, which leaves a large balance in Ashadh.</li>
<li>Charging the 1% band on SSF contributors.</li>
</ul>
HTML
		. alpha_core_sources_html(),
	);

	$posts[] = array(
		'slug'    => 'vat-in-nepal-registration-returns-2083-84',
		'title'   => 'VAT in Nepal: registration, monthly returns and what changed in 2083/84',
		'cat'     => 'VAT',
		'date'    => '2026-12-10 10:00:00',
		'excerpt' => 'Who must register, when returns are due, how to keep input credit safe, and the VAT changes made by the Finance Act 2083.',
		'seo'     => 'VAT in Nepal for FY 2083/84: registration thresholds, return deadline, input tax credit and Finance Act 2083 changes.',
		'content' => <<<'HTML'
<p>Value added tax is charged at 13% on most goods and services sold in Nepal. For a VAT-registered business it is a monthly routine: issue proper invoices, keep purchase records, and file the return on time. Here is what you need to know for 2083/84.</p>

<h2>Who has to register</h2>
<ul>
<li>A business selling <strong>only goods</strong> must register once its taxable turnover in the last 12 months exceeds <strong>Rs 50 lakh</strong>.</li>
<li>A business selling <strong>services</strong>, or both goods and services, must register once turnover exceeds <strong>Rs 30 lakh</strong>.</li>
<li>Some businesses must register from their first sale whatever their turnover, as specified by the Inland Revenue Department.</li>
<li>A business below the threshold may register voluntarily, which can help when its customers are VAT-registered and want to claim the tax back.</li>
</ul>

<h2>Returns and payment</h2>
<p>The VAT return and any tax payable are due <strong>within 25 days after the end of each month</strong>. File even when there were no sales, because a missing return attracts fees and interest. Some sectors, and from 2083/84 small and cottage industries, may file every four months instead. A return that contains a mistake can now be corrected within 7 days of filing.</p>

<h2>Keeping your input credit safe</h2>
<ul>
<li>Claim VAT on purchases only against a proper tax invoice in your name with your PAN.</li>
<li>Record purchases in the month they belong to and keep the invoices for inspection.</li>
<li>Make sure suppliers are registered and their invoices are genuine. Claims based on false invoices are refused and penalized.</li>
<li>Reconcile your purchase and sales books with the returns every month, not at year end.</li>
</ul>

<h2>What the Finance Act 2083 changed</h2>
<ul>
<li>The government can now set lower rates, up to 13%, for specified items by notice in the Gazette. No lower rate applies unless it is notified.</li>
<li>Transport and delivery services through ride-sharing platforms: 5%, collected by the platform.</li>
<li>Household electricity: the first 50 units per customer stay exempt; units above that are taxed at 5%.</li>
<li>New exemptions: insurance agents' services, e-libraries, paneer, making charges on gold and silver jewellery, and spectacles prescribed by a doctor.</li>
<li>The 30% VAT withholding on contract payments by public bodies has been removed.</li>
<li>Penalties for e-invoicing violations are now Rs 1 lakh to Rs 5 lakh, and breaking the department's rules on moving business goods costs Rs 50,000 each time.</li>
</ul>

<h2>VAT amnesty until the end of Poush 2083</h2>
<p>Registered businesses that charged VAT but did not deposit it, or did not file returns, can file all returns up to Chaitra 2082 and pay the tax plus an extra 1% by the end of Poush 2083. Interest, additional fees and penalties are then waived. Details are in our <a href="/notices/tax-amnesty-poush-2083/">amnesty notice</a>.</p>

<p class="note">We prepare and file monthly VAT returns for small businesses <strong>from Rs 1,000 a month*</strong>. *For businesses with a limited number of bills each month; the final fee depends on volume and is agreed in writing first.</p>
HTML
		. alpha_core_sources_html(),
	);

	$posts[] = array(
		'slug'    => 'tds-rates-nepal-2083-84',
		'title'   => 'TDS rates in Nepal for 2083/84: a practical chart',
		'cat'     => 'Tax and budget',
		'date'    => '2026-12-11 10:00:00',
		'excerpt' => 'The withholding rates businesses use most, which ones are final, and the deadline for depositing TDS and filing the e-TDS return.',
		'seo'     => 'TDS rate chart Nepal FY 2083/84: rent, service fee, contract, interest, dividend, commission and capital gains rates, with deposit deadline.',
		'content' => <<<'HTML'
<p>When your business pays rent, fees, interest or contract amounts, the law usually requires you to deduct tax at source (TDS), deposit it and file an e-TDS return. These are the rates published by the Inland Revenue Department for 2083/84. A printable version is on our <a href="/downloads/">Downloads</a> page.</p>

<h2>Common payments by a resident business</h2>
<div class="table-wrap"><table>
<thead><tr><th>Payment</th><th>Section</th><th>Rate</th></tr></thead>
<tbody>
<tr><td>Salary</td><td>87</td><td>Per the income tax bands</td></tr>
<tr><td>Service fee to a VAT-registered resident, or to a VAT-exempt resident entity</td><td>88(1)(4)</td><td>1.5%</td></tr>
<tr><td>Service fee, commission, royalty and similar payments (other cases)</td><td>88(1)</td><td>15%</td></tr>
<tr><td>Contract or agreement payments above Rs 50,000</td><td>89(1)</td><td>1.5%</td></tr>
<tr><td>Rent paid by a resident person</td><td>88(1)(5)</td><td>10%</td></tr>
<tr><td>Vehicle hire paid to a VAT-registered vehicle rental business</td><td>88(1)(5ka)</td><td>1.5%</td></tr>
<tr><td>Transport services or hire of transport vehicles</td><td>88(1)(8)</td><td>2.5% (1.5% if the provider is VAT-registered)</td></tr>
<tr><td>Interest paid with a source in Nepal (general)</td><td>88(1)</td><td>15%</td></tr>
<tr><td>Interest paid to an individual by a bank, financial institution, cooperative or listed company, not related to business</td><td>88(3)</td><td>6% (final)</td></tr>
<tr><td>Dividend</td><td>88(2)(a)</td><td>5% (final)</td></tr>
<tr><td>Meeting allowance, part-time teaching, setting or marking exam papers</td><td>88(1)</td><td>15% (final up to Rs 20,000 per meeting)</td></tr>
<tr><td>Commission or service fee to an individual insurance agent</td><td>88(1)(14)</td><td>20% (final) - new</td></tr>
<tr><td>Payments by an e-commerce platform to its sellers</td><td>95A</td><td>1%</td></tr>
<tr><td>Payments by a ride-sharing platform to individual drivers</td><td>95A</td><td>1% (final) - new</td></tr>
<tr><td>Windfall gains (lottery, prizes)</td><td>88A(1)</td><td>25% (final)</td></tr>
</tbody>
</table></div>

<h2>Payments to non-residents</h2>
<ul>
<li>Contract payments to a non-resident: 5%.</li>
<li>Other payments to non-residents: as the department specifies in writing.</li>
</ul>

<h2>Capital gains collected at source</h2>
<div class="table-wrap"><table>
<thead><tr><th>Gain</th><th>Rate</th></tr></thead>
<tbody>
<tr><td>Listed shares, resident individual, held more than 365 days</td><td>3.75% (from 22 September 2026)</td></tr>
<tr><td>Listed shares, resident individual, held 365 days or less</td><td>5% (from 22 September 2026)</td></tr>
<tr><td>Listed shares, resident entity</td><td>10%</td></tr>
<tr><td>Unlisted shares: resident individual / resident entity</td><td>10% / 15%</td></tr>
<tr><td>Land or private building of an individual, held 5 years or more</td><td>7.5%</td></tr>
<tr><td>Land or private building of an individual, held under 5 years</td><td>10%</td></tr>
<tr><td>Land compulsorily acquired by the government</td><td>2.5%</td></tr>
</tbody>
</table></div>

<h2>No TDS is needed on</h2>
<ul>
<li>House rent received by an individual (it is taxed by the local government).</li>
<li>Interest paid to a resident bank or financial institution.</li>
<li>Payments that are exempt from tax.</li>
<li>Payments by an individual that are not connected with their business.</li>
</ul>

<h2>Deadline</h2>
<p>Deposit the tax and file the e-TDS return <strong>within 25 days after the end of the month</strong> in which you made the payment. Late deposit costs interest, and the expense itself can be questioned. Give the payee their TDS details so they can claim the credit.</p>
<p class="note">Rates for capital gains on listed shares were changed after the Finance Act by a Cabinet decision. If you are reading this after Jestha 2084, check the new Finance Act first.</p>
HTML
		. alpha_core_sources_html( 'IRD "Tax deduction rates on payments, FY 2083/84"' ),
	);

	$posts[] = array(
		'slug'    => 'company-annual-compliance-ocr',
		'title'   => 'Annual filings with the Office of the Company Registrar: what companies must do and when',
		'cat'     => 'Company law',
		'date'    => '2026-12-12 10:00:00',
		'excerpt' => 'AGM timing, the documents public and private companies must send to the OCR after year end, and how fines build up when filings are late.',
		'seo'     => 'Annual OCR compliance for companies in Nepal: AGM timing, annual returns and audited accounts under the Companies Act 2063, sections 76 and 80.',
		'content' => <<<'HTML'
<p>Registering a company is the start, not the end, of its dealings with the Office of the Company Registrar (OCR). Every year the Companies Act 2063 requires certain documents to reach the OCR within fixed periods after the financial year ends in Ashadh. Missing them leads to fines and, eventually, problems when you need a company document, a bank facility or a share transfer approved.</p>

<h2>Private limited companies</h2>
<ul>
<li><strong>What:</strong> the annual financial statements, certified by the company's auditor.</li>
<li><strong>When:</strong> within six months after the end of the financial year, which means <strong>by the end of Poush</strong> for a year ending in Ashadh (section 80(2)).</li>
<li><strong>How:</strong> uploaded through the OCR's online system (section 80(3)).</li>
<li>Rules on holding an annual general meeting also apply to private companies as set out in the Companies Regulations and the company's own articles (section 76(5)). Keep minutes of the meeting or of the shareholders' decisions in the company's records.</li>
</ul>

<h2>Public limited companies</h2>
<ul>
<li>Hold the AGM within six months of the end of the financial year (section 76(1)).</li>
<li>Within 30 days after the AGM, send the OCR the number of shareholders present, the annual financial statements, the directors' and auditor's reports and the decisions taken (section 80(1)).</li>
<li>The annual report described in section 78 must be ready before the meeting.</li>
</ul>

<h2>Fines for late filing</h2>
<p>Section 81 sets fines on the company's directors or officers when a return is late. The fine grows the longer the delay and the larger the company's paid-up capital, and continues to be charged each year a return remains outstanding. Clearing old years usually means filing every missing year at once and paying the accumulated fines.</p>

<h2>A simple year-end timetable</h2>
<div class="table-wrap"><table>
<thead><tr><th>When</th><th>What to finish</th></tr></thead>
<tbody>
<tr><td>Shrawan</td><td>Close the books for the year to Ashadh: bank reconciliations, stock count, fixed assets, payables and receivables.</td></tr>
<tr><td>Bhadra to Ashoj</td><td>Prepare financial statements, complete the audit and file the income tax return (due by the end of Ashoj; an extension of up to three months can be requested online).</td></tr>
<tr><td>Kartik to Mangsir</td><td>Board approves the accounts; hold the AGM or record the shareholders' decisions; appoint the auditor for the next year.</td></tr>
<tr><td>By end of Poush</td><td>Upload the audited financial statements and other required documents to the OCR.</td></tr>
</tbody>
</table></div>

<h2>Changes during the year</h2>
<p>Changes such as appointing or removing directors, transferring shares, changing the registered office, or amending the memorandum or articles must also be reported to the OCR within the periods set in the Act. Do not wait for year end to report them.</p>

<p class="note">We prepare and file annual returns, minutes and share transfer documents with the OCR, and can bring overdue companies up to date. Our printable <a href="/downloads/">OCR annual filing steps</a> list the documents to gather.</p>
<p class="sources"><strong>Sources:</strong> Companies Act 2063, sections 76, 78, 80 and 81, as published on the OCR and Nepal Law Commission websites. Checked 13 December 2026.</p>
HTML
		,
	);

	return $posts;
}

/**
 * One notice about the Finance Act 2083 amnesty.
 */
function alpha_core_starter_notices() {
	return array(
		array(
			'slug'      => 'tax-amnesty-poush-2083',
			'title'     => 'Tax amnesty under the Finance Act 2083 ends with Poush 2083',
			'type'      => 'Tax and compliance',
			'important' => true,
			'date'      => '2026-12-12 09:00:00',
			'excerpt'   => 'Unfiled income tax and VAT returns, missing PANs and old dues can be settled without fees, interest or penalties if you act by the end of Poush 2083.',
			'content'   => <<<'HTML'
<p>The Finance Act 2083 gives taxpayers until <strong>the end of Poush 2083 (mid-January 2027)</strong> to put their records right without the usual fees, interest and penalties. The main schemes are:</p>
<ul>
<li><strong>Earning without a PAN:</strong> take a PAN and file returns and pay tax for the last four years (2079/80 to 2082/83). Fees and interest are waived, and earlier years do not have to be filed.</li>
<li><strong>PAN taken but no business done:</strong> file the 2082/83 return and pay any tax, then apply either to cancel the PAN or to resume business. If no application is made, the PAN is cancelled automatically.</li>
<li><strong>PAN holders with unfiled returns:</strong> file all outstanding returns and pay the tax plus an extra 1% to have fees and interest waived.</li>
<li><strong>VAT:</strong> VAT-registered businesses that did not deposit VAT they collected, or did not file returns, can file returns up to Chaitra 2082 and pay the tax plus 1%. Interest, additional fees and penalties are then waived.</li>
<li>Further relief is available for outstanding and assessed tax dues, and for taxpayers who withdraw pending appeals and pay the tax.</li>
</ul>
<p>Each scheme has its own conditions, and the deadline will not be extended by this Act. If you think one of them applies to you or your business, contact us early so the returns can be prepared in time.</p>
<p class="sources">Source: Finance Act 2083 and the Inland Revenue Department's information booklet on it (22 Bhadau 2083).</p>
HTML
			,
		),
	);
}

/**
 * FAQs: topic => list of [question, answer HTML].
 */
function alpha_core_starter_faqs() {
	return array(
		'Working with us' => array(
			array( 'What does Alpha Financial Solutions do?', '<p>We are a business consultancy in Anamnagar, Kathmandu. We keep books, prepare and file tax and VAT returns, carry out internal audits and prepare clients for their statutory audit, register companies and handle their annual filings, advise on bank loans and projections, and build business software.</p>' ),
			array( 'Do you carry out statutory audits?', '<p>No. Alpha does not sign statutory audit reports as a firm. We provide internal audit, reviews and audit preparation. Our team includes chartered accountants and auditors who hold ICAN certificates of practice, so the people preparing you for the audit know what an auditor will ask for.</p>' ),
			array( 'Can you visit our office?', '<p>Yes. Consultations can be arranged on any day and at any time, at our office or yours. Our office hours are Sunday to Friday, 9:00 AM to 6:00 PM.</p>' ),
			array( 'Can I reach you on WhatsApp or Viber?', '<p>Yes. Message us on WhatsApp or Viber at +977 986-1331823, the same number as our phone. Please do not send passwords or full bank details by chat.</p>' ),
			array( 'Is our financial information kept confidential?', '<p>Yes. Your records are used only for the work you ask us to do and are not shared with anyone else unless the law requires it or you agree.</p>' ),
		),
		'Fees' => array(
			array( 'How much does VAT filing cost?', '<p>Monthly VAT return preparation and filing starts from Rs 1,000 a month* for small businesses.</p><p>*For businesses with a limited number of bills each month. The final fee depends on the volume of transactions and the work involved, and we confirm it in writing before we start.</p>' ),
			array( 'How do you charge for other work?', '<p>After a first conversation and a look at your records, we send a written scope, timeline and fee. Regular work such as bookkeeping and returns is usually a fixed monthly fee; one-off work such as registration, a valuation or a feasibility report is quoted per assignment.</p>' ),
		),
		'Tax and VAT' => array(
			array( 'When must a business register for VAT?', '<p>When taxable turnover in the last 12 months exceeds Rs 50 lakh for a business selling only goods, or Rs 30 lakh for a business selling services or both goods and services. Some businesses must register from the first sale whatever their turnover.</p>' ),
			array( 'When is the VAT return due?', '<p>Within 25 days after the end of each month, together with any VAT payable. File a return even for a month with no sales. Some sectors, and from 2083/84 small and cottage industries, may file every four months.</p>' ),
			array( 'When must TDS be deposited?', '<p>Within 25 days after the end of the month in which the payment was made, with the e-TDS return. See our <a href="/tds-rates-nepal-2083-84/">TDS rate chart for 2083/84</a>.</p>' ),
			array( 'When is the annual income tax return due?', '<p>Within three months after the end of the income year, which is by the end of Ashoj for a year ending in Ashadh. If you need more time, an extension of up to three months can be requested online through the Inland Revenue Department taxpayer portal before the deadline; a separate written application is no longer needed.</p>' ),
			array( 'When is advance tax paid?', '<p>In three instalments based on the estimated tax for the year: 40% by the end of Poush, 70% in total by the end of Chaitra and 100% by the end of Ashadh. Small taxpayers on turnover tax pay in two instalments, by the end of Poush and the end of Ashadh.</p>' ),
			array( 'What are the salary tax rates for 2083/84?', '<p>1% on the first Rs 10 lakh of taxable income (0% for SSF contributors), 10% on the next Rs 5 lakh, 20% on the next Rs 10 lakh, 27% on the next Rs 15 lakh and 29% above Rs 40 lakh. Single and married people use the same bands. Try our <a href="/salary-tax-calculator/">salary tax calculator</a>.</p>' ),
			array( 'Is there an amnesty for old returns?', '<p>Yes. The Finance Act 2083 waives fees, interest and penalties for several groups of taxpayers who file and pay by the end of Poush 2083. See our <a href="/notices/tax-amnesty-poush-2083/">amnesty notice</a>.</p>' ),
		),
		'Company registration and OCR' => array(
			array( 'What documents are needed to register a private limited company?', '<p>A proposed name (with alternatives), the memorandum and articles of association, the registered office address, citizenship copies and photographs of each shareholder and director, the directors\' consent, and for a company shareholder its board resolution and registration documents. Our <a href="/downloads/">document checklist</a> lists them in full.</p>' ),
			array( 'How long does company registration take?', '<p>Registration is done online with the Office of the Company Registrar. Once the name is approved and the documents are complete and consistent, it can be quick. Most delays come from mismatched details between the application and the memorandum and articles, which we check before filing.</p>' ),
			array( 'What must a private company file with the OCR every year?', '<p>Its annual financial statements, certified by the auditor, within six months after the financial year ends, which is by the end of Poush (Companies Act 2063, section 80(2)). Changes in directors, shareholding, address or documents must also be reported during the year.</p>' ),
			array( 'Our company has not filed for several years. What now?', '<p>The missing years have to be filed and the fines under section 81 paid. We can prepare the overdue accounts and returns and bring the company up to date.</p>' ),
		),
	);
}

/**
 * Downloads: PDF files shipped in alpha-core/assets/downloads/.
 */
function alpha_core_starter_downloads() {
	return array(
		array( 'file' => 'tds-rate-chart-2083-84.pdf', 'title' => 'TDS rate chart 2083/84', 'excerpt' => 'Withholding rates for salary, rent, service fees, contracts, interest, dividends, commissions and capital gains, with the deposit deadline.', 'meta' => 'PDF, 2 pages, FY 2083/84' ),
		array( 'file' => 'tax-deadline-checklist-2083-84.pdf', 'title' => 'Tax and compliance deadline checklist 2083/84', 'excerpt' => 'Monthly, instalment and annual deadlines for VAT, TDS, advance tax, income tax returns and OCR filings, by the Nepali calendar.', 'meta' => 'PDF, 1 page, FY 2083/84' ),
		array( 'file' => 'company-registration-documents.pdf', 'title' => 'Company registration document checklist', 'excerpt' => 'Everything to collect before registering a private limited company with the Office of the Company Registrar, plus the steps that follow.', 'meta' => 'PDF, 2 pages' ),
		array( 'file' => 'ocr-annual-filing-steps.pdf', 'title' => 'OCR annual filing steps for companies', 'excerpt' => 'The year-end steps from closing the books to uploading the audited accounts, with the deadlines for private and public companies.', 'meta' => 'PDF, 1 page' ),
	);
}

/**
 * Privacy policy text.
 */
function alpha_core_privacy_html() {
	return <<<'HTML'
<p><em>Last updated: 13 December 2026</em></p>
<p>This policy explains what personal information Alpha Financial Solutions &amp; IT Services Pvt. Ltd. ("we") collects through this website, how we use it and the choices you have. We handle personal information in line with the Individual Privacy Act, 2075 of Nepal.</p>

<h2>What we collect</h2>
<ul>
<li><strong>Consultation form:</strong> your name, organization, email address, phone number, the topic you choose and your message.</li>
<li><strong>Messages you send us</strong> by email, phone, WhatsApp or Viber.</li>
<li><strong>Basic technical data</strong> that web servers record automatically, such as IP address, browser type and the pages requested, kept for security and to fix faults.</li>
</ul>
<p>We do not ask for, and you should not send through the website or by chat, passwords, full bank account or card numbers, or other sensitive financial details. We collect documents for client work separately, by agreement.</p>

<h2>How we use it</h2>
<ul>
<li>To reply to your inquiry and arrange a consultation.</li>
<li>To provide the services you engage us for, under our engagement terms.</li>
<li>To keep the website secure and working.</li>
</ul>
<p>We do not sell personal information or use it for unrelated marketing.</p>

<h2>Who can see it</h2>
<p>Form submissions are stored in the website's administration area and sent to our office email, and only our staff can see them. Our website host stores the site's data. We share information with others only when the law requires it or you ask us to.</p>

<h2>Third-party services on this website</h2>
<ul>
<li><strong>Google Maps</strong> shows our location and <strong>Google Fonts</strong> supplies the typeface. Loading them means your browser contacts Google.</li>
<li>Some photos are served from <strong>Unsplash</strong>.</li>
<li>The WhatsApp and Viber buttons open those apps. Messages you send there are covered by the policies of WhatsApp (Meta) and Viber (Rakuten).</li>
</ul>

<h2>Cookies</h2>
<p>The public pages of this website do not set advertising or tracking cookies. Cookies are used only when staff log in to manage the site. To stop spam, the consultation form briefly remembers how many messages come from each IP address (for about an hour).</p>

<h2>How long we keep it</h2>
<p>Website inquiries are kept for up to two years and then deleted, unless they lead to client work, in which case records are kept for as long as the law requires for accounting, tax and professional purposes.</p>

<h2>Your choices</h2>
<p>You can ask to see the personal information we hold about you, have it corrected, or have it deleted where we are not required to keep it. Email <a href="mailto:info.alpha76@gmail.com">info.alpha76@gmail.com</a> or call +977 986-1331823.</p>

<h2>Changes</h2>
<p>We may update this policy. The date at the top shows when it last changed.</p>
HTML;
}

/**
 * Client quotes supplied by RK on 13 December 2026 (light grammar edits only).
 * Each: name, role line, quote, show on home page.
 */
function alpha_core_starter_quotes() {
	return array(
		array( 'Jiten Khadgi', 'Director, Riya Metal and Wheelbarrow Suppliers Pvt. Ltd.', 'We have been using Alpha for our accounting and tax work, and our experience has been really good. They explain things clearly, respond on time and make complicated financial matters much easier to understand.', true ),
		array( 'Janak Bhandari', 'Director, Mount Rose Tours & Travels Pvt. Ltd.', 'Starting a company seemed complicated to me, but the team at Alpha guided us through every step. Their support made the whole registration process much easier than we expected.', true ),
		array( 'Sovit Man Gurung', 'Director, A One City Village Yatayat Pvt. Ltd.', 'We appreciate how Alpha handles our tax and compliance work. They are approachable, explain the requirements properly and help us stay organized. It is reassuring to have a team we can contact whenever we need assistance.', true ),
		array( 'Bikash Mahat', 'Director, Bikash Body Builders Udhyog Pvt. Ltd.', 'What I like most about Alpha is their professional approach. They listen to what you need, suggest practical solutions and keep you updated throughout the process. Overall, a very satisfying experience.', false ),
		array( 'Sandip Shrestha', 'Director, Kabita Agri Pvt. Ltd.', 'We approached Alpha for financial guidance and loan documentation. Their team was supportive and understood our requirements well. They helped us prepare the necessary documents and made the process much easier to manage.', false ),
		array( 'Kalpana Tamang', 'Director, Kalpana Auto Works Pvt. Ltd.', 'It is not easy to find a service provider who understands both the financial and technical sides of a business. Alpha offers a convenient combination of services, and we appreciate their willingness to support us whenever needed.', false ),
	);
}
