<?php
/**
 * Template helpers.
 *
 * @package Alpha
 */

defined( 'ABSPATH' ) || exit;

/**
 * Read a Customizer setting, falling back to the default copy.
 *
 * @param string $key Setting key (without the "alpha_" prefix).
 * @return mixed
 */
function alpha_mod( $key ) {
	static $defaults = null;
	if ( null === $defaults ) {
		$defaults = array_merge( alpha_company_defaults(), alpha_home_defaults() );
	}
	$default = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	$value   = get_theme_mod( 'alpha_' . $key, $default );
	return ( '' === $value || null === $value ) ? $default : $value;
}

/**
 * Like alpha_mod(), but a field the admin has saved as empty stays empty
 * (used for optional fields such as the popup's image, label and dates).
 */
function alpha_mod_raw( $key ) {
	$defaults = array_merge( alpha_company_defaults(), alpha_home_defaults() );
	$value    = get_theme_mod( 'alpha_' . $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
	return null === $value ? '' : (string) $value;
}

/**
 * Turn a relative link from settings ("/contact/", "#services") into a full URL.
 */
function alpha_link( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return '';
	}
	if ( 0 === strpos( $url, '#' ) ) {
		return is_front_page() ? $url : home_url( '/' . $url );
	}
	if ( 0 === strpos( $url, '/' ) ) {
		return home_url( $url );
	}
	return $url;
}

/** Escaped paragraphs from a plain-text setting. */
function alpha_paragraphs( $text ) {
	return wpautop( esc_html( $text ) );
}

/** Non-empty lines from a textarea setting. */
function alpha_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', explode( "\n", (string) $text ) ) ) );
}

/** Phone number for tel: links. */
function alpha_tel( $phone ) {
	return preg_replace( '/[^0-9+]/', '', (string) $phone );
}

/** Small "replace before launch" tag, visible only to logged-in editors and in previews. */
function alpha_show_placeholders() {
	return current_user_can( 'edit_posts' ) || apply_filters( 'alpha_show_placeholders', false );
}

function alpha_placeholder_note( $text = '' ) {
	if ( ! alpha_show_placeholders() ) {
		return '';
	}
	$text = $text ? $text : __( 'Placeholder: replace before launch', 'alpha' );
	return '<span class="placeholder-note">' . esc_html( $text ) . '</span>';
}

/**
 * Site brand: uploaded logo, or the text mark until the real logo is uploaded.
 */
function alpha_brand( $context = 'header' ) {
	if ( 'header' === $context && has_custom_logo() ) {
		return get_custom_logo();
	}
	if ( 'header' === $context && alpha_mod( 'logo_url' ) ) {
		return sprintf(
			'<a class="brand brand--logo" href="%1$s" rel="home"><img src="%2$s" alt="%3$s" height="52" decoding="async"></a>',
			esc_url( home_url( '/' ) ),
			esc_url( alpha_mod( 'logo_url' ) ),
			esc_attr( alpha_mod( 'company_name' ) )
		);
	}
	// Text wordmark, used until the real logo is uploaded in Customizer > Site Identity.
	return sprintf(
		'<a class="brand" href="%1$s" rel="home"><span class="brand__en">%2$s</span><span class="brand__np" lang="ne">%3$s</span></a>',
		esc_url( home_url( '/' ) ),
		esc_html( alpha_mod( 'company_name' ) ),
		esc_html( alpha_mod( 'company_name_np' ) )
	);
}

/**
 * Homepage services: "Service" posts marked "Show on homepage", else defaults.
 *
 * @return array[] Each: title, icon, url, featured, excerpt, points.
 */
function alpha_get_home_services() {
	if ( post_type_exists( 'alpha_service' ) ) {
		$q = new WP_Query( array(
			'post_type'      => 'alpha_service',
			'posts_per_page' => 4,
			'meta_key'       => '_alpha_show_home',
			'meta_value'     => '1',
			'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
			'no_found_rows'  => true,
		) );
		if ( $q->have_posts() ) {
			$items = array();
			foreach ( $q->posts as $p ) {
				$items[] = array(
					'title'    => get_post_meta( $p->ID, '_alpha_home_title', true ) ?: alpha_plain( get_the_title( $p ) ),
					'icon'     => get_post_meta( $p->ID, '_alpha_icon', true ) ?: 'check',
					'url'      => get_permalink( $p ),
					'featured' => (bool) get_post_meta( $p->ID, '_alpha_featured', true ),
					'excerpt'  => alpha_plain( get_the_excerpt( $p ) ),
					'points'   => alpha_lines( get_post_meta( $p->ID, '_alpha_highlights', true ) ),
				);
			}
			return $items;
		}
	}
	return alpha_default_services();
}

