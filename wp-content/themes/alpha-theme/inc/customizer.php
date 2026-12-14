<?php
/**
 * Customizer: company details and homepage copy.
 *
 * Non-technical staff edit these in Appearance > Customize with a live
 * preview. Every field is sanitized on save. Only users with the
 * "edit_theme_options" capability (Administrators by default) can open it.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;

add_action( 'customize_register', function ( WP_Customize_Manager $wp_customize ) {

	$wp_customize->add_panel( 'alpha_panel', array(
		'title'    => __( 'Alpha website settings', 'alpha' ),
		'priority' => 20,
	) );

	// ---- Company details --------------------------------------------------
	$wp_customize->add_section( 'alpha_company', array(
		'title' => __( 'Company details', 'alpha' ),
		'panel' => 'alpha_panel',
		'description' => __( 'Used in the header, footer, contact blocks and search-engine data.', 'alpha' ),
	) );

	$company = array(
		'company_name'    => array( __( 'Legal company name', 'alpha' ), 'text' ),
		'company_short'   => array( __( 'Short name (logo text)', 'alpha' ), 'text' ),
		'company_tagline' => array( __( 'Tagline under logo text', 'alpha' ), 'text' ),
		'company_name_np' => array( __( 'Company name in Nepali', 'alpha' ), 'text' ),
		'pan'             => array( __( 'PAN / VAT number (optional, shown in footer)', 'alpha' ), 'text' ),
		'phone'           => array( __( 'Phone', 'alpha' ), 'text' ),
		'whatsapp'        => array( __( 'WhatsApp number (country code + number, digits only, e.g. 9779861331823)', 'alpha' ), 'text' ),
		'viber'           => array( __( 'Viber number (country code + number, digits only)', 'alpha' ), 'text' ),
		'chat_float'      => array( __( 'Show the floating WhatsApp / Viber button on every page', 'alpha' ), 'checkbox' ),
		'email'           => array( __( 'Email', 'alpha' ), 'email' ),
		'address'         => array( __( 'Address', 'alpha' ), 'textarea' ),
		'hours'           => array( __( 'Office hours', 'alpha' ), 'text' ),
		'hours_schema'    => array( __( 'Office hours for search engines (e.g. Su-Fr 09:00-18:00)', 'alpha' ), 'text' ),
		'onsite'          => array( __( 'Onsite consultation note (shown with office hours)', 'alpha' ), 'text' ),
		'logo_url'        => array( __( 'Logo address (used only until a logo is uploaded in Site Identity)', 'alpha' ), 'url' ),
		'established'     => array( __( 'Established (shown in footer)', 'alpha' ), 'text' ),
		'facebook'        => array( __( 'Facebook page URL', 'alpha' ), 'url' ),
		'linkedin'        => array( __( 'LinkedIn page URL', 'alpha' ), 'url' ),
		'map_url'         => array( __( 'Google Maps link', 'alpha' ), 'url' ),
		'map_embed'       => array( __( 'Google Maps embed URL (Share > Embed a map > copy the src link)', 'alpha' ), 'url' ),
	);
	alpha_customizer_fields( $wp_customize, 'alpha_company', $company, alpha_company_defaults() );

	// ---- Homepage sections -----------------------------------------------
	$d = alpha_home_defaults();

	$sections = array(
		'alpha_home_hero' => array(
			__( 'Homepage: Hero', 'alpha' ),
			array(
				'hero_label'     => array( __( 'Small label above headline', 'alpha' ), 'text' ),
				'hero_title'     => array( __( 'Headline', 'alpha' ), 'textarea' ),
				'hero_text'      => array( __( 'Supporting text', 'alpha' ), 'textarea' ),
				'hero_btn1_text' => array( __( 'Main button text', 'alpha' ), 'text' ),
				'hero_btn1_url'  => array( __( 'Main button link', 'alpha' ), 'link' ),
				'hero_btn2_text' => array( __( 'Second button text', 'alpha' ), 'text' ),
				'hero_btn2_url'  => array( __( 'Second button link', 'alpha' ), 'link' ),
				'hero_image'     => array( __( 'Main photo (office or team, landscape). Upload one to replace the stock photo.', 'alpha' ), 'image' ),
				'hero_image_url' => array( __( 'Stock photo address, used until a main photo is uploaded above', 'alpha' ), 'url' ),
				'hero_caption'   => array( __( 'Caption under your uploaded photo', 'alpha' ), 'text' ),
			),
		),
		'alpha_home_about' => array(
			__( 'Homepage: About', 'alpha' ),
			array(
				'about_label'       => array( __( 'Small label', 'alpha' ), 'text' ),
				'about_title'       => array( __( 'Heading', 'alpha' ), 'textarea' ),
				'about_text'        => array( __( 'Introduction (blank line = new paragraph)', 'alpha' ), 'textarea' ),
				'about_vision'      => array( __( 'Vision', 'alpha' ), 'textarea' ),
				'about_mission'     => array( __( 'Mission', 'alpha' ), 'textarea' ),
				'about_points'      => array( __( 'Commitments (one per line)', 'alpha' ), 'textarea' ),
				'about_image'       => array( __( 'Photo on the About page. Upload one to replace the stock photo.', 'alpha' ), 'image' ),
				'about_image_url'   => array( __( 'Stock photo address, used until a photo is uploaded above', 'alpha' ), 'url' ),
			),
		),
		'alpha_home_calendar' => array(
			__( 'Homepage: Compliance dates', 'alpha' ),
			array(
				'calendar_title' => array( __( 'Heading', 'alpha' ), 'text' ),
				'calendar_text'  => array( __( 'Intro', 'alpha' ), 'textarea' ),
				'calendar'       => array( __( 'Dates (one per line: When | What is due | Who it applies to)', 'alpha' ), 'textarea' ),
			),
		),
		'alpha_home_headings' => array(
			__( 'Homepage: Section headings', 'alpha' ),
			array(
				'services_title'   => array( __( 'Services heading', 'alpha' ), 'text' ),
				'services_text'    => array( __( 'Services intro', 'alpha' ), 'textarea' ),
				'why_title'        => array( __( 'Why choose us heading', 'alpha' ), 'text' ),
				'why_text'         => array( __( 'Why choose us intro', 'alpha' ), 'textarea' ),
				'industries_title' => array( __( 'Industries heading', 'alpha' ), 'text' ),
				'industries_text'  => array( __( 'Industries intro', 'alpha' ), 'textarea' ),
				'team_image'       => array( __( 'Photo beside "Who we work with" (portrait). Upload one to replace the stock photo.', 'alpha' ), 'image' ),
				'team_image_url'   => array( __( 'Stock photo address, used until a photo is uploaded above', 'alpha' ), 'url' ),
				'quotes_title'     => array( __( 'Client quotes heading', 'alpha' ), 'text' ),
				'quotes_text'      => array( __( 'Client quotes intro', 'alpha' ), 'textarea' ),
				'approach_title'   => array( __( 'Approach heading', 'alpha' ), 'text' ),
				'approach_text'    => array( __( 'Approach intro', 'alpha' ), 'textarea' ),
				'projects_title'   => array( __( 'Projects heading', 'alpha' ), 'text' ),
				'projects_text'    => array( __( 'Projects intro', 'alpha' ), 'textarea' ),
				'insights_title'   => array( __( 'Insights heading', 'alpha' ), 'text' ),
				'insights_text'    => array( __( 'Insights intro', 'alpha' ), 'textarea' ),
			),
		),
		'alpha_prices' => array(
			__( 'Prices', 'alpha' ),
			array(
				'price_show'  => array( __( 'Show the price note (homepage, Accounting, Taxation and FAQ pages)', 'alpha' ), 'checkbox' ),
				'price_title' => array( __( 'Price line (keep the * if there is a footnote)', 'alpha' ), 'text' ),
				'price_text'  => array( __( 'One-line description', 'alpha' ), 'textarea' ),
				'price_note'  => array( __( 'Footnote (starts with *)', 'alpha' ), 'textarea' ),
			),
		),
		'alpha_popup' => array(
			__( 'Popup notice', 'alpha' ),
			array(
				'popup_show'      => array( __( 'Show the popup when someone opens the website', 'alpha' ), 'checkbox' ),
				'popup_every'     => array( __( 'Show it on every page load (leave unticked to show it once per visit)', 'alpha' ), 'checkbox' ),
				'popup_label'     => array( __( 'Small label above the heading (e.g. Notice, Offer). Optional.', 'alpha' ), 'text' ),
				'popup_title'     => array( __( 'Heading', 'alpha' ), 'text' ),
				'popup_text'      => array( __( 'Text (blank line = new paragraph)', 'alpha' ), 'textarea' ),
				'popup_image'     => array( __( 'Image or poster (optional). Landscape works best; a tall poster is shown in full.', 'alpha' ), 'image' ),
				'popup_btn_text'  => array( __( 'Button text (optional)', 'alpha' ), 'text' ),
				'popup_btn_url'   => array( __( 'Button link', 'alpha' ), 'link' ),
				'popup_start'     => array( __( 'Start showing on (optional, leave blank to start now)', 'alpha' ), 'date' ),
				'popup_end'       => array( __( 'Stop showing after (optional, leave blank to keep it on)', 'alpha' ), 'date' ),
			),
		),
		'alpha_home_cta' => array(
			__( 'Homepage: Consultation banner', 'alpha' ),
			array(
				'cta_title'    => array( __( 'Heading', 'alpha' ), 'text' ),
				'cta_text'     => array( __( 'Text', 'alpha' ), 'textarea' ),
				'cta_btn_text' => array( __( 'Button text', 'alpha' ), 'text' ),
				'cta_btn_url'  => array( __( 'Button link', 'alpha' ), 'link' ),
			),
		),
	);

	foreach ( $sections as $id => $section ) {
		$wp_customize->add_section( $id, array( 'title' => $section[0], 'panel' => 'alpha_panel' ) );
		alpha_customizer_fields( $wp_customize, $id, $section[1], $d );
	}
} );

/**
 * Register settings + controls for a list of fields.
 */
