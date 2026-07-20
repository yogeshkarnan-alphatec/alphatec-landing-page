<?php
/**
 * ALPHATEC TecReg theme setup.
 *
 * @package alphatec
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ALPHATEC_VERSION', '0.1.0' );

/**
 * Theme supports and nav menus.
 */
function alphatec_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array( 'height' => 40, 'width' => 160, 'flex-height' => true, 'flex-width' => true ) );

	register_nav_menus( array(
		'primary' => __( 'Primary Navigation', 'alphatec' ),
		'footer'  => __( 'Footer Navigation', 'alphatec' ),
	) );
}
add_action( 'after_setup_theme', 'alphatec_setup' );

/**
 * Enqueue styles and scripts.
 */
function alphatec_assets() {
	$dir = get_stylesheet_directory();
	$uri = get_stylesheet_directory_uri();

	// Webfonts: Inter (body) + Inter Tight (display headings).
	wp_enqueue_style(
		'alphatec-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Inter+Tight:wght@500;600;700&display=swap',
		array(),
		null
	);

	// Main stylesheet (versioned by file mtime so cache busts on edit).
	$css_path = $dir . '/assets/css/main.css';
	$css_ver  = file_exists( $css_path ) ? filemtime( $css_path ) : ALPHATEC_VERSION;
	wp_enqueue_style( 'alphatec-main', $uri . '/assets/css/main.css', array(), $css_ver );

	// Required theme stylesheet (header only).
	wp_enqueue_style( 'alphatec-style', get_stylesheet_uri(), array( 'alphatec-main' ), ALPHATEC_VERSION );

	$js_path = $dir . '/assets/js/main.js';
	$js_ver  = file_exists( $js_path ) ? filemtime( $js_path ) : ALPHATEC_VERSION;
	wp_enqueue_script( 'alphatec-main', $uri . '/assets/js/main.js', array(), $js_ver, true );
}
add_action( 'wp_enqueue_scripts', 'alphatec_assets' );

/**
 * Preconnect to Google Fonts so the webfonts start loading sooner.
 */