/**
 * Homepage projects: latest "Project" posts, else the projects from the current site.
 */
function alpha_get_home_projects() {
	if ( post_type_exists( 'alpha_project' ) ) {
		$q = new WP_Query( array(
			'post_type'      => 'alpha_project',
			'posts_per_page' => 3,
			'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
			'no_found_rows'  => true,
		) );
		if ( $q->have_posts() ) {
			$items = array();
			foreach ( $q->posts as $p ) {
				$terms   = get_the_terms( $p, 'alpha_project_type' );
				$items[] = array(
					'title'   => alpha_plain( get_the_title( $p ) ),
					'cat'     => ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '',
					'excerpt' => alpha_plain( get_the_excerpt( $p ) ),
					'url'     => get_permalink( $p ),
					'image'   => alpha_post_image( $p, 'alpha-card' ),
					'placeholder' => (bool) get_post_meta( $p->ID, '_alpha_placeholder', true ),
				);
			}
			return $items;
		}
	}
	return alpha_default_projects();
}

/**
 * Homepage insights: latest blog posts, else sample topics.
 */
function alpha_get_home_insights() {
	$q = new WP_Query( array(
		'post_type'           => 'post',
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	) );
	if ( $q->have_posts() ) {
		$items = array();
		foreach ( $q->posts as $p ) {
			$cats    = get_the_category( $p->ID );
			$items[] = array(
				'title'   => alpha_plain( get_the_title( $p ) ),
				'cat'     => $cats ? $cats[0]->name : '',
				'excerpt' => alpha_plain( get_the_excerpt( $p ) ),
				'url'     => get_permalink( $p ),
				'date'    => get_the_date( '', $p ),
				'iso'     => get_the_date( 'c', $p ),
			);
		}
		return $items;
	}
	return alpha_default_insights();
}

/**
 * Decode entities added by WordPress formatting so values can be escaped once with esc_html().
 */
function alpha_plain( $text ) {
	return html_entity_decode( wp_strip_all_tags( (string) $text ), ENT_QUOTES, 'UTF-8' );
}

/**
 * Editorial section header: a full-width rule with the section name,
 * then the heading (left) and intro (right).
 *
 * @param array $a kicker, title, text, id, link_url, link_text.
 */
function alpha_section_head( array $a ) {
	$a = wp_parse_args( $a, array( 'kicker' => '', 'title' => '', 'text' => '', 'id' => '', 'link_url' => '', 'link_text' => '', 'class' => '' ) );
	?>
	<header class="sec-head <?php echo esc_attr( $a['class'] ); ?>">
		<h2 id="<?php echo esc_attr( $a['id'] ); ?>"><?php echo esc_html( $a['title'] ); ?></h2>
		<?php if ( $a['link_url'] ) : ?>
			<a class="sec-head__link" href="<?php echo esc_url( alpha_link( $a['link_url'] ) ); ?>"><?php echo esc_html( $a['link_text'] ); ?></a>
		<?php endif; ?>
		<?php if ( $a['text'] ) : ?><p class="sec-head__text"><?php echo esc_html( $a['text'] ); ?></p><?php endif; ?>
	</header>
	<?php
}

/**
 * Parse "Title | Description" lines from a textarea field.
 *
 * @return array[] Each: title, text.
 */
