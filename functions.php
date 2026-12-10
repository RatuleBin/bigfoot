<?php
/**
 * Bigfootbds theme setup and front-end behavior.
 *
 * @package Bigfoot_BDS
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bigfoot_theme_setup() {
	load_theme_textdomain( 'bigfoot-bds', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	register_nav_menus( array( 'primary' => __( 'Primary navigation', 'bigfoot-bds' ) ) );
}
add_action( 'after_setup_theme', 'bigfoot_theme_setup' );

/** Return a URL for a theme-bundled asset. */
function bigfoot_asset( $path ) {
	return get_theme_file_uri( ltrim( $path, '/' ) );
}

function bigfoot_phone() {
	return get_theme_mod( 'bigfoot_phone', '(587) 988-4638' );
}

function bigfoot_email() {
	return sanitize_email( get_theme_mod( 'bigfoot_email', 'steve@bigfootbds.com' ) );
}

function bigfoot_booking_url() {
	return esc_url_raw( get_theme_mod( 'bigfoot_booking_url', 'https://calendar.google.com/calendar/u/0/appointments/schedules/AcZssZ0U61e6RdJGzFA7eavqTr3edT7aEeDVTH9h0-rQ3Q3g2fNRHJ97YXUvnQzHaaji1PI4XAKIauFx' ) );
}

function bigfoot_enqueue_assets() {
	$css_path = get_theme_file_path( '/styles.css' );
	$js_path  = get_theme_file_path( '/main.js' );
	wp_enqueue_style( 'bigfoot-bds-style', bigfoot_asset( 'styles.css' ), array(), file_exists( $css_path ) ? (string) filemtime( $css_path ) : '1.0.0' );
	wp_enqueue_script( 'bigfoot-bds-script', bigfoot_asset( 'main.js' ), array(), file_exists( $js_path ) ? (string) filemtime( $js_path ) : '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'bigfoot_enqueue_assets' );

/** Build an in-page section URL that also works from standard WordPress pages. */
function bigfoot_section_url( $section_id ) {
	$section_id = sanitize_key( $section_id );
	$fragment   = '#' . $section_id;

	return is_front_page() ? $fragment : home_url( '/' . $fragment );
}

/** Make hash-only custom primary-menu links return to the landing page off-home. */
function bigfoot_primary_menu_section_url( $atts, $item, $args, $depth ) {
	if (
		isset( $args->theme_location, $atts['href'] ) &&
		'primary' === $args->theme_location &&
		0 === strpos( $atts['href'], '#' ) &&
		'#' !== $atts['href']
	) {
		$atts['href'] = bigfoot_section_url( substr( $atts['href'], 1 ) );
	}

	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'bigfoot_primary_menu_section_url', 10, 4 );

/** Default section navigation when a WordPress menu has not been assigned. */
function bigfoot_primary_menu_fallback() {
	$items = array(
		'services'             => __( 'Services', 'bigfoot-bds' ),
		'experience'           => __( 'Our experience', 'bigfoot-bds' ),
		'how-we-work'          => __( 'How we work', 'bigfoot-bds' ),
		'indigenous'           => __( 'Indigenous partnerships', 'bigfoot-bds' ),
		'partner-with-bigfoot' => __( 'Partner with Bigfoot', 'bigfoot-bds' ),
		'videos'               => __( 'Videos', 'bigfoot-bds' ),
		'contact'              => __( 'Contact', 'bigfoot-bds' ),
	);
	echo '<nav class="primary-nav" id="primary-nav" aria-label="' . esc_attr__( 'Main navigation', 'bigfoot-bds' ) . '">';
	foreach ( $items as $section_id => $label ) {
		echo '<a href="' . esc_url( bigfoot_section_url( $section_id ) ) . '">' . esc_html( $label ) . '</a>';
	}
	echo '</nav>';
}

/** Make contact details and the call-booking link editable in Appearance > Customize. */
function bigfoot_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'bigfoot_contact',
		array(
			'title'    => __( 'Bigfootbds contact details', 'bigfoot-bds' ),
			'priority' => 35,
		)
	);
	$settings = array(
		'bigfoot_phone'       => array( __( 'Phone number', 'bigfoot-bds' ), '(587) 988-4638', 'sanitize_text_field' ),
		'bigfoot_email'       => array( __( 'Contact email', 'bigfoot-bds' ), 'steve@bigfootbds.com', 'sanitize_email' ),
		'bigfoot_booking_url' => array( __( 'Booking URL', 'bigfoot-bds' ), 'https://calendar.google.com/calendar/u/0/appointments/schedules/AcZssZ0U61e6RdJGzFA7eavqTr3edT7aEeDVTH9h0-rQ3Q3g2fNRHJ97YXUvnQzHaaji1PI4XAKIauFx', 'esc_url_raw' ),
	);
	foreach ( $settings as $id => $config ) {
		$wp_customize->add_setting( $id, array( 'default' => $config[1], 'sanitize_callback' => $config[2], 'transport' => 'refresh' ) );
		$wp_customize->add_control( $id, array( 'section' => 'bigfoot_contact', 'label' => $config[0], 'type' => 'text' ) );
	}
}
add_action( 'customize_register', 'bigfoot_customize_register' );

