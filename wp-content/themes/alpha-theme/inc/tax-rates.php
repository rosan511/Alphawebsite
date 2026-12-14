<?php
/**
 * Nepal salary tax rules used by the Salary Tax Calculator page.
 *
 * Update this one array when a new Finance Act changes the rates
 * (usually announced in Jestha and effective from Shrawan 1).
 *
 * Source for FY 2083/84: Income Tax Act 2058, Schedule 1, as amended by the
 * Finance Act 2083 (gazetted 30 Asar 2083, in force from 1 Shrawan 2083), checked
 * against the Inland Revenue Department's "tax rates for natural persons,
 * FY 2083/84" notice of 22 Shrawan 2083 (ird.gov.np). Checked 13 Dec 2026.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;

function alpha_tax_rules() {
	return apply_filters( 'alpha_tax_rules', array(
		'fy'        => '2083/84',
		'fy_note'   => 'Rates from the Finance Act 2083, in force from 1 Shrawan 2083, as published by the Inland Revenue Department.',
		// Bands of annual taxable income: upper limit (null = no limit) and rate.
		'slabs'     => array(
			array( 'upto' => 1000000, 'rate' => 0.01, 'label' => 'First Rs 10,00,000', 'sst' => true ),
			array( 'upto' => 1500000, 'rate' => 0.10, 'label' => 'Next Rs 5,00,000' ),
			array( 'upto' => 2500000, 'rate' => 0.20, 'label' => 'Next Rs 10,00,000' ),
			array( 'upto' => 4000000, 'rate' => 0.27, 'label' => 'Next Rs 15,00,000' ),
			array( 'upto' => null,    'rate' => 0.29, 'label' => 'Above Rs 40,00,000' ),
		),
		'retirement_cap'      => 500000, // Rs, and no more than one third of income.
		'retirement_fraction' => 1 / 3,
		'ssf_employee'        => 0.11,   // Share of basic salary.
		'ssf_employer'        => 0.20,
		'life_cap'            => 40000,
		'health_cap'          => 20000,
		'house_cap'           => 10000,  // Raised from Rs 5,000 by the Finance Act 2083.
		'tuition_rate'        => 0.25,   // New in 2083/84: 25% of children's tuition fees paid to a resident school/college...
		'tuition_cap'         => 25000,  // ...up to Rs 25,000 a year.
		'female_rebate'       => 0.10,   // Of tax payable, when salary is the only income.
		'remote'              => array(
			'0'     => 'Not in a remote area',
			'50000' => 'Category A (Ka): Rs 50,000',
			'40000' => 'Category B (Kha): Rs 40,000',
			'30000' => 'Category C (Ga): Rs 30,000',
			'20000' => 'Category D (Gha): Rs 20,000',
			'10000' => 'Category E (Nga): Rs 10,000',
		),
	) );
}
