<?php
/**
 * GSAP, hosted from the theme (no CDN). Everything is registered but nothing loads by default, so the
 * site is unchanged until animations are actually used.
 *
 * Turn it on for every front-end page:  add_filter( 'bootg_load_gsap', '__return_true' );
 * Or load it for one template/page:     bootg_enqueue_gsap( array( 'scrolltrigger', 'splittext' ) );
 *
 * Put animation code in assets/js/animations.js. It loads after GSAP and ScrollTrigger.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BOOTG_GSAP_VERSION', '3.15.1' );

/** Plugin name => file in assets/vendor/gsap/. The core library is always included. */
function bootg_gsap_plugins() {
	return array(
		'scrolltrigger'  => 'ScrollTrigger.min.js',
		'splittext'      => 'SplitText.min.js',
		'flip'           => 'Flip.min.js',
		'scrollsmoother' => 'ScrollSmoother.min.js',
	);
}

add_action( 'wp_enqueue_scripts', function () {
	$base = BOOTG_URI . '/assets/vendor/gsap/';
	wp_register_script( 'bootg-gsap', $base . 'gsap.min.js', array(), BOOTG_GSAP_VERSION, true );
	foreach ( bootg_gsap_plugins() as $name => $file ) {
		wp_register_script( 'bootg-gsap-' . $name, $base . $file, array( 'bootg-gsap' ), BOOTG_GSAP_VERSION, true );
	}
	wp_register_script( 'bootg-animations', BOOTG_URI . '/assets/js/animations.js', array( 'bootg-gsap', 'bootg-gsap-scrolltrigger' ), BOOTG_VERSION, true );

	if ( apply_filters( 'bootg_load_gsap', false ) ) {
		wp_enqueue_script( 'bootg-animations' );
	}
}, 5 );

/** Load GSAP (and the named plugins) on the current page, e.g. bootg_enqueue_gsap( array( 'splittext' ) ). */
function bootg_enqueue_gsap( $plugins = array( 'scrolltrigger' ) ) {
	wp_enqueue_script( 'bootg-gsap' );
	foreach ( (array) $plugins as $name ) {
		if ( isset( bootg_gsap_plugins()[ $name ] ) ) {
			wp_enqueue_script( 'bootg-gsap-' . $name );
		}
	}
	wp_enqueue_script( 'bootg-animations' );
}
