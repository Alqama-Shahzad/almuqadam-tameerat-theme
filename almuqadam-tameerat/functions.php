<?php
/**
 * Al-Muqadam Tameerat (Pvt) Ltd — Theme Bootstrap & Helpers
 *
 * @package AlMuqadamTameerat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AMT_THEME_VERSION', '1.3.1' );
define( 'AMT_THEME_DIR', get_template_directory() );
define( 'AMT_THEME_URI', get_template_directory_uri() );

/**
 * 3 Built-in Corporate Theme Color Presets (Option 2 Balanced Light Hybrid)
 */
function amt_get_color_presets() {
	return array(
		'amber'  => array(
			'label'            => 'Industrial Amber & Warm Stone',
			'desc'             => 'Crisp white & warm alabaster surfaces with signal construction orange accents and refined slate anchors.',
			'swatches'         => array( '#F6F5F1', '#FFFFFF', '#EA580C', '#15181E' ),
			'bg_light'         => '#f6f5f1',
			'bg_surface'       => '#eceae4',
			'bg_dark'          => '#15181e',
			'bg_dark_elevated' => '#1e222b',
			'footer_bg'        => '#0f1217',
			'accent'           => '#ea580c',
			'accent_hover'     => '#c2410c',
			'accent_soft'      => 'rgba(234, 88, 12, 0.12)',
			'accent_secondary' => '#ea580c',
			'text_dark'        => '#14161a',
			'text_muted_dark'  => '#585a60',
			'hero_scrim_top'   => 'rgba(21, 24, 30, 0.52)',
			'hero_scrim_mid'   => 'rgba(21, 24, 30, 0.30)',
			'hero_scrim_bot'   => 'rgba(21, 24, 30, 0.78)',
			'cta_scrim_start'  => 'rgba(21, 24, 30, 0.90)',
			'cta_scrim_end'    => 'rgba(21, 24, 30, 0.68)',
		),
		'navy'   => array(
			'label'            => 'Sovereign Navy & Architectural Brass',
			'desc'             => 'Daylight mist & pure white surfaces paired with defense-grade royal navy anchors and brushed brass accents.',
			'swatches'         => array( '#F3F6FA', '#FFFFFF', '#B8862B', '#0F223D' ),
			'bg_light'         => '#f3f6fa',
			'bg_surface'       => '#e6ecf4',
			'bg_dark'          => '#0f223d',
			'bg_dark_elevated' => '#173054',
			'footer_bg'        => '#091527',
			'accent'           => '#b8862b',
			'accent_hover'     => '#9a6e1e',
			'accent_soft'      => 'rgba(184, 134, 43, 0.14)',
			'accent_secondary' => '#1c4276',
			'text_dark'        => '#0e1b2e',
			'text_muted_dark'  => '#4e5d73',
			'hero_scrim_top'   => 'rgba(15, 34, 61, 0.56)',
			'hero_scrim_mid'   => 'rgba(15, 34, 61, 0.34)',
			'hero_scrim_bot'   => 'rgba(15, 34, 61, 0.82)',
			'cta_scrim_start'  => 'rgba(15, 34, 61, 0.92)',
			'cta_scrim_end'    => 'rgba(15, 34, 61, 0.72)',
		),
		'forest' => array(
			'label'            => 'Margalla Forest & Terracotta',
			'desc'             => 'Limestone ivory surfaces with deep Islamabad pine-green authority and subtle warm terracotta highlights.',
			'swatches'         => array( '#F4F6F3', '#FFFFFF', '#14533C', '#C26D3A' ),
			'bg_light'         => '#f4f6f3',
			'bg_surface'       => '#e7ece7',
			'bg_dark'          => '#10241d',
			'bg_dark_elevated' => '#18342a',
			'footer_bg'        => '#091712',
			'accent'           => '#14533c',
			'accent_hover'     => '#0e3d2c',
			'accent_soft'      => 'rgba(20, 83, 60, 0.12)',
			'accent_secondary' => '#c26d3a',
			'text_dark'        => '#111f1a',
			'text_muted_dark'  => '#4f6059',
			'hero_scrim_top'   => 'rgba(16, 36, 29, 0.54)',
			'hero_scrim_mid'   => 'rgba(16, 36, 29, 0.32)',
			'hero_scrim_bot'   => 'rgba(16, 36, 29, 0.80)',
			'cta_scrim_start'  => 'rgba(16, 36, 29, 0.91)',
			'cta_scrim_end'    => 'rgba(16, 36, 29, 0.70)',
		),
	);
}

