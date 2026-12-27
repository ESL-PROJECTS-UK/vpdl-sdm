<?php
// VPDL SDM theme setup and Pulse routing helpers.

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function vpdl_sdm_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 180,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
}
add_action( 'after_setup_theme', 'vpdl_sdm_setup' );

function vpdl_sdm_enqueue_assets() {
	$style_path = get_stylesheet_directory() . '/style.css';
	$version    = file_exists( $style_path ) ? (string) filemtime( $style_path ) : '1.0.0';

	wp_enqueue_style(
		'vpdl-sdm-fonts',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'vpdl-sdm-style', get_stylesheet_uri(), array( 'vpdl-sdm-fonts' ), $version );
}
add_action( 'wp_enqueue_scripts', 'vpdl_sdm_enqueue_assets' );

function vpdl_sdm_brand_info() {
	return array(
		'code'       => 'SDM',
		'host'       => 'sdm.vpdl.co.uk',
		'phone'      => '+44 7806 990035',
		'whatsapp'   => 'https://wa.me/447806990035',
		'email'      => 'info@vpdl.co.uk',
		'coverage'   => 'All Over UK',
		'pulse_base' => defined( 'VPDL_PULSE_SITE_URL' ) ? untrailingslashit( VPDL_PULSE_SITE_URL ) : 'https://pulse.vpdl.co.uk',
	);
}

function vpdl_sdm_pulse_urls() {
	$brand         = vpdl_sdm_brand_info();
	$base          = $brand['pulse_base'];
	$dash          = $base . '/dashboard';
	$whatsapp_link = add_query_arg(
		'text',
		rawurlencode( 'Hi VPDL, I would like to speak to an expert about structural design and calculations.' ),
		$brand['whatsapp']
	);

	return array(
		'expert'    => $whatsapp_link,
		'estimate'  => add_query_arg( array( 'entry' => 'estimate_60s', 'discipline' => 'sdm', 'redirect_to' => $dash ), $base . '/login' ),
		'contact'   => add_query_arg( array( 'entry' => 'contact', 'discipline' => 'sdm', 'redirect_to' => $dash ), $base . '/login' ),
		'dashboard' => add_query_arg( array( 'role' => 'customer', 'discipline' => 'sdm', 'tab' => 'estimates' ), $dash ),
	);
}