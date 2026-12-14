<?php
/**
 * Simple, dependency-free custom fields.
 *
 * Fields are declared once in alpha_core_field_groups(); the same code draws
 * the boxes and saves them with a nonce, capability check and per-type
 * sanitizing. (A richer admin experience is planned for Phase 6.)
 *
 * @package AlphaCore
 */

defined( 'ABSPATH' ) || exit;

/**
 * Field groups. type: text | textarea | url | checkbox | select | number
 */
function alpha_core_field_groups() {
	$icons = array( 'audit', 'consult', 'ledger', 'tax', 'corporate', 'code', 'shield', 'briefcase', 'building', 'cpu', 'bulb', 'users' );

	$groups = array(
		'alpha_service_details' => array(
			'title'   => __( 'Service settings', 'alpha-core' ),
			'screens' => array( 'alpha_service' ),
			'fields'  => array(
				'_alpha_show_home'  => array( 'label' => __( 'Show on homepage (max 4)', 'alpha-core' ), 'type' => 'checkbox' ),
				'_alpha_featured'   => array( 'label' => __( 'Feature as a large card on the homepage', 'alpha-core' ), 'type' => 'checkbox' ),
				'_alpha_icon'       => array( 'label' => __( 'Icon', 'alpha-core' ), 'type' => 'select', 'options' => array_combine( $icons, $icons ) ),
				'_alpha_home_title' => array( 'label' => __( 'Homepage title (optional, if different from the page title)', 'alpha-core' ), 'type' => 'text' ),
				'_alpha_highlights' => array( 'label' => __( 'Key points (one per line, shown on featured homepage cards)', 'alpha-core' ), 'type' => 'textarea' ),
			),
		),
		'alpha_service_page' => array(
			'title'   => __( 'Service page sections', 'alpha-core' ),
			'screens' => array( 'alpha_service' ),
			'help'    => __( 'One item per line. For services, uses and questions write: Title | Description. Leave a box empty to hide that section.', 'alpha-core' ),
			'fields'  => array(
				'_alpha_offerings'    => array( 'label' => __( 'What we offer (Title | Description)', 'alpha-core' ), 'type' => 'textarea', 'rows' => 8 ),
				'_alpha_benefits'     => array( 'label' => __( 'Benefits (one per line)', 'alpha-core' ), 'type' => 'textarea', 'rows' => 6 ),
				'_alpha_applications' => array( 'label' => __( 'Who it helps (Title | Description)', 'alpha-core' ), 'type' => 'textarea', 'rows' => 6 ),
				'_alpha_faqs'         => array( 'label' => __( 'Frequently asked questions (Question | Answer)', 'alpha-core' ), 'type' => 'textarea', 'rows' => 8 ),
			),
		),
		'alpha_notice_details' => array(
			'title'   => __( 'Notice details', 'alpha-core' ),
			'screens' => array( 'alpha_notice' ),
			'fields'  => array(
				'_alpha_notice_important' => array( 'label' => __( 'Mark as important', 'alpha-core' ), 'type' => 'checkbox' ),
				'_alpha_notice_file'      => array( 'label' => __( 'Attachment link (upload a PDF in Media, then paste its URL)', 'alpha-core' ), 'type' => 'url' ),
			),
		),
		'alpha_project_details' => array(
			'title'   => __( 'Project details', 'alpha-core' ),
			'screens' => array( 'alpha_project' ),
			'fields'  => array(
				'_alpha_client'     => array( 'label' => __( 'Client or client type (can be anonymous)', 'alpha-core' ), 'type' => 'text' ),
				'_alpha_technology' => array( 'label' => __( 'Technology used', 'alpha-core' ), 'type' => 'text' ),
				'_alpha_year'       => array( 'label' => __( 'Year completed', 'alpha-core' ), 'type' => 'number' ),
				'_alpha_link'       => array( 'label' => __( 'Live link (optional)', 'alpha-core' ), 'type' => 'url' ),
				'_alpha_image_url'  => array( 'label' => __( 'Image address from the old website (used only until a Featured image is set)', 'alpha-core' ), 'type' => 'url' ),
				'_alpha_placeholder' => array( 'label' => __( 'Details still to be supplied (shows a reminder tag to logged-in staff)', 'alpha-core' ), 'type' => 'checkbox' ),
			),
		),
		'alpha_team_details' => array(
			'title'   => __( 'Team member details', 'alpha-core' ),
			'screens' => array( 'alpha_team' ),
			'fields'  => array(
				'_alpha_role'          => array( 'label' => __( 'Position', 'alpha-core' ), 'type' => 'text' ),
				'_alpha_qualification' => array( 'label' => __( 'Qualifications (only as approved by the person)', 'alpha-core' ), 'type' => 'text' ),
				'_alpha_image_url'     => array( 'label' => __( 'Photo address from the old website (used only until a Featured image is set)', 'alpha-core' ), 'type' => 'url' ),
				'_alpha_linkedin'      => array( 'label' => __( 'LinkedIn URL', 'alpha-core' ), 'type' => 'url' ),
			),
		),
		'alpha_testimonial_details' => array(
			'title'   => __( 'About the client', 'alpha-core' ),
			'screens' => array( 'alpha_testimonial' ),
			'help'    => __( 'Write the client\'s name as the title and their words in the main box. Only publish quotes the client agreed to share. Do not add registration, PAN or VAT numbers.', 'alpha-core' ),
			'fields'  => array(
				'_alpha_author_role' => array( 'label' => __( 'Position or type of business (optional, e.g. "Owner, trading firm, Kathmandu")', 'alpha-core' ), 'type' => 'text' ),
				'_alpha_show_home'   => array( 'label' => __( 'Show on the homepage (the latest 3 ticked quotes are shown)', 'alpha-core' ), 'type' => 'checkbox' ),
			),
		),
		'alpha_download_details' => array(
			'title'   => __( 'File', 'alpha-core' ),
			'screens' => array( 'alpha_download' ),
			'help'    => __( 'Upload the PDF in Media > Add New, copy its "File URL" and paste it here. The short description goes in the Excerpt box.', 'alpha-core' ),
			'fields'  => array(
				'_alpha_file_url'  => array( 'label' => __( 'File address (URL)', 'alpha-core' ), 'type' => 'url' ),
				'_alpha_file_meta' => array( 'label' => __( 'File details shown next to the link (e.g. "PDF, 2 pages, FY 2083/84")', 'alpha-core' ), 'type' => 'text' ),
			),
		),
		'alpha_seo' => array(
			'title'   => __( 'SEO (search results and social sharing)', 'alpha-core' ),
			'screens' => array( 'page', 'post', 'alpha_service', 'alpha_project', 'alpha_notice' ),
			'context' => 'normal',
			'fields'  => array(
				'_alpha_seo_title'       => array( 'label' => __( 'SEO title (about 60 characters). Leave blank to use the page title.', 'alpha-core' ), 'type' => 'text' ),
				'_alpha_seo_description' => array( 'label' => __( 'Meta description (about 155 characters)', 'alpha-core' ), 'type' => 'textarea' ),
				'_alpha_seo_noindex'     => array( 'label' => __( 'Hide this page from search engines', 'alpha-core' ), 'type' => 'checkbox' ),
			),
		),
	);

	return apply_filters( 'alpha_core_field_groups', $groups );
}