function alphatec_resource_hints( $hints, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$hints[] = 'https://fonts.googleapis.com';
		$hints[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $hints;
}
add_filter( 'wp_resource_hints', 'alphatec_resource_hints', 10, 2 );

/**
 * Small helper: render a CTA button.
 *
 * @param string $label Button text.
 * @param string $href  Link target.
 * @param string $style One of: primary, ghost, ''.
 */
function alphatec_btn( $label, $href = '#', $style = '' ) {
	$class = trim( 'btn ' . $style );
	printf(
		'<a class="%1$s" href="%2$s">%3$s%4$s</a>',
		esc_attr( $class ),
		esc_url( $href ),
		esc_html( $label ),
		( 'primary' === $style ) ? ' <span class="arr" aria-hidden="true">&rarr;</span>' : ''
	);
}

/**
 * Fallback primary menu when no menu is assigned in Appearance → Menus.
 */
function alphatec_default_menu() {
	$items = array(
		home_url( '/alpha-compliance-hub/' )  => 'Platform',
		home_url( '/ai-services/' )  => 'AI Services',
		home_url( '/investor-relations/' )  => 'Investors',
		home_url( '/pricing/' )   => 'Pricing',
	);
	echo '<div class="navlinks-inner">';
	foreach ( $items as $href => $label ) {
		printf( '<a href="%s">%s</a>', esc_url( $href ), esc_html( $label ) );
	}
	echo '</div>';
}

/**
 * Investor Relations — fact sheet request.
 *
 * The visitor enters their email (+ consent) to request the fact sheet. Each
 * request is stored as a private "Fact-sheet lead" (Dashboard → Fact-sheet
 * Leads, CSV-exportable) and a notification is emailed to the IR team, who
 * vet the request and send the PDF by hand. Nothing is delivered automatically.
 */

/**
 * Recipient for lead notifications. Defaults to the IR mailbox, overridable
 * in the Customizer or via the ALPHATEC_IR_NOTIFY constant.
 */
function alphatec_ir_notify_email() {
	if ( defined( 'ALPHATEC_IR_NOTIFY' ) && ALPHATEC_IR_NOTIFY ) {
		return ALPHATEC_IR_NOTIFY;
	}
	$opt = get_option( 'alphatec_ir_notify_email', '' );
	if ( '' !== $opt && is_email( $opt ) ) {
		return $opt;
	}
	return 'investor.relations@alpha-tec.gmbh';
}

/**
 * Standard "From" address for outbound booking notifications.
 *
 * Fact-sheet, demo and consulting notifications are all sent from a single
 * no-reply mailbox — the address FluentSMTP (Microsoft 365) is authorised to
 * send as, so Microsoft Graph accepts them. Overridable via the
 * ALPHATEC_MAIL_FROM constant.
 */
function alphatec_mail_from() {
	if ( defined( 'ALPHATEC_MAIL_FROM' ) && ALPHATEC_MAIL_FROM ) {
		return ALPHATEC_MAIL_FROM;
	}
	return 'no-reply@alpha-tec.gmbh';
}

/**
 * Headers array that applies the standard no-reply sender to a notification.
 */
function alphatec_mail_headers() {
	return array( sprintf( 'From: %s <%s>', wp_specialchars_decode( get_bloginfo( 'name' ) ), alphatec_mail_from() ) );
}

/**
 * Register the private CPT that stores captured fact-sheet leads.
 */
function alphatec_register_lead_cpt() {
	register_post_type( 'alphatec_lead', array(
		'labels' => array(
			'name'          => __( 'Fact-sheet Leads', 'alphatec' ),
			'singular_name' => __( 'Fact-sheet Lead', 'alphatec' ),
			'menu_name'     => __( 'Fact-sheet Leads', 'alphatec' ),
		),
		'public'             => false,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'menu_icon'          => 'dashicons-email-alt',
		'menu_position'      => 26,
		'capability_type'    => 'post',
		'capabilities'       => array( 'create_posts' => 'do_not_allow' ), // Leads are only created by the form.
		'map_meta_cap'       => true,
		'supports'           => array( 'title' ),
		'exclude_from_search'=> true,
		'has_archive'        => false,
		'rewrite'            => false,
	) );
}
add_action( 'init', 'alphatec_register_lead_cpt' );

/**
 * Admin list columns for leads: Email · Consent · Source · Date.
 */
function alphatec_lead_columns( $cols ) {
	return array(
		'cb'        => isset( $cols['cb'] ) ? $cols['cb'] : '<input type="checkbox" />',
		'title'     => __( 'Email', 'alphatec' ),
		'kind'      => __( 'Type', 'alphatec' ),
		'lead_name' => __( 'Name', 'alphatec' ),
		'company'   => __( 'Company', 'alphatec' ),
		'consent'   => __( 'Consent', 'alphatec' ),
		'source'    => __( 'Source page', 'alphatec' ),
		'date'      => __( 'Date', 'alphatec' ),
	);
}
add_filter( 'manage_alphatec_lead_posts_columns', 'alphatec_lead_columns' );

function alphatec_lead_column_content( $col, $post_id ) {
	if ( 'consent' === $col ) {
		echo get_post_meta( $post_id, 'consent', true ) ? '&#10003; ' . esc_html__( 'Yes', 'alphatec' ) : '&mdash;';
	} elseif ( 'source' === $col ) {
		$src = get_post_meta( $post_id, 'source', true );
		echo $src ? esc_html( $src ) : '&mdash;';
	} elseif ( 'kind' === $col ) {
		$kind  = get_post_meta( $post_id, 'kind', true );
		$kinds = array(
			'demo'       => __( 'Demo request', 'alphatec' ),
			'consulting' => __( 'Consulting request', 'alphatec' ),
			'sales'      => __( 'Sales enquiry', 'alphatec' ),
			'factsheet'  => __( 'Fact sheet', 'alphatec' ),
		);
		echo esc_html( isset( $kinds[ $kind ] ) ? $kinds[ $kind ] : __( 'Fact sheet', 'alphatec' ) );
	} elseif ( 'lead_name' === $col ) {
		$n = get_post_meta( $post_id, 'name', true );
		echo $n ? esc_html( $n ) : '&mdash;';
	} elseif ( 'company' === $col ) {
		$c = get_post_meta( $post_id, 'company', true );
		echo $c ? esc_html( $c ) : '&mdash;';
	}
}
add_action( 'manage_alphatec_lead_posts_custom_column', 'alphatec_lead_column_content', 10, 2 );

/**
 * "Export CSV" button on the leads list screen.
 */
function alphatec_lead_export_button() {
	$screen = get_current_screen();
	if ( ! $screen || 'edit-alphatec_lead' !== $screen->id ) {
		return;
	}
	$url = wp_nonce_url( admin_url( 'edit.php?post_type=alphatec_lead&alphatec_export=1' ), 'alphatec_export_leads' );
	printf(
		'<a href="%s" class="page-title-action">%s</a>',
		esc_url( $url ),
		esc_html__( 'Export CSV', 'alphatec' )
	);
}
add_action( 'admin_notices', 'alphatec_lead_export_button' );

/**
 * Stream all leads as a CSV download (admin only, nonce-protected).
 */
function alphatec_lead_export_csv() {
	if ( empty( $_GET['alphatec_export'] ) || ! is_admin() ) {
		return;
	}
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Insufficient permissions.', 'alphatec' ) );
	}
	check_admin_referer( 'alphatec_export_leads' );

	$leads = get_posts( array(
		'post_type'      => 'alphatec_lead',
		'post_status'    => 'private',
		'posts_per_page' => -1,
		'orderby'        => 'date',
		'order'          => 'DESC',
	) );

	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=alphatec-leads-' . gmdate( 'Y-m-d' ) . '.csv' );

	$out = fopen( 'php://output', 'w' );
	fputs( $out, "\xEF\xBB\xBF" ); // UTF-8 BOM for Excel.
	fputcsv( $out, array( 'Email', 'Type', 'Name', 'Company', 'Consent', 'Source page', 'Date (UTC)' ) );
	foreach ( $leads as $lead ) {
		$kind = get_post_meta( $lead->ID, 'kind', true );
		fputcsv( $out, array(
			$lead->post_title,
			$kind ? $kind : 'factsheet',
			get_post_meta( $lead->ID, 'name', true ),
			get_post_meta( $lead->ID, 'company', true ),
			get_post_meta( $lead->ID, 'consent', true ) ? 'yes' : 'no',
			get_post_meta( $lead->ID, 'source', true ),
			get_gmt_from_date( $lead->post_date ),
		) );
	}
	fclose( $out );
	exit;
}
add_action( 'admin_init', 'alphatec_lead_export_csv' );