function alpha_customizer_fields( WP_Customize_Manager $wp_customize, $section, array $fields, array $defaults ) {
	$sanitizers = array(
		'text'     => 'sanitize_text_field',
		'textarea' => 'sanitize_textarea_field',
		'email'    => 'sanitize_email',
		'url'      => 'esc_url_raw',
		'link'     => 'alpha_sanitize_link',
		'image'    => 'absint',
		'checkbox' => 'alpha_sanitize_checkbox',
		'date'     => 'alpha_sanitize_date',
	);

	foreach ( $fields as $key => $field ) {
		list( $label, $type ) = $field;
		$setting = 'alpha_' . $key;

		$wp_customize->add_setting( $setting, array(
			'default'           => isset( $defaults[ $key ] ) ? $defaults[ $key ] : '',
			'sanitize_callback' => $sanitizers[ $type ],
			'capability'        => 'edit_theme_options',
			'transport'         => 'refresh',
		) );

		if ( 'checkbox' === $type ) {
			$wp_customize->add_control( $setting, array(
				'label'   => $label,
				'section' => $section,
				'type'    => 'checkbox',
			) );
			continue;
		}

		if ( 'image' === $type ) {
			$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, $setting, array(
				'label'     => $label,
				'section'   => $section,
				'mime_type' => 'image',
			) ) );
			continue;
		}

		$wp_customize->add_control( $setting, array(
			'label'   => $label,
			'section' => $section,
			'type'    => 'link' === $type ? 'text' : $type,
			'description' => 'link' === $type ? __( 'A page path such as /contact/, a section such as #services, or a full URL.', 'alpha' ) : '',
		) );
	}
}

/** Dates are stored as YYYY-MM-DD, or empty. */
function alpha_sanitize_date( $value ) {
	$value = trim( (string) $value );
	return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ? $value : '';
}

/**
 * Checkboxes are stored as '1' or '0' (never empty, so an unticked box is not
 * mistaken for "use the default").
 */
function alpha_sanitize_checkbox( $value ) {
	return ( $value && '0' !== $value ) ? '1' : '0';
}

/**
 * Allow "#anchor", "/relative/path" or full URLs.
 */
function alpha_sanitize_link( $value ) {
	$value = trim( (string) $value );
	if ( preg_match( '/^#[A-Za-z0-9\-_]+$/', $value ) ) {
		return $value;
	}
	if ( 0 === strpos( $value, '/' ) ) {
		return '/' . ltrim( sanitize_text_field( $value ), '/' );
	}
	return esc_url_raw( $value );
}