function alpha_pairs( $text ) {
	$out = array();
	foreach ( alpha_lines( $text ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		$out[] = array( 'title' => $parts[0], 'text' => isset( $parts[1] ) ? $parts[1] : '' );
	}
	return $out;
}

/**
 * Split out a "[PLACEHOLDER: ...]" note from a text so it can be shown as a tag.
 *
 * @return array { text, note }
 */
function alpha_split_placeholder( $text ) {
	if ( preg_match( '/\s*\[PLACEHOLDER:?\s*([^\]]*)\]\s*/', $text, $m ) ) {
		return array( 'text' => trim( str_replace( $m[0], ' ', $text ) ), 'note' => $m[1] ? 'Placeholder: ' . $m[1] : '' );
	}
	return array( 'text' => $text, 'note' => '' );
}

/** Echo text, turning any [PLACEHOLDER] note into an editor-only tag. */
function alpha_text_with_note( $text ) {
	$s = alpha_split_placeholder( $text );
	echo esc_html( $s['text'] );
	if ( $s['note'] ) {
		echo ' ' . alpha_placeholder_note( $s['note'] ); // Escaped inside.
	}
}

/** Contact form topic for a service slug (pre-selects the form). */
function alpha_topic_for_service( $slug ) {
	$map = array(
		'internal-audit'               => 'audit',
		'business-consultancy'          => 'consulting',
		'accounting-bookkeeping'        => 'accounting',
		'taxation-compliance'           => 'tax',
		'corporate-regulatory-services' => 'corporate',
		'it-software-development'       => 'it',
	);
	return isset( $map[ $slug ] ) ? $map[ $slug ] : 'other';
}

/** Contact page link with a pre-selected topic. */
function alpha_contact_url( $topic = '' ) {
	$url = home_url( '/contact/' );
	if ( $topic ) {
		$url = add_query_arg( 'topic', $topic, $url );
	}
	return $url . '#inquiry';
}

/**
 * Page header used on inner pages.
 *
 * @param array $a title, intro, crumbs (label => url, last one has no url), actions (bool).
 */
function alpha_page_header( array $a ) {
	get_template_part( 'template-parts/components/page-header', null, $a );
}

/** Initials for a team member without a photo. */
function alpha_initials( $name ) {
	$parts = preg_split( '/\s+/', trim( $name ) );
	$first = mb_substr( $parts[0], 0, 1 );
	$last  = count( $parts ) > 1 ? mb_substr( end( $parts ), 0, 1 ) : '';
	return mb_strtoupper( $first . $last );
}

/** URL of the Insights (posts) page. */
function alpha_insights_url() {
	$id = (int) get_option( 'page_for_posts' );
	return $id ? get_permalink( $id ) : home_url( '/insights/' );
}

/**
 * Photo slot: shows the chosen image, or a clearly marked empty frame that
 * tells staff which photo to add (visitors see a plain tinted panel).
 *
 * @param int    $image_id Attachment ID.
 * @param string $size     Image size.
 * @param string $hint     What photo belongs here.
 * @param string $class    Extra class.
 */
function alpha_photo( $image_id, $size, $hint, $class = '' ) {
	if ( ! $image_id && ! alpha_show_placeholders() ) {
		return; // Visitors never see an empty frame; the layout closes up.
	}
	echo '<figure class="photo ' . esc_attr( $class ) . ( $image_id ? '' : ' photo--empty' ) . '">';
	if ( $image_id ) {
		echo wp_get_attachment_image( $image_id, $size, false, array( 'loading' => 'lazy' ) );
	} else {
		echo alpha_placeholder_note( $hint ); // Escaped inside.
	}
	echo '</figure>';
}

/**
 * Image for a team member or project: the Featured image if set, otherwise the
 * image address carried over from the old website. Returns '' when neither exists.
 */
function alpha_post_image( $post, $size = 'alpha-card', $attr = array() ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return '';
	}
	$attr = wp_parse_args( $attr, array( 'loading' => 'lazy', 'alt' => alpha_plain( get_the_title( $post ) ) ) );
	if ( has_post_thumbnail( $post ) ) {
		return get_the_post_thumbnail( $post, $size, $attr );
	}
	$url = get_post_meta( $post->ID, '_alpha_image_url', true );
	if ( ! $url ) {
		return '';
	}
	$html = '<img src="' . esc_url( $url ) . '"';
	foreach ( $attr as $k => $v ) {
		$html .= ' ' . esc_attr( $k ) . '="' . esc_attr( $v ) . '"';
	}
	return $html . ' decoding="async">';
}