add_action( 'add_meta_boxes', function () {
	foreach ( alpha_core_field_groups() as $id => $group ) {
		add_meta_box( $id, $group['title'], 'alpha_core_render_box', $group['screens'], isset( $group['context'] ) ? $group['context'] : 'normal', 'default', array( 'group' => $id ) );
	}
} );

/**
 * Draw a field group.
 */
function alpha_core_render_box( $post, $box ) {
	$group_id = $box['args']['group'];
	$groups   = alpha_core_field_groups();
	$group    = $groups[ $group_id ];

	wp_nonce_field( 'alpha_core_save_' . $group_id, $group_id . '_nonce' );
	if ( ! empty( $group['help'] ) ) {
		echo '<p class="description">' . esc_html( $group['help'] ) . '</p>';
	}
	echo '<table class="form-table" role="presentation"><tbody>';

	foreach ( $group['fields'] as $key => $field ) {
		$value = get_post_meta( $post->ID, $key, true );
		$id    = esc_attr( ltrim( $key, '_' ) );
		echo '<tr><th scope="row"><label for="' . $id . '">' . esc_html( $field['label'] ) . '</label></th><td>';

		switch ( $field['type'] ) {
			case 'textarea':
				printf( '<textarea class="large-text" rows="%3$d" id="%1$s" name="%1$s">%2$s</textarea>', $id, esc_textarea( $value ), isset( $field['rows'] ) ? (int) $field['rows'] : 4 );
				break;
			case 'checkbox':
				printf( '<input type="checkbox" id="%1$s" name="%1$s" value="1" %2$s>', $id, checked( $value, '1', false ) );
				break;
			case 'select':
				printf( '<select id="%1$s" name="%1$s">', $id );
				foreach ( $field['options'] as $opt_value => $opt_label ) {
					printf( '<option value="%s" %s>%s</option>', esc_attr( $opt_value ), selected( $value, $opt_value, false ), esc_html( $opt_label ) );
				}
				echo '</select>';
				break;
			case 'number':
				printf( '<input type="number" class="small-text" id="%1$s" name="%1$s" value="%2$s">', $id, esc_attr( $value ) );
				break;
			default:
				printf( '<input type="%3$s" class="regular-text" id="%1$s" name="%1$s" value="%2$s">', $id, esc_attr( $value ), 'url' === $field['type'] ? 'url' : 'text' );
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
}

/**
 * Save all field groups for a post, with nonce + capability checks.
 */
add_action( 'save_post', function ( $post_id, $post ) {
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( alpha_core_field_groups() as $group_id => $group ) {
		if ( ! in_array( $post->post_type, $group['screens'], true ) ) {
			continue;
		}
		$nonce = isset( $_POST[ $group_id . '_nonce' ] ) ? sanitize_text_field( wp_unslash( $_POST[ $group_id . '_nonce' ] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, 'alpha_core_save_' . $group_id ) ) {
			continue;
		}

		foreach ( $group['fields'] as $key => $field ) {
			$name = ltrim( $key, '_' );
			$raw  = isset( $_POST[ $name ] ) ? wp_unslash( $_POST[ $name ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- sanitized below.

			switch ( $field['type'] ) {
				case 'textarea':
					$clean = sanitize_textarea_field( $raw );
					break;
				case 'checkbox':
					$clean = $raw ? '1' : '';
					break;
				case 'url':
					$clean = esc_url_raw( $raw );
					break;
				case 'number':
					$clean = '' === $raw ? '' : (string) absint( $raw );
					break;
				case 'select':
					$clean = array_key_exists( $raw, $field['options'] ) ? $raw : '';
					break;
				default:
					$clean = sanitize_text_field( $raw );
			}

			if ( '' === $clean ) {
				delete_post_meta( $post_id, $key );
			} else {
				update_post_meta( $post_id, $key, $clean );
			}
		}
	}
}, 10, 2 );