/**
 * Store a captured lead and notify the IR team.
 */
function alphatec_ir_record_lead( $email, $source ) {
	$post_id = wp_insert_post( array(
		'post_type'   => 'alphatec_lead',
		'post_title'  => $email,
		'post_status' => 'private',
	), true );

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		return;
	}
	update_post_meta( $post_id, 'consent', 1 );
	update_post_meta( $post_id, 'source', $source );
	update_post_meta( $post_id, 'kind', 'factsheet' );

	$to      = alphatec_ir_notify_email();
	$subject = sprintf( '[%s] Fact-sheet request: %s', wp_specialchars_decode( get_bloginfo( 'name' ) ), $email );
	$body    = sprintf(
		"A visitor requested the investor fact sheet. Vet the request and send the PDF to them directly.\n\nEmail: %s\nSource: %s\nTime (UTC): %s",
		$email,
		$source,
		gmdate( 'd-m-Y H:i:s' )
	);
	wp_mail( $to, $subject, $body, alphatec_mail_headers() );
}

/**
 * Endpoint: POST an email (+ consent) to any page with ?ir_request=1.
 * On success, records the lead, notifies IR, and returns to the page with a
 * confirmation. The fact sheet itself is sent manually by the IR team.
 */
function alphatec_handle_ir_request() {
	if ( ! isset( $_POST['ir_nonce'] ) || ! isset( $_POST['ir_email'] ) ) {
		return;
	}
	$back = wp_get_referer() ?: home_url( '/investor-relations/' );
	$back = remove_query_arg( array( 'ir_ok', 'ir_error' ), $back );

	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ir_nonce'] ) ), 'alphatec_ir' ) ) {
		wp_safe_redirect( add_query_arg( 'ir_error', 'nonce', $back ) );
		exit;
	}

	// Honeypot: real users leave this empty; bots fill it. Silently bounce.
	if ( ! empty( $_POST['ir_company'] ) ) {
		wp_safe_redirect( $back );
		exit;
	}

	$email = sanitize_email( wp_unslash( $_POST['ir_email'] ) );
	if ( ! is_email( $email ) ) {
		wp_safe_redirect( add_query_arg( 'ir_error', 'email', $back ) );
		exit;
	}
	if ( empty( $_POST['ir_consent'] ) ) {
		wp_safe_redirect( add_query_arg( 'ir_error', 'consent', $back ) );
		exit;
	}

	alphatec_ir_record_lead( $email, wp_parse_url( $back, PHP_URL_PATH ) ?: '/' );

	wp_safe_redirect( add_query_arg( 'ir_ok', '1', $back ) );
	exit;
}
add_action( 'template_redirect', 'alphatec_handle_ir_request' );

