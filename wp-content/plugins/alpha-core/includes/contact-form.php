<?php
/**
 * Consultation / contact form.
 *
 * Shortcode: [alpha_contact_form]  (the Contact page template prints it automatically)
 *
 * Security and spam protection, without a third-party service:
 *  - WordPress nonce on every submission
 *  - Hidden honeypot field that people never fill in
 *  - Time check: forms sent faster than 4 seconds after loading are rejected
 *  - Rate limit: at most 5 submissions per hour from one IP address (stored hashed)
 *  - Every field sanitized and validated; length limits on all fields
 *  - Links in the message are limited
 * Each inquiry is saved under Inquiries in the admin and emailed to the
 * company address from Customizer > Company details.
 *
 * @package AlphaCore
 */

defined( 'ABSPATH' ) || exit;

/** Topics offered in the form. */
function alpha_core_inquiry_topics() {
	return array(
		'accounting' => __( 'Accounting & Bookkeeping', 'alpha-core' ),
		'tax'        => __( 'Taxation & Compliance', 'alpha-core' ),
		'corporate'  => __( 'Corporate & Regulatory Services', 'alpha-core' ),
		'audit'      => __( 'Internal Audit & Audit Support', 'alpha-core' ),
		'consulting' => __( 'Business Consultancy', 'alpha-core' ),
		'it'         => __( 'IT & Software Development', 'alpha-core' ),
		'other'      => __( 'Something else', 'alpha-core' ),
	);
}

add_shortcode( 'alpha_contact_form', 'alpha_core_contact_form' );

/**
 * Render the form.
 */
