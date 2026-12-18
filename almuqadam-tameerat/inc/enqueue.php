<?php
/**
 * Assets Enqueue — Fonts, CSS, Lenis, GSAP + ScrollTrigger, Dynamic JS Data
 *
 * @package AlMuqadamTameerat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fetch normalized projects array for modal & frontend JS (with fallback defaults).
 */
function amt_get_projects_for_js() {
	$query = new WP_Query(
		array(
			'post_type'      => 'amt_project',
			'posts_per_page' => 100,
			'post_status'    => 'publish',
			'orderby'        => 'menu_order date',
			'order'          => 'ASC',
		)
	);

	$items = array();
	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$terms    = get_the_terms( get_the_ID(), 'amt_project_cat' );
			$cat_name = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? $terms[0]->name : 'Civil Works';
			$items[]  = array(
				'name'     => get_the_title(),
				'location' => get_post_meta( get_the_ID(), '_amt_project_location', true ) ?: 'Islamabad / Rawalpindi',
				'category' => $cat_name,
				'url'      => get_permalink(),
			);
		}
		wp_reset_postdata();
	}

	if ( empty( $items ) ) {
		return amt_get_seed_projects_data();
	}

	return $items;
}

/**
 * Fetch normalized equipment array for modal & frontend JS (with fallback defaults).
 */
function amt_get_equipment_for_js() {
	$query = new WP_Query(
		array(
			'post_type'      => 'amt_equipment',
			'posts_per_page' => 100,
			'post_status'    => 'publish',
			'orderby'        => 'menu_order date',
			'order'          => 'ASC',
		)
	);

	$items = array();
	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$items[] = array(
				'name'     => get_the_title(),
				'make'     => get_post_meta( get_the_ID(), '_amt_equipment_make', true ) ?: 'OWNED FLEET',
				'capacity' => get_post_meta( get_the_ID(), '_amt_equipment_capacity', true ),
			);
		}
		wp_reset_postdata();
	}

	if ( empty( $items ) ) {
		return amt_get_seed_equipment_data();
	}

	return $items;
}

/**
 * Enqueue Frontend Styles & Scripts
 */