/**
 * Recipient for demo / contact-request notifications.
 * Overridable via the Customizer or the ALPHATEC_DEMO_NOTIFY constant;
 * defaults to demo.requests@alpha-tec.gmbh.
 */
function alphatec_demo_notify_email() {
	if ( defined( 'ALPHATEC_DEMO_NOTIFY' ) && ALPHATEC_DEMO_NOTIFY ) {
		return ALPHATEC_DEMO_NOTIFY;
	}
	$opt = get_option( 'alphatec_demo_notify_email', '' );
	if ( '' !== $opt && is_email( $opt ) ) {
		return $opt;
	}
	return 'demo.requests@alpha-tec.gmbh';
}

/**
 * Store a demo/contact request as a lead and notify the team.
 */
function alphatec_record_demo_lead( $email, $name, $company, $source ) {
	$post_id = wp_insert_post( array(
		'post_type'   => 'alphatec_lead',
		'post_title'  => $email,
		'post_status' => 'private',
	), true );
	if ( is_wp_error( $post_id ) || ! $post_id ) {
		return;
	}
	update_post_meta( $post_id, 'source', $source );
	update_post_meta( $post_id, 'kind', 'demo' );
	update_post_meta( $post_id, 'name', $name );
	update_post_meta( $post_id, 'company', $company );

	$to      = alphatec_demo_notify_email();
	$subject = sprintf( '[%s] Demo request: %s', wp_specialchars_decode( get_bloginfo( 'name' ) ), $email );
	$body    = sprintf(
		"New demo request.\n\nName: %s\nCompany: %s\nEmail: %s\nSource: %s\nTime (UTC): %s",
		$name ? $name : '—',
		$company ? $company : '—',
		$email,
		$source,
		gmdate( 'd-m-Y H:i:s' )
	);

	wp_mail( $to, $subject, $body, alphatec_mail_headers() );
}

/**
 * Endpoint: POST the demo form. Validates, records the lead, notifies the
 * team, then redirects back to #demo with a success or error flag.
 */