function alpha_core_contact_form() {
	$status = isset( $_GET['inquiry'] ) ? sanitize_key( wp_unslash( $_GET['inquiry'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification -- display only.
	$topic  = isset( $_GET['topic'] ) ? sanitize_key( wp_unslash( $_GET['topic'] ) ) : '';     // phpcs:ignore WordPress.Security.NonceVerification -- display only.
	$topics = alpha_core_inquiry_topics();

	$messages = array(
		'sent'    => array( 'ok', __( 'Thank you. Your message has been received and our team will contact you shortly.', 'alpha-core' ) ),
		'invalid' => array( 'error', __( 'Please fill in your name, a valid email or phone number, and your message.', 'alpha-core' ) ),
		'spam'    => array( 'error', __( 'Your message could not be sent. Please try again, or call us directly.', 'alpha-core' ) ),
		'limit'   => array( 'error', __( 'Too many messages have been sent from your connection. Please call or email us instead.', 'alpha-core' ) ),
	);

	ob_start();
	if ( isset( $messages[ $status ] ) ) {
		printf( '<div class="form-notice form-notice--%1$s" role="status">%2$s</div>', esc_attr( $messages[ $status ][0] ), esc_html( $messages[ $status ][1] ) );
	}
	?>
	<form class="inquiry-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
		<input type="hidden" name="action" value="alpha_inquiry">
		<input type="hidden" name="alpha_ts" value="<?php echo esc_attr( time() ); ?>">
		<?php wp_nonce_field( 'alpha_inquiry', 'alpha_inquiry_nonce' ); ?>

		<div class="field field--hp" aria-hidden="true">
			<label for="alpha_website">Website</label>
			<input type="text" id="alpha_website" name="alpha_website" tabindex="-1" autocomplete="off">
		</div>

		<div class="form-grid">
			<div class="field">
				<label for="alpha_name"><?php esc_html_e( 'Full name', 'alpha-core' ); ?> <span aria-hidden="true">*</span></label>
				<input type="text" id="alpha_name" name="alpha_name" required maxlength="100" autocomplete="name">
			</div>
			<div class="field">
				<label for="alpha_org"><?php esc_html_e( 'Organization', 'alpha-core' ); ?></label>
				<input type="text" id="alpha_org" name="alpha_org" maxlength="150" autocomplete="organization">
			</div>
			<div class="field">
				<label for="alpha_email"><?php esc_html_e( 'Email', 'alpha-core' ); ?></label>
				<input type="email" id="alpha_email" name="alpha_email" maxlength="150" autocomplete="email">
			</div>
			<div class="field">
				<label for="alpha_phone"><?php esc_html_e( 'Phone', 'alpha-core' ); ?></label>
				<input type="tel" id="alpha_phone" name="alpha_phone" maxlength="30" autocomplete="tel">
			</div>
			<div class="field field--wide">
				<label for="alpha_topic"><?php esc_html_e( 'How can we help?', 'alpha-core' ); ?></label>
				<select id="alpha_topic" name="alpha_topic">
					<option value=""><?php esc_html_e( 'Choose a service (optional)', 'alpha-core' ); ?></option>
					<?php foreach ( $topics as $key => $label ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $topic, $key ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="field field--wide">
				<label for="alpha_message"><?php esc_html_e( 'Message', 'alpha-core' ); ?> <span aria-hidden="true">*</span></label>
				<textarea id="alpha_message" name="alpha_message" rows="6" required maxlength="3000"></textarea>
			</div>
		</div>
		<p class="form-hint"><?php esc_html_e( 'Please give an email or a phone number so we can reply. Your details are used only to respond to your inquiry.', 'alpha-core' ); ?></p>
		<button type="submit" class="btn btn--navy"><?php esc_html_e( 'Send message', 'alpha-core' ); ?></button>
	</form>
	<?php
	return ob_get_clean();
}

add_action( 'admin_post_nopriv_alpha_inquiry', 'alpha_core_handle_inquiry' );
add_action( 'admin_post_alpha_inquiry', 'alpha_core_handle_inquiry' );

/**
 * Process a submission.
 */
function alpha_core_handle_inquiry() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/contact/' );
	$back = remove_query_arg( array( 'inquiry' ), $back );
	$go   = function ( $status ) use ( $back ) {
		wp_safe_redirect( add_query_arg( 'inquiry', $status, $back ) . '#inquiry' );
		exit;
	};

	// 1. Nonce.
	$nonce = isset( $_POST['alpha_inquiry_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['alpha_inquiry_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'alpha_inquiry' ) ) {
		$go( 'spam' );
	}

	// 2. Honeypot and timing.
	$hp = isset( $_POST['alpha_website'] ) ? trim( (string) wp_unslash( $_POST['alpha_website'] ) ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- only checked for emptiness.
	$ts = isset( $_POST['alpha_ts'] ) ? absint( $_POST['alpha_ts'] ) : 0;
	if ( '' !== $hp || ! $ts || ( time() - $ts ) < 4 || ( time() - $ts ) > DAY_IN_SECONDS ) {
		$go( 'spam' );
	}

	// 3. Rate limit per IP (hashed, not stored in plain text).
	$ip   = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key  = 'alpha_inq_' . substr( wp_hash( $ip ), 0, 20 );
	$hits = (int) get_transient( $key );
	if ( $hits >= 5 ) {
		$go( 'limit' );
	}

	// 4. Sanitize and validate.
	$topics  = alpha_core_inquiry_topics();
	$name    = sanitize_text_field( wp_unslash( $_POST['alpha_name'] ?? '' ) );
	$org     = sanitize_text_field( wp_unslash( $_POST['alpha_org'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['alpha_email'] ?? '' ) );
	$phone   = preg_replace( '/[^0-9+\-\s()]/', '', sanitize_text_field( wp_unslash( $_POST['alpha_phone'] ?? '' ) ) );
	$topic   = sanitize_key( wp_unslash( $_POST['alpha_topic'] ?? 'other' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['alpha_message'] ?? '' ) );

	$topic = isset( $topics[ $topic ] ) ? $topic : 'other';
	$name  = mb_substr( $name, 0, 100 );
	$org   = mb_substr( $org, 0, 150 );
	$phone = mb_substr( $phone, 0, 30 );
	$message = mb_substr( $message, 0, 3000 );

	if ( '' === $name || '' === $message || ( ! is_email( $email ) && strlen( preg_replace( '/\D/', '', $phone ) ) < 7 ) ) {
		$go( 'invalid' );
	}
	if ( preg_match_all( '#https?://#i', $message ) > 2 ) {
		$go( 'spam' );
	}

	set_transient( $key, $hits + 1, HOUR_IN_SECONDS );

	// 5. Save as an Inquiry (private post type, staff only).
	$id = wp_insert_post( array(
		'post_type'   => 'alpha_inquiry',
		'post_status' => 'private',
		/* translators: 1: name, 2: topic */
		'post_title'  => sprintf( __( '%1$s: %2$s', 'alpha-core' ), $name, $topics[ $topic ] ),
	) );
	if ( $id && ! is_wp_error( $id ) ) {
		update_post_meta( $id, '_inq_name', $name );
		update_post_meta( $id, '_inq_org', $org );
		update_post_meta( $id, '_inq_email', $email );
		update_post_meta( $id, '_inq_phone', $phone );
		update_post_meta( $id, '_inq_topic', $topic );
		update_post_meta( $id, '_inq_message', $message );
		update_post_meta( $id, '_inq_status', 'new' );
	}

	// 6. Email the office.
	$to = function_exists( 'alpha_mod' ) ? alpha_mod( 'email' ) : get_option( 'admin_email' );
	$to = is_email( $to ) ? $to : get_option( 'admin_email' );
	$body = sprintf(
		"New website inquiry\n\nName: %s\nOrganization: %s\nEmail: %s\nPhone: %s\nTopic: %s\n\nMessage:\n%s\n\nView in admin: %s",
		$name, $org, $email, $phone, $topics[ $topic ], $message, admin_url( 'post.php?post=' . (int) $id . '&action=edit' )
	);
	$headers = is_email( $email ) ? array( 'Reply-To: ' . $name . ' <' . $email . '>' ) : array();
	wp_mail( $to, sprintf( '[Website] %s', $topics[ $topic ] ), $body, $headers );

	$go( 'sent' );
}

/* ---- Inquiries in the admin -------------------------------------------- */

add_filter( 'manage_alpha_inquiry_posts_columns', function () {
	return array(
		'cb'         => '<input type="checkbox">',
		'title'      => __( 'Inquiry', 'alpha-core' ),
		'inq_contact'=> __( 'Contact', 'alpha-core' ),
		'inq_status' => __( 'Status', 'alpha-core' ),
		'date'       => __( 'Received', 'alpha-core' ),
	);
} );

add_action( 'manage_alpha_inquiry_posts_custom_column', function ( $col, $id ) {
	if ( 'inq_contact' === $col ) {
		echo esc_html( get_post_meta( $id, '_inq_email', true ) );
		$phone = get_post_meta( $id, '_inq_phone', true );
		if ( $phone ) {
			echo '<br>' . esc_html( $phone );
		}
	}
	if ( 'inq_status' === $col ) {
		$labels = alpha_core_inquiry_statuses();
		$s      = get_post_meta( $id, '_inq_status', true );
		echo esc_html( $labels[ $s ] ?? $labels['new'] );
	}
}, 10, 2 );

function alpha_core_inquiry_statuses() {
	return array( 'new' => __( 'New', 'alpha-core' ), 'progress' => __( 'In progress', 'alpha-core' ), 'closed' => __( 'Closed', 'alpha-core' ) );
}

// Read-only details + status box on the inquiry screen.
add_action( 'add_meta_boxes_alpha_inquiry', function () {
	add_meta_box( 'alpha_inquiry_view', __( 'Inquiry details', 'alpha-core' ), function ( $post ) {
		$topics = alpha_core_inquiry_topics();
		$rows   = array(
			__( 'Name', 'alpha-core' )         => get_post_meta( $post->ID, '_inq_name', true ),
			__( 'Organization', 'alpha-core' ) => get_post_meta( $post->ID, '_inq_org', true ),
			__( 'Email', 'alpha-core' )        => get_post_meta( $post->ID, '_inq_email', true ),
			__( 'Phone', 'alpha-core' )        => get_post_meta( $post->ID, '_inq_phone', true ),
			__( 'Topic', 'alpha-core' )        => $topics[ get_post_meta( $post->ID, '_inq_topic', true ) ] ?? '',
		);
		echo '<table class="form-table" role="presentation"><tbody>';
		foreach ( $rows as $label => $value ) {
			printf( '<tr><th scope="row">%s</th><td>%s</td></tr>', esc_html( $label ), esc_html( $value ) );
		}
		printf( '<tr><th scope="row">%s</th><td>%s</td></tr>', esc_html__( 'Message', 'alpha-core' ), nl2br( esc_html( get_post_meta( $post->ID, '_inq_message', true ) ) ) );
		echo '</tbody></table>';

		wp_nonce_field( 'alpha_inquiry_status', 'alpha_inquiry_status_nonce' );
		$current = get_post_meta( $post->ID, '_inq_status', true );
		echo '<p><label for="inq_status"><strong>' . esc_html__( 'Status', 'alpha-core' ) . '</strong></label> <select id="inq_status" name="inq_status">';
		foreach ( alpha_core_inquiry_statuses() as $k => $label ) {
			printf( '<option value="%s" %s>%s</option>', esc_attr( $k ), selected( $current, $k, false ), esc_html( $label ) );
		}
		echo '</select></p>';
	}, 'alpha_inquiry', 'normal', 'high' );
} );

add_action( 'save_post_alpha_inquiry', function ( $id ) {
	$nonce = isset( $_POST['alpha_inquiry_status_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['alpha_inquiry_status_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'alpha_inquiry_status' ) || ! current_user_can( 'edit_post', $id ) ) {
		return;
	}
	$s = sanitize_key( wp_unslash( $_POST['inq_status'] ?? 'new' ) );
	if ( array_key_exists( $s, alpha_core_inquiry_statuses() ) ) {
		update_post_meta( $id, '_inq_status', $s );
	}
} );

// Show the number of new inquiries in the admin menu.
add_action( 'admin_menu', function () {
	global $menu;
	$count = get_posts( array( 'post_type' => 'alpha_inquiry', 'post_status' => 'private', 'meta_key' => '_inq_status', 'meta_value' => 'new', 'fields' => 'ids', 'numberposts' => 99 ) );
	if ( ! $count || ! is_array( $menu ) ) {
		return;
	}
	foreach ( $menu as $i => $item ) {
		if ( isset( $item[2] ) && 'edit.php?post_type=alpha_inquiry' === $item[2] ) {
			$menu[ $i ][0] .= ' <span class="awaiting-mod">' . count( $count ) . '</span>'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		}
	}
}, 99 );