/**
 * Return active color palette token map (with optional custom accent override).
 */
function amt_get_active_palette() {
	$presets = amt_get_color_presets();
	$slug    = amt_get_option( 'color_preset', 'amber' );
	$palette = isset( $presets[ $slug ] ) ? $presets[ $slug ] : $presets['amber'];

	if ( amt_is_feature_enabled( 'use_custom_accent' ) ) {
		$custom_hex = sanitize_hex_color( amt_get_option( 'accent_color', '' ) );
		if ( $custom_hex ) {
			$palette['accent']       = $custom_hex;
			$palette['accent_hover'] = $custom_hex;
		}
	}

	return $palette;
}

/**
 * Append active palette class to body_class().
 */
function amt_palette_body_class( $classes ) {
	$slug      = sanitize_key( amt_get_option( 'color_preset', 'amber' ) );
	$classes[] = 'amt-preset-' . ( $slug ?: 'amber' );
	return $classes;
}
add_filter( 'body_class', 'amt_palette_body_class' );

/**
 * Extract an 11-character YouTube Video ID from any YouTube URL or raw ID.
 */
function amt_extract_youtube_id( $input ) {
	$input = trim( (string) $input );
	if ( '' === $input ) {
		return '';
	}
	if ( preg_match( '/^[A-Za-z0-9_-]{11}$/', $input ) ) {
		return $input;
	}
	if ( preg_match( '/(?:youtube(?:-nocookie)?\.com\/(?:watch\?(?:.*&)?v=|embed\/|v\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/i', $input, $m ) ) {
		return $m[1];
	}
	return '';
}

/**
 * Default theme options — ensures the entire site renders with complete
 * Al-Muqadam Tameerat content out-of-the-box even before editing.
 */