/** Build a return URL for form status messages without trusting a submitted redirect. */
function bigfoot_form_redirect( $status ) {
	$referer = wp_get_referer();
	$target  = $referer ? $referer : home_url( '/' );
	$target  = remove_query_arg( array( 'bigfoot_form', 'form_type' ), $target );
	$target  = add_query_arg( array( 'bigfoot_form' => $status, 'form_type' => 'contact' ), $target );
	$target .= '#contact';
	wp_safe_redirect( $target );
	exit;
}

/** Process the contact form using WordPress' mail transport. */
function bigfoot_handle_contact_form() {
	if ( 'POST' !== strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ?? '' ) ) ) ) {
		wp_die( esc_html__( 'Invalid form request.', 'bigfoot-bds' ), '', array( 'response' => 405 ) );
	}

	$type = isset( $_POST['bigfoot_form_type'] ) ? sanitize_key( wp_unslash( $_POST['bigfoot_form_type'] ) ) : '';
	if ( 'contact' !== $type ) {
		wp_die( esc_html__( 'Invalid form type.', 'bigfoot-bds' ), '', array( 'response' => 400 ) );
	}
	$nonce_field = 'bigfoot_' . $type . '_nonce';
	$nonce       = isset( $_POST[ $nonce_field ] ) ? sanitize_text_field( wp_unslash( $_POST[ $nonce_field ] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'bigfoot_contact_' . $type ) ) {
		wp_die( esc_html__( 'This form has expired. Please go back and try again.', 'bigfoot-bds' ), '', array( 'response' => 403 ) );
	}
	// Quietly accept bot submissions into the trap and do not send them.
	if ( ! empty( $_POST['website_confirm'] ) ) {
		bigfoot_form_redirect( 'sent' );
	}

	$field_labels = array(
		'name'    => __( 'Name', 'bigfoot-bds' ),
		'company' => __( 'Company', 'bigfoot-bds' ),
		'email'   => __( 'Email', 'bigfoot-bds' ),
		'phone'   => __( 'Phone', 'bigfoot-bds' ),
		'project' => __( 'What are you working on?', 'bigfoot-bds' ),
	);
	$fields = array();
	foreach ( $field_labels as $key => $label ) {
		if ( ! isset( $_POST[ $key ] ) || ! is_scalar( $_POST[ $key ] ) ) {
			continue;
		}
		$value = trim( (string) wp_unslash( $_POST[ $key ] ) );
		if ( '' === $value ) {
			continue;
		}
		if ( 'email' === $key ) {
			$value = sanitize_email( $value );
			if ( ! is_email( $value ) ) {
				bigfoot_form_redirect( 'error' );
			}
		} elseif ( 'project' === $key ) {
			$value = sanitize_textarea_field( $value );
		} else {
			$value = sanitize_text_field( $value );
		}
		$fields[ $key ] = $value;
	}

	$required = array( 'name', 'company', 'email', 'project' );
	foreach ( $required as $required_field ) {
		if ( empty( $fields[ $required_field ] ) ) {
			bigfoot_form_redirect( 'error' );
		}
	}
	$recipient = bigfoot_email();
	if ( ! is_email( $recipient ) ) {
		$recipient = sanitize_email( get_option( 'admin_email' ) );
	}
	$subject = __( 'Contact message from Bigfootbds website', 'bigfoot-bds' );
	$body    = array();
	foreach ( $fields as $key => $value ) {
		$body[] = $field_labels[ $key ] . ': ' . $value;
	}
	$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
	if ( ! empty( $fields['email'] ) ) {
		$headers[] = 'Reply-To: ' . $fields['email'];
	}
	if ( ! wp_mail( $recipient, $subject, implode( "\n\n", $body ), $headers ) ) {
		bigfoot_form_redirect( 'error' );
	}
	bigfoot_form_redirect( 'sent' );
}
add_action( 'admin_post_nopriv_bigfoot_contact', 'bigfoot_handle_contact_form' );
add_action( 'admin_post_bigfoot_contact', 'bigfoot_handle_contact_form' );
