<?php
/**
 * "Where your pay goes" bar, filled in by tax-calculator.js.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="paybar">
	<div class="paybar__track" aria-hidden="true">
		<span class="paybar__seg paybar__seg--take" data-bar="take"></span>
		<span class="paybar__seg paybar__seg--fund" data-bar="fund"></span>
		<span class="paybar__seg paybar__seg--tax" data-bar="tax"></span>
	</div>
	<ul class="paybar__key">
		<li><i class="paybar__dot paybar__dot--take"></i><?php esc_html_e( 'You take home', 'alpha' ); ?> <b data-out="takehome">Rs 0</b></li>
		<li><i class="paybar__dot paybar__dot--fund"></i><?php esc_html_e( 'Your fund savings', 'alpha' ); ?> <b data-out="own">Rs 0</b></li>
		<li><i class="paybar__dot paybar__dot--tax"></i><?php esc_html_e( 'Tax (TDS)', 'alpha' ); ?> <b data-out="tds">Rs 0</b></li>
	</ul>
</div>