function amt_get_default_options() {
	$img = AMT_THEME_URI . '/assets/images';

	return array(
		// Branding & Global
		'company_name'         => 'AL-MUQADAM',
		'company_sub'          => 'TAMEERAT (PVT) LTD',
		'company_full'         => 'Al-Muqadam Tameerat (Pvt) Ltd',
		'tagline'              => 'We Build. We Serve.',
		'color_preset'         => 'amber',
		'use_custom_accent'    => '0',
		'accent_color'         => '#ea580c',
		'header_cta_text'      => 'Request Quote',
		'footer_tagline'       => 'We Build. We Serve. Delivering residential, commercial, institutional, and civil infrastructure across Islamabad, Rawalpindi & Pakistan.',
		'footer_watermark'     => 'AL-MUQADAM',
		'copyright_text'       => '© ' . gmdate( 'Y' ) . ' Al-Muqadam Tameerat (Pvt) Ltd. All rights reserved.',

		// Contact & Office
		'office_title'         => 'Islamabad Head Office',
		'office_address'       => 'Office 13, 3rd Floor, AMS Tower, Gulberg Trade Center, Business Park, Gulberg Greens, Islamabad',
		'office_phone'         => '+92-51-6100022',
		'office_email'         => 'info@almuqadam.com',
		'hr_email'             => 'hr@almuqadam.com',
		'linkedin_url'         => 'https://www.linkedin.com/company/almuqadamtameerat',
		'service_regions'      => 'Islamabad • Rawalpindi • Murree • Sialkot',
		'map_embed_url'        => 'https://www.google.com/maps?q=Gulberg+Greens+Islamabad+Pakistan&output=embed',

		// Hero Section
		'hero_eyebrow_left'    => 'ISLAMABAD • RAWALPINDI • MURREE • SIALKOT',
		'hero_eyebrow_right'   => 'CIVIL • DEFENSE • INFRASTRUCTURE CONTRACTORS',
		'hero_line_1'          => 'WE BUILD.',
		'hero_line_2'          => 'WE SERVE.',
		'hero_subtitle'        => 'Al-Muqadam Tameerat (Pvt) Ltd delivers precision civil infrastructure, defense facilities, institutional complexes, and commercial developments engineered to endure across Pakistan.',
		'hero_bg_type'         => 'image',
		'hero_bg_image'        => $img . '/hero-construction.jpg',
		'hero_bg_video'        => '',
		'hero_bg_youtube'      => '',
		'hero_overlay_opacity' => '55',
		'hero_primary_cta'     => 'Explore 13+ Projects',
		'hero_secondary_cta'   => 'Schedule Consultation',
		'hero_kpi_1_val'       => '13',
		'hero_kpi_1_suffix'    => '+',
		'hero_kpi_1_label'     => 'Completed Defense, Institutional & Civil Projects',
		'hero_kpi_2_val'       => '16',
		'hero_kpi_2_suffix'    => '',
		'hero_kpi_2_label'     => 'Owned Heavy Machinery & Earthmoving Units',
		'hero_kpi_3_val'       => 'E-9 & RWP',
		'hero_kpi_3_label'     => 'Active Footprint Across Islamabad, Rawalpindi & Sialkot',

		// About / Manifesto Section
		'about_manifesto_pre'  => 'FROM DEFENSE GARRISONS TO MODERN URBAN INFRASTRUCTURE, WE DELIVER',
		'about_manifesto_hi'   => 'PRECISION ENGINEERING',
		'about_manifesto_post' => 'BUILT FOR GENERATIONS.',
		'about_image'          => $img . '/tower-crane-site.jpg',
		'about_badge_label'    => 'HEADQUARTERS',
		'about_badge_title'    => 'Gulberg Greens Business Park, Islamabad',
		'about_lead'           => 'Headquartered in Islamabad, Al-Muqadam Tameerat (Pvt) Ltd combines veteran military leadership, qualified civil & electrical engineers, and an in-house heavy machinery fleet to execute complex turnkey projects on schedule.',
		'about_body'           => 'Whether constructing 192-man barracks at Chaklala Garrison, laying multi-kilometer premix roads in Sector E-9, or engineering 100,000-gallon water storage systems at EME College, every site operates under strict Health, Safety & Environment (HSE) standards.',
		'about_stat_1_val'     => '13',
		'about_stat_1_suffix'  => '+',
		'about_stat_1_label'   => 'Major Projects Delivered',
		'about_stat_2_val'     => '16',
		'about_stat_2_suffix'  => '',
		'about_stat_2_label'   => 'Owned Heavy Machines',
		'about_stat_3_val'     => '06',
		'about_stat_3_suffix'  => '',
		'about_stat_3_label'   => 'Tier-1 Institutional Clients',
		'about_stat_4_val'     => '100',
		'about_stat_4_suffix'  => '%',
		'about_stat_4_label'   => 'HSE Compliance Focus',

		// Sector Focus Tabs
		'sector_1_title'       => 'Defense & Institutional',
		'sector_1_desc'        => 'Turnkey barracks, Married Officers Quarters (MOQs), hostels, and skill development centers delivered for MES, PAFWA, and Army Housing.',
		'sector_2_title'       => 'Roads & Civil',
		'sector_2_desc'        => 'Machine-laid premix asphalt road networks, residential colony streets, grading, and heavy earthmoving across Islamabad and Rawalpindi.',
		'sector_3_title'       => 'Water & Utilities',
		'sector_3_desc'        => '100,000-gallon RCC water reservoirs, 40HP pumping stations, multi-kilometer GI/HDPE pipelines, and HT power cable upgradation.',
		'sector_4_title'       => 'Residential & Commercial',
		'sector_4_desc'        => 'Custom residences, modern corporate offices, and retail spaces built with disciplined timelines and certified structural quality.',

		// 4 Core Services
		'services_heading'     => "ENGINEERED SOLUTIONS\nACROSS FOUR PILLARS",
		'services_intro'       => 'From structural excavation and heavy asphalt paving to high-voltage cabling and turnkey architectural handover — every discipline managed under one accountable roof.',
		'service_1_title'      => 'Residential Developments',
		'service_1_tag'        => 'RESIDENTIAL',
		'service_1_desc'       => 'Custom residences, multi-unit hostels, Married Officers Quarters (MOQs), and complete colony renovations crafted with durable structural finishes.',
		'service_1_chips'      => 'Custom Homes, MOQs & Hostels, Turnkey Finishes',
		'service_1_image'      => $img . '/tower-crane-site.jpg',
		'service_2_title'      => 'Commercial & Institutional',
		'service_2_tag'        => 'COMMERCIAL',
		'service_2_desc'       => 'Modern office complexes, training centers like PAFWA PSDC E-9, barracks, and retail environments engineered for functionality and longevity.',
		'service_2_chips'      => 'Office Buildings, Training Centers, Defense Facilities',
		'service_2_image'      => $img . '/project-institutional.jpg',
		'service_3_title'      => 'Civil & Road Infrastructure',
		'service_3_tag'        => 'INFRASTRUCTURE',
		'service_3_desc'       => 'Premix asphalt roadways, colony street networks, earthwork grading, storm drainage, and heavy civil earthmoving across Islamabad, Rawalpindi & Murree.',
		'service_3_chips'      => 'Premix Asphalt, Earthwork & Grading, Colony Networks',
		'service_3_image'      => $img . '/project-infrastructure.jpg',
		'service_4_title'      => 'Industrial & Utility Systems',
		'service_4_tag'        => 'UTILITIES',
		'service_4_desc'       => '100,000-gallon RCC water tanks, 40HP pumping stations, GI & HDPE pipelines, and HT electrical cable upgradation for high-demand sites.',
		'service_4_chips'      => 'Water Tanks & Pumps, GI / HDPE Pipelines, HT Cabling',
		'service_4_image'      => $img . '/excavator-site.jpg',

		// Process & HSE Policy
		'process_heading'      => 'FROM TENDER TO HANDOVER',
		'process_intro'        => 'Structured project controls, strict statutory & HSE compliance, and hands-on director oversight ensure predictable delivery on every contract.',
		'step_1_title'         => 'Survey & Engineering',
		'step_1_desc'          => 'Site feasibility, BOQ verification, Primavera scheduling, and structural detailing before breaking ground.',
		'step_2_title'         => 'Rapid Mobilization',
		'step_2_desc'          => 'Direct deployment of our owned excavators, dozers, dumpers, and certified site engineers within days.',
		'step_3_title'         => 'HSE & Quality Control',
		'step_3_desc'          => 'Zero-compromise Health, Safety & Environment protocols, routine site audits, and material lab testing.',
		'step_4_title'         => 'On-Time Handover',
		'step_4_desc'          => 'Rigorous snag inspection, utility commissioning, and documented handover to defense and corporate clients.',
		'hse_heading'          => 'Safety First on Every Work Site',
		'hse_body'             => 'Al-Muqadam Tameerat (Pvt) Ltd places Health, Safety, and Environmental protection at the core of all construction activities. Every engineer, supervisor, and subcontractor operates under documented risk assessment, PPE enforcement, and statutory compliance across all project zones.',
		'hse_badges'           => 'Zero-Incident Target, PPE Enforced, 24/7 Site Supervision',

		// CTA Section
		'cta_eyebrow'          => 'PROJECT INQUIRIES & TENDERS',
		'cta_title'            => "BUILT TO SPECIFICATION.\nDELIVERED ON SCHEDULE.",
		'cta_copy'             => 'Partner with Al-Muqadam Tameerat (Pvt) Ltd for residential, commercial, defense, and civil infrastructure contracts across Islamabad, Rawalpindi, Murree, and Sialkot.',
		'cta_bg_image'         => $img . '/project-infrastructure.jpg',
		'cta_primary_btn'      => 'Request Project Proposal',
		'cta_desk_eyebrow'     => 'DIRECT TENDER & ENGINEERING DESK',
		'cta_desk_tags'        => 'BOQ & Tender Review, Turnkey Civil, Own Fleet Ready',

		// Modular Feature Toggles (1 = ON, 0 = OFF) & Settings
		'enable_file_uploads'          => '1',
		'enable_company_profile'       => '1',
		'company_profile_url'          => '',
		'company_profile_label'        => 'Company Profile (PDF)',
		'enable_whatsapp'              => '1',
		'whatsapp_number'              => '+92516100022',
		'whatsapp_message'             => 'Assalam-o-Alaikum, I would like to discuss a construction project or tender with Al-Muqadam Tameerat (Pvt) Ltd.',
		'office_hours'                 => 'Mon – Sat: 9:00 AM – 6:00 PM',
		'enable_project_lightbox'      => '1',
		'enable_before_after'          => '1',
		'enable_lead_crm'              => '1',
		'enable_equipment_view_toggle' => '1',
		'use_local_vendor_js'          => '1',
		'enable_smooth_scroll'         => '1',
		'enable_preloader'             => '1',
		'preloader_mode'               => 'session',
		'enable_opengraph'             => '1',
		'og_default_image'             => $img . '/hero-construction.jpg',
	);
}