function alphatec_handle_demo_request() {
	if ( ! isset( $_POST['demo_nonce'] ) || ! isset( $_POST['demo_email'] ) ) {
		return;
	}
	$base = wp_get_referer() ?: home_url( '/' );
	$base = remove_query_arg( array( 'demo_ok', 'demo_error' ), $base );

	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['demo_nonce'] ) ), 'alphatec_demo' ) ) {
		wp_safe_redirect( add_query_arg( 'demo_error', 'nonce', $base ) . '#demo' );
		exit;
	}

	// Honeypot: bots fill the hidden "website" field.
	if ( ! empty( $_POST['demo_website'] ) ) {
		wp_safe_redirect( $base . '#demo' );
		exit;
	}

	$email   = sanitize_email( wp_unslash( $_POST['demo_email'] ) );
	$name    = isset( $_POST['demo_name'] ) ? sanitize_text_field( wp_unslash( $_POST['demo_name'] ) ) : '';
	$company = isset( $_POST['demo_company'] ) ? sanitize_text_field( wp_unslash( $_POST['demo_company'] ) ) : '';

	if ( ! is_email( $email ) ) {
		wp_safe_redirect( add_query_arg( 'demo_error', 'email', $base ) . '#demo' );
		exit;
	}
	if ( empty( $_POST['demo_consent'] ) ) {
		wp_safe_redirect( add_query_arg( 'demo_error', 'consent', $base ) . '#demo' );
		exit;
	}

	alphatec_record_demo_lead( $email, $name, $company, 'AlphaTec Landing Page' );

	wp_safe_redirect( add_query_arg( 'demo_ok', '1', $base ) . '#demo' );
	exit;
}
add_action( 'template_redirect', 'alphatec_handle_demo_request' );

/**
 * Recipient for consulting / AI-strategy-session notifications.
 * Overridable via the Customizer or the ALPHATEC_CONSULTING_NOTIFY constant;
 * defaults to consulting@alpha-tec.gmbh.
 */
function alphatec_consulting_notify_email() {
	if ( defined( 'ALPHATEC_CONSULTING_NOTIFY' ) && ALPHATEC_CONSULTING_NOTIFY ) {
		return ALPHATEC_CONSULTING_NOTIFY;
	}
	$opt = get_option( 'alphatec_consulting_notify_email', '' );
	if ( '' !== $opt && is_email( $opt ) ) {
		return $opt;
	}
	return 'consulting@alpha-tec.gmbh';
}

/**
 * Store a consulting/session request as a lead and notify the team.
 */
function alphatec_record_consulting_lead( $email, $name, $company, $message, $source ) {
	$post_id = wp_insert_post( array(
		'post_type'    => 'alphatec_lead',
		'post_title'   => $email,
		'post_content' => $message,
		'post_status'  => 'private',
	), true );
	if ( is_wp_error( $post_id ) || ! $post_id ) {
		return;
	}
	update_post_meta( $post_id, 'source', $source );
	update_post_meta( $post_id, 'kind', 'consulting' );
	update_post_meta( $post_id, 'name', $name );
	update_post_meta( $post_id, 'company', $company );
	update_post_meta( $post_id, 'message', $message );

	$to      = alphatec_consulting_notify_email();
	$subject = sprintf( '[%s] Working session request: %s', wp_specialchars_decode( get_bloginfo( 'name' ) ), $email );
	$body    = sprintf(
		"New working session request.\n\nName: %s\nCompany: %s\nEmail: %s\n\nWhat they want to build:\n%s\n\nSource: %s\nTime (UTC): %s",
		$name ? $name : '—',
		$company ? $company : '—',
		$email,
		$message ? $message : '—',
		$source,
		gmdate( 'd-m-Y H:i:s' )
	);
	wp_mail( $to, $subject, $body, alphatec_mail_headers() );
}

/**
 * Endpoint: POST the consulting/session form. Mirrors the demo handler —
 * validates, records the lead, notifies the team, then redirects back to
 * #session with a success or error flag.
 */