/** Latest published notice, or null. */
function alpha_latest_notice() {
	if ( ! post_type_exists( 'alpha_notice' ) ) {
		return null;
	}
	$q = get_posts( array( 'post_type' => 'alpha_notice', 'numberposts' => 1 ) );
	return $q ? $q[0] : null;
}

/**
 * A homepage/About photo from the Customizer: the uploaded image if there is
 * one, otherwise the royalty-free stock photo address saved with it.
 *
 * @param string $key   Setting key, e.g. "hero_image" (the stock address is "{$key}_url").
 * @param string $size  Image size for uploaded photos.
 * @param string $class Extra class on the figure.
 * @param string $alt   Alternative text for the stock photo.
 */
function alpha_setting_photo( $key, $size, $class = '', $alt = '' ) {
	$id = (int) alpha_mod( $key );
	if ( $id && wp_attachment_is_image( $id ) ) {
		alpha_photo( $id, $size, '', $class );
		return true;
	}
	$url = alpha_mod( $key . '_url' );
	if ( ! $url ) {
		return false;
	}
	printf(
		'<figure class="photo photo--stock %1$s"><img src="%2$s" alt="%3$s" loading="lazy" decoding="async"></figure>',
		esc_attr( $class ),
		esc_url( $url ),
		esc_attr( $alt )
	);
	return true;
}

/** True when a real (uploaded) photo is set for a Customizer photo slot. */
function alpha_has_own_photo( $key ) {
	$id = (int) alpha_mod( $key );
	return $id && wp_attachment_is_image( $id );
}

/**
 * WhatsApp and Viber chat links built from the numbers in Customizer > Company details.
 *
 * @return array[] Each: key, label, url.
 */
function alpha_chat_links() {
	$links = array();
	$wa    = preg_replace( '/\D/', '', (string) alpha_mod( 'whatsapp' ) );
	$vb    = preg_replace( '/\D/', '', (string) alpha_mod( 'viber' ) );
	if ( $wa ) {
		$links[] = array( 'key' => 'whatsapp', 'label' => 'WhatsApp', 'url' => 'https://wa.me/' . $wa );
	}
	if ( $vb ) {
		$links[] = array( 'key' => 'viber', 'label' => 'Viber', 'url' => 'viber://chat?number=%2B' . $vb );
	}
	return $links;
}

/**
 * Inline "Chat on WhatsApp / Viber" links.
 *
 * @param string $class Wrapper class.
 */
function alpha_chat_buttons( $class = '' ) {
	$links = alpha_chat_links();
	if ( ! $links ) {
		return;
	}
	echo '<p class="chat-links ' . esc_attr( $class ) . '">';
	foreach ( $links as $l ) {
		printf(
			'<a class="chat-link chat-link--%1$s" href="%2$s"%4$s>%3$s<span>%5$s</span></a>',
			esc_attr( $l['key'] ),
			esc_url( $l['url'], array( 'https', 'viber' ) ),
			alpha_brand_icon( $l['key'] ), // Static markup.
			'whatsapp' === $l['key'] ? ' target="_blank" rel="noopener"' : '',
			/* translators: %s: WhatsApp or Viber */
			esc_html( sprintf( __( 'Chat on %s', 'alpha' ), $l['label'] ) )
		);
	}
	echo '</p>';
}

/**
 * Client quotes (Admin > Client quotes).
 *
 * @param bool $home_only Only quotes ticked "Show on the homepage" (falls back to the latest).
 * @param int  $limit     How many.
 * @return WP_Post[]
 */
function alpha_get_quotes( $home_only = false, $limit = 6 ) {
	if ( ! post_type_exists( 'alpha_testimonial' ) ) {
		return array();
	}
	$args = array( 'post_type' => 'alpha_testimonial', 'numberposts' => $limit, 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
	if ( $home_only ) {
		$ticked = get_posts( $args + array( 'meta_key' => '_alpha_show_home', 'meta_value' => '1' ) );
		if ( $ticked ) {
			return $ticked;
		}
	}
	return get_posts( $args );
}

/** The VAT price note, if switched on in Customizer > Prices. */
function alpha_price_note( $class = '' ) {
	if ( '1' !== (string) alpha_mod( 'price_show' ) || ! alpha_mod( 'price_title' ) ) {
		return;
	}
	get_template_part( 'template-parts/components/price-note', null, array( 'class' => $class ) );
}