/**
 * Check if a modular theme feature is enabled ('1' = true, '0' = false).
 */
function amt_is_feature_enabled( $feature_key ) {
	return '1' === (string) amt_get_option( $feature_key, '1' );
}

/**
 * Retrieve a saved option with automatic default fallback.
 */
function amt_get_option( $key, $fallback = null ) {
	$defaults = amt_get_default_options();
	$saved    = get_option( 'amt_theme_options', array() );

	if ( is_array( $saved ) && isset( $saved[ $key ] ) && '' !== $saved[ $key ] ) {
		return $saved[ $key ];
	}

	if ( null !== $fallback ) {
		return $fallback;
	}

	return isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
}

/**
 * Clean comma-separated list into trimmed non-empty array.
 */
function amt_parse_csv_tags( $raw ) {
	$parts = array_map( 'trim', explode( ',', (string) $raw ) );
	return array_values( array_filter( $parts ) );
}

/**
 * Resolve page URL by slug with homepage section anchor fallback.
 */
function amt_get_page_url( $slug, $fallback_anchor = '#hero' ) {
	$page = get_page_by_path( $slug );
	if ( $page && 'publish' === $page->post_status ) {
		return get_permalink( $page->ID );
	}
	return home_url( '/' ) . ltrim( $fallback_anchor, '/' );
}