function amt_enqueue_frontend_assets() {
	$main_css  = AMT_THEME_DIR . '/assets/css/main.css';
	$pages_css = AMT_THEME_DIR . '/assets/css/pages.css';
	$app_js    = AMT_THEME_DIR . '/assets/js/app.js';

	// Google Fonts: Barlow Condensed, Plus Jakarta Sans, JetBrains Mono
	wp_enqueue_style(
		'amt-google-fonts',
		'https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'amt-main-style',
		AMT_THEME_URI . '/assets/css/main.css',
		array( 'amt-google-fonts' ),
		file_exists( $main_css ) ? filemtime( $main_css ) : AMT_THEME_VERSION
	);

	wp_enqueue_style(
		'amt-pages-style',
		AMT_THEME_URI . '/assets/css/pages.css',
		array( 'amt-main-style' ),
		file_exists( $pages_css ) ? filemtime( $pages_css ) : AMT_THEME_VERSION
	);

	// Dynamic Theme Color Preset CSS Variables (Amber / Navy / Forest) + Hero Overlay Opacity
	$pal          = amt_get_active_palette();
	$hero_op_raw  = amt_get_option( 'hero_overlay_opacity', '55' );
	$hero_op_pct  = max( 0, min( 95, (int) $hero_op_raw ) );
	$hero_op_num  = number_format( $hero_op_pct / 100, 2, '.', '' );
	$custom_css   = sprintf(
		':root {
			--bg-light: %1$s;
			--bg-surface: %2$s;
			--bg-dark: %3$s;
			--bg-dark-elevated: %4$s;
			--footer-bg: %5$s;
			--accent: %6$s;
			--accent-hover: %7$s;
			--accent-soft: %8$s;
			--accent-secondary: %9$s;
			--text-dark: %10$s;
			--text-muted-dark: %11$s;
			--hero-scrim-top: %12$s;
			--hero-scrim-mid: %13$s;
			--hero-scrim-bot: %14$s;
			--cta-scrim-start: %15$s;
			--cta-scrim-end: %16$s;
			--hero-overlay-opacity: %17$s;
		}',
		esc_attr( $pal['bg_light'] ),
		esc_attr( $pal['bg_surface'] ),
		esc_attr( $pal['bg_dark'] ),
		esc_attr( $pal['bg_dark_elevated'] ),
		esc_attr( $pal['footer_bg'] ),
		esc_attr( $pal['accent'] ),
		esc_attr( $pal['accent_hover'] ),
		esc_attr( $pal['accent_soft'] ),
		esc_attr( $pal['accent_secondary'] ),
		esc_attr( $pal['text_dark'] ),
		esc_attr( $pal['text_muted_dark'] ),
		esc_attr( $pal['hero_scrim_top'] ),
		esc_attr( $pal['hero_scrim_mid'] ),
		esc_attr( $pal['hero_scrim_bot'] ),
		esc_attr( $pal['cta_scrim_start'] ),
		esc_attr( $pal['cta_scrim_end'] ),
		esc_attr( $hero_op_num )
	);
	wp_add_inline_style( 'amt-main-style', $custom_css );

	$use_local = amt_is_feature_enabled( 'use_local_vendor_js' );

	$lenis_local = AMT_THEME_DIR . '/assets/js/vendor/lenis.min.js';
	$gsap_local  = AMT_THEME_DIR . '/assets/js/vendor/gsap.min.js';
	$st_local    = AMT_THEME_DIR . '/assets/js/vendor/ScrollTrigger.min.js';

	// Lenis Smooth Scroll (Local bundle by default, CDN fallback)
	if ( amt_is_feature_enabled( 'enable_smooth_scroll' ) ) {
		wp_enqueue_script(
			'lenis',
			( $use_local && file_exists( $lenis_local ) ) ? AMT_THEME_URI . '/assets/js/vendor/lenis.min.js' : 'https://unpkg.com/lenis@1.1.18/dist/lenis.min.js',
			array(),
			'1.1.18',
			true
		);
	}

	// GSAP 3 + ScrollTrigger (Local bundle by default, CDN fallback)
	wp_enqueue_script(
		'gsap',
		( $use_local && file_exists( $gsap_local ) ) ? AMT_THEME_URI . '/assets/js/vendor/gsap.min.js' : 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js',
		array(),
		'3.12.5',
		true
	);

	wp_enqueue_script(
		'gsap-scrolltrigger',
		( $use_local && file_exists( $st_local ) ) ? AMT_THEME_URI . '/assets/js/vendor/ScrollTrigger.min.js' : 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js',
		array( 'gsap' ),
		'3.12.5',
		true
	);

	$app_deps = array( 'gsap', 'gsap-scrolltrigger' );
	if ( amt_is_feature_enabled( 'enable_smooth_scroll' ) ) {
		$app_deps[] = 'lenis';
	}

	// Theme Interactive Script
	wp_enqueue_script(
		'amt-app-js',
		AMT_THEME_URI . '/assets/js/app.js',
		$app_deps,
		file_exists( $app_js ) ? filemtime( $app_js ) : AMT_THEME_VERSION,
		true
	);

	// Pass dynamic WordPress data + Feature Flags + AJAX endpoint to JS
	wp_localize_script(
		'amt-app-js',
		'AMT_DATA',
		array(
			'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
			'nonce'      => wp_create_nonce( 'amt_form_nonce' ),
			'phone'      => amt_get_option( 'office_phone' ),
			'email'      => amt_get_option( 'office_email' ),
			'features'   => array(
				'fileUploads'        => amt_is_feature_enabled( 'enable_file_uploads' ),
				'lightbox'           => amt_is_feature_enabled( 'enable_project_lightbox' ),
				'beforeAfter'        => amt_is_feature_enabled( 'enable_before_after' ),
				'equipmentToggle'    => amt_is_feature_enabled( 'enable_equipment_view_toggle' ),
				'smoothScroll'       => amt_is_feature_enabled( 'enable_smooth_scroll' ),
				'preloader'          => amt_is_feature_enabled( 'enable_preloader' ),
				'preloaderMode'      => amt_get_option( 'preloader_mode', 'session' ),
			),
			'projects'   => amt_get_projects_for_js(),
			'equipment'  => amt_get_equipment_for_js(),
			'sectors'    => array(
				'defense'    => array(
					'stat' => '01 / ' . strtoupper( amt_get_option( 'sector_1_title' ) ),
					'text' => amt_get_option( 'sector_1_desc' ),
				),
				'roads'      => array(
					'stat' => '02 / ' . strtoupper( amt_get_option( 'sector_2_title' ) ),
					'text' => amt_get_option( 'sector_2_desc' ),
				),
				'water'      => array(
					'stat' => '03 / ' . strtoupper( amt_get_option( 'sector_3_title' ) ),
					'text' => amt_get_option( 'sector_3_desc' ),
				),
				'commercial' => array(
					'stat' => '04 / ' . strtoupper( amt_get_option( 'sector_4_title' ) ),
					'text' => amt_get_option( 'sector_4_desc' ),
				),
			),
			'services'   => array(
				array( 'code' => '01 — DISCIPLINE', 'title' => amt_get_option( 'service_1_title' ) ),
				array( 'code' => '02 — DISCIPLINE', 'title' => amt_get_option( 'service_2_title' ) ),
				array( 'code' => '03 — DISCIPLINE', 'title' => amt_get_option( 'service_3_title' ) ),
				array( 'code' => '04 — DISCIPLINE', 'title' => amt_get_option( 'service_4_title' ) ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'amt_enqueue_frontend_assets' );

/**
 * Enqueue WP Admin Media Uploader & Settings UI Assets
 */
function amt_enqueue_admin_assets( $hook ) {
	$screen     = get_current_screen();
	$amt_cpts   = array( 'amt_project', 'amt_equipment', 'amt_client', 'amt_director', 'amt_career', 'amt_inquiry' );
	$is_amt_ui  = ( false !== strpos( (string) $hook, 'amt-settings' ) ) || ( $screen && in_array( $screen->post_type, $amt_cpts, true ) );

	if ( ! $is_amt_ui ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_style(
		'amt-admin-css',
		AMT_THEME_URI . '/assets/css/admin.css',
		array(),
		AMT_THEME_VERSION
	);
	wp_enqueue_script(
		'amt-admin-media',
		AMT_THEME_URI . '/assets/js/admin-media.js',
		array( 'jquery', 'wp-color-picker' ),
		AMT_THEME_VERSION,
		true
	);
}
add_action( 'admin_enqueue_scripts', 'amt_enqueue_admin_assets' );