function alphatec_handle_consulting_request() {
	if ( ! isset( $_POST['session_nonce'] ) || ! isset( $_POST['session_email'] ) ) {
		return;
	}
	$base = wp_get_referer() ?: home_url( '/' );
	$base = remove_query_arg( array( 'session_ok', 'session_error' ), $base );

	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['session_nonce'] ) ), 'alphatec_session' ) ) {
		wp_safe_redirect( add_query_arg( 'session_error', 'nonce', $base ) . '#session' );
		exit;
	}

	// Honeypot: bots fill the hidden "website" field.
	if ( ! empty( $_POST['session_website'] ) ) {
		wp_safe_redirect( $base . '#session' );
		exit;
	}

	$email   = sanitize_email( wp_unslash( $_POST['session_email'] ) );
	$name    = isset( $_POST['session_name'] ) ? sanitize_text_field( wp_unslash( $_POST['session_name'] ) ) : '';
	$company = isset( $_POST['session_company'] ) ? sanitize_text_field( wp_unslash( $_POST['session_company'] ) ) : '';
	$message = isset( $_POST['session_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['session_message'] ) ) : '';

	if ( ! is_email( $email ) ) {
		wp_safe_redirect( add_query_arg( 'session_error', 'email', $base ) . '#session' );
		exit;
	}
	if ( empty( $_POST['session_consent'] ) ) {
		wp_safe_redirect( add_query_arg( 'session_error', 'consent', $base ) . '#session' );
		exit;
	}

	alphatec_record_consulting_lead( $email, $name, $company, $message, 'AlphaTec Landing Page' );

	wp_safe_redirect( add_query_arg( 'session_ok', '1', $base ) . '#session' );
	exit;
}
add_action( 'template_redirect', 'alphatec_handle_consulting_request' );

/**
 * Recipient for "Talk to Sales" (pricing) notifications.
 * Overridable via the Customizer or the ALPHATEC_SALES_NOTIFY constant;
 * defaults to sales@alpha-tec.gmbh.
 */
function alphatec_sales_notify_email() {
	if ( defined( 'ALPHATEC_SALES_NOTIFY' ) && ALPHATEC_SALES_NOTIFY ) {
		return ALPHATEC_SALES_NOTIFY;
	}
	$opt = get_option( 'alphatec_sales_notify_email', '' );
	if ( '' !== $opt && is_email( $opt ) ) {
		return $opt;
	}
	return 'sales@alpha-tec.gmbh';
}

/**
 * Store a sales request as a lead and notify the sales team.
 */
function alphatec_record_sales_lead( $email, $name, $company, $source ) {
	$post_id = wp_insert_post( array(
		'post_type'   => 'alphatec_lead',
		'post_title'  => $email,
		'post_status' => 'private',
	), true );
	if ( is_wp_error( $post_id ) || ! $post_id ) {
		return;
	}
	update_post_meta( $post_id, 'source', $source );
	update_post_meta( $post_id, 'kind', 'sales' );
	update_post_meta( $post_id, 'name', $name );
	update_post_meta( $post_id, 'company', $company );

	$to      = alphatec_sales_notify_email();
	$subject = sprintf( '[%s] Sales enquiry: %s', wp_specialchars_decode( get_bloginfo( 'name' ) ), $email );
	$body    = sprintf(
		"New sales enquiry.\n\nName: %s\nCompany: %s\nEmail: %s\nSource: %s\nTime (UTC): %s",
		$name ? $name : '—',
		$company ? $company : '—',
		$email,
		$source,
		gmdate( 'd-m-Y H:i:s' )
	);

	wp_mail( $to, $subject, $body, alphatec_mail_headers() );
}

/**
 * Endpoint: POST the sales form. Mirrors the demo handler — validates,
 * records the lead, notifies the sales team, then redirects back to #sales
 * with a success or error flag.
 */
function alphatec_handle_sales_request() {
	if ( ! isset( $_POST['sales_nonce'] ) || ! isset( $_POST['sales_email'] ) ) {
		return;
	}
	$base = wp_get_referer() ?: home_url( '/' );
	$base = remove_query_arg( array( 'sales_ok', 'sales_error' ), $base );

	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sales_nonce'] ) ), 'alphatec_sales' ) ) {
		wp_safe_redirect( add_query_arg( 'sales_error', 'nonce', $base ) . '#sales' );
		exit;
	}

	// Honeypot: bots fill the hidden "website" field.
	if ( ! empty( $_POST['sales_website'] ) ) {
		wp_safe_redirect( $base . '#sales' );
		exit;
	}

	$email   = sanitize_email( wp_unslash( $_POST['sales_email'] ) );
	$name    = isset( $_POST['sales_name'] ) ? sanitize_text_field( wp_unslash( $_POST['sales_name'] ) ) : '';
	$company = isset( $_POST['sales_company'] ) ? sanitize_text_field( wp_unslash( $_POST['sales_company'] ) ) : '';

	if ( ! is_email( $email ) ) {
		wp_safe_redirect( add_query_arg( 'sales_error', 'email', $base ) . '#sales' );
		exit;
	}
	if ( empty( $_POST['sales_consent'] ) ) {
		wp_safe_redirect( add_query_arg( 'sales_error', 'consent', $base ) . '#sales' );
		exit;
	}

	alphatec_record_sales_lead( $email, $name, $company, 'AlphaTec Landing Page' );

	wp_safe_redirect( add_query_arg( 'sales_ok', '1', $base ) . '#sales' );
	exit;
}
add_action( 'template_redirect', 'alphatec_handle_sales_request' );