/**
 * Theme Setup
 */
function amt_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 260,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Header Navigation', 'almuqadam-tameerat' ),
			'footer'  => __( 'Footer Navigation', 'almuqadam-tameerat' ),
		)
	);

	add_image_size( 'amt-project-card', 960, 620, true );
	add_image_size( 'amt-director-avatar', 240, 240, true );
}
add_action( 'after_setup_theme', 'amt_theme_setup' );

/**
 * Clean fallback navigation links with accurate active state detection.
 */
function amt_get_default_nav_items() {
	return array(
		array( 'slug' => 'about-us', 'label' => 'About', 'url' => amt_get_page_url( 'about-us', '#about' ), 'active' => is_page( 'about-us' ) ),
		array( 'slug' => 'services', 'label' => 'Services', 'url' => amt_get_page_url( 'services', '#services' ), 'active' => is_page( 'services' ) ),
		array( 'slug' => 'projects', 'label' => 'Projects', 'url' => amt_get_page_url( 'projects', '#projects' ), 'active' => is_page( 'projects' ) || is_singular( 'amt_project' ) ),
		array( 'slug' => 'equipments', 'label' => 'Equipment', 'url' => amt_get_page_url( 'equipments', '#fleet' ), 'active' => is_page( 'equipments' ) ),
		array( 'slug' => 'careers', 'label' => 'Careers', 'url' => amt_get_page_url( 'careers', '#process' ), 'active' => is_page( 'careers' ) || is_singular( 'amt_career' ) ),
		array( 'slug' => 'contact-us', 'label' => 'Contact', 'url' => amt_get_page_url( 'contact-us', '#footer' ), 'active' => is_page( 'contact-us' ) ),
	);
}

/**
 * Add nav-link + is-active classes to WordPress menu anchor tags in header.
 */
function amt_nav_link_attributes( $atts, $item, $args ) {
	if ( isset( $args->theme_location ) && 'primary' === $args->theme_location ) {
		$classes = array( 'nav-link' );
		if ( ! empty( $item->classes ) && is_array( $item->classes ) ) {
			$active_markers = array( 'current-menu-item', 'current_page_item', 'current-menu-ancestor', 'current_page_parent' );
			if ( array_intersect( $active_markers, $item->classes ) ) {
				$classes[] = 'is-active';
			}
		}
		$atts['class'] = trim( ( isset( $atts['class'] ) ? $atts['class'] . ' ' : '' ) . implode( ' ', $classes ) );
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'amt_nav_link_attributes', 10, 3 );

/**
 * Highlight "Projects" or "Careers" nav item when viewing single CPT posts.
 */
function amt_highlight_cpt_menu_items( $classes, $item ) {
	if ( is_singular( 'amt_project' ) ) {
		$projects_page = get_page_by_path( 'projects' );
		if ( $projects_page && (int) $item->object_id === (int) $projects_page->ID ) {
			$classes[] = 'current-menu-item';
		}
	} elseif ( is_singular( 'amt_career' ) ) {
		$careers_page = get_page_by_path( 'careers' );
		if ( $careers_page && (int) $item->object_id === (int) $careers_page->ID ) {
			$classes[] = 'current-menu-item';
		}
	}
	return $classes;
}
add_filter( 'nav_menu_css_class', 'amt_highlight_cpt_menu_items', 10, 2 );

/**
 * Load Core Theme Modules
 */
$amt_modules = array(
	'/inc/icons.php',
	'/inc/enqueue.php',
	'/inc/custom-post-types.php',
	'/inc/meta-boxes.php',
	'/inc/theme-options.php',
	'/inc/customizer.php',
	'/inc/form-handler.php',
	'/inc/demo-seeder.php',
	'/inc/seo-schema.php',
);

foreach ( $amt_modules as $module ) {
	$path = AMT_THEME_DIR . $module;
	if ( file_exists( $path ) ) {
		require_once $path;
	}
}