/**
 * Register Customizer settings for IR / demo notification emails.
 */
function alphatec_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'alphatec_ir', array(
		'title'    => __( 'Investor Relations', 'alphatec' ),
		'priority' => 130,
	) );

	$wp_customize->add_setting( 'alphatec_ir_notify_email', array(
		'type'              => 'option',
		'sanitize_callback' => 'sanitize_email',
		'capability'        => 'manage_options',
	) );
	$wp_customize->add_control( 'alphatec_ir_notify_email', array(
		'label'       => __( 'Lead notification email', 'alphatec' ),
		'description' => __( 'Where fact-sheet requests are sent. Defaults to investor.relations@alpha-tec.gmbh.', 'alphatec' ),
		'section'     => 'alphatec_ir',
		'type'        => 'email',
	) );

	$wp_customize->add_setting( 'alphatec_demo_notify_email', array(
		'type'              => 'option',
		'sanitize_callback' => 'sanitize_email',
		'capability'        => 'manage_options',
	) );
	$wp_customize->add_control( 'alphatec_demo_notify_email', array(
		'label'       => __( 'Demo request notification email', 'alphatec' ),
		'description' => __( 'Where "Request a Demo" submissions are sent. Defaults to demo.requests@alpha-tec.gmbh.', 'alphatec' ),
		'section'     => 'alphatec_ir',
		'type'        => 'email',
	) );

	$wp_customize->add_setting( 'alphatec_consulting_notify_email', array(
		'type'              => 'option',
		'sanitize_callback' => 'sanitize_email',
		'capability'        => 'manage_options',
	) );
	$wp_customize->add_control( 'alphatec_consulting_notify_email', array(
		'label'       => __( 'Consulting session notification email', 'alphatec' ),
		'description' => __( 'Where "Book a Session" (AI strategy) submissions are sent. Defaults to consulting@alpha-tec.gmbh.', 'alphatec' ),
		'section'     => 'alphatec_ir',
		'type'        => 'email',
	) );

	$wp_customize->add_setting( 'alphatec_sales_notify_email', array(
		'type'              => 'option',
		'sanitize_callback' => 'sanitize_email',
		'capability'        => 'manage_options',
	) );
	$wp_customize->add_control( 'alphatec_sales_notify_email', array(
		'label'       => __( 'Sales enquiry notification email', 'alphatec' ),
		'description' => __( 'Where pricing "Talk to Sales" submissions are sent. Defaults to sales@alpha-tec.gmbh.', 'alphatec' ),
		'section'     => 'alphatec_ir',
		'type'        => 'email',
	) );
}
add_action( 'customize_register', 'alphatec_customize_register' );
