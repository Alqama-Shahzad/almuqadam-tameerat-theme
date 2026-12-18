<?php
/**
 * WordPress Live Customizer Integration
 * Syncs directly with amt_theme_options so Customizer & AMT Settings stay unified.
 *
 * @package AlMuqadamTameerat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function amt_customize_register( $wp_customize ) {
	$defaults = amt_get_default_options();

	$wp_customize->add_panel(
		'amt_customizer_panel',
		array(
			'title'       => __( 'Al-Muqadam Theme Options', 'almuqadam-tameerat' ),
			'description' => __( 'Live visual customization for branding, hero, and contact info. For full multi-tab settings, see AMT Settings in the admin sidebar.', 'almuqadam-tameerat' ),
			'priority'    => 25,
		)
	);

	// Section 1: Colors & Branding
	$wp_customize->add_section(
		'amt_sec_branding',
		array(
			'title' => __( 'Theme Color Preset & Branding', 'almuqadam-tameerat' ),
			'panel' => 'amt_customizer_panel',
		)
	);

	$preset_choices = array();
	foreach ( amt_get_color_presets() as $slug => $preset ) {
		$preset_choices[ $slug ] = $preset['label'];
	}

	$wp_customize->add_setting(
		'amt_theme_options[color_preset]',
		array(
			'type'              => 'option',
			'default'           => $defaults['color_preset'],
			'sanitize_callback' => 'sanitize_key',
		)
	);
	$wp_customize->add_control(
		'amt_color_preset',
		array(
			'label'    => __( 'Theme Color Preset', 'almuqadam-tameerat' ),
			'section'  => 'amt_sec_branding',
			'settings' => 'amt_theme_options[color_preset]',
			'type'     => 'select',
			'choices'  => $preset_choices,
		)
	);

	$wp_customize->add_setting(
		'amt_theme_options[use_custom_accent]',
		array(
			'type'              => 'option',
			'default'           => $defaults['use_custom_accent'],
			'sanitize_callback' => function ( $val ) {
				return $val ? '1' : '0';
			},
		)
	);
	$wp_customize->add_control(
		'amt_use_custom_accent',
		array(
			'label'    => __( 'Override Preset Accent with Custom Color', 'almuqadam-tameerat' ),
			'section'  => 'amt_sec_branding',
			'settings' => 'amt_theme_options[use_custom_accent]',
			'type'     => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'amt_theme_options[accent_color]',
		array(
			'type'              => 'option',
			'default'           => $defaults['accent_color'],
			'sanitize_callback' => 'sanitize_hex_color',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Color_Control(
			$wp_customize,
			'amt_accent_color',
			array(
				'label'    => __( 'Custom Accent Color (optional)', 'almuqadam-tameerat' ),
				'section'  => 'amt_sec_branding',
				'settings' => 'amt_theme_options[accent_color]',
			)
		)
	);

	$text_controls = array(
		'amt_sec_branding' => array(
			'company_name'    => __( 'Brand Title', 'almuqadam-tameerat' ),
			'company_sub'     => __( 'Brand Subtitle', 'almuqadam-tameerat' ),
			'header_cta_text' => __( 'Header CTA Button Label', 'almuqadam-tameerat' ),
		),
		'amt_sec_hero'     => array(
			'hero_line_1'     => __( 'Hero Headline Line 1', 'almuqadam-tameerat' ),
			'hero_line_2'     => __( 'Hero Headline Line 2 (Accent)', 'almuqadam-tameerat' ),
			'hero_subtitle'   => __( 'Hero Subtitle', 'almuqadam-tameerat' ),
		),
		'amt_sec_contact'  => array(
			'office_phone'    => __( 'Telephone Number', 'almuqadam-tameerat' ),
			'office_email'    => __( 'Email Address', 'almuqadam-tameerat' ),
			'office_address'  => __( 'Office Street Address', 'almuqadam-tameerat' ),
		),
	);

	$wp_customize->add_section(
		'amt_sec_hero',
		array(
			'title' => __( 'Hero Headline & Background', 'almuqadam-tameerat' ),
			'panel' => 'amt_customizer_panel',
		)
	);

	$wp_customize->add_section(
		'amt_sec_contact',
		array(
			'title' => __( 'Office Contact Info', 'almuqadam-tameerat' ),
			'panel' => 'amt_customizer_panel',
		)
	);

	foreach ( $text_controls as $section_id => $fields ) {
		foreach ( $fields as $opt_key => $label ) {
			$wp_customize->add_setting(
				"amt_theme_options[{$opt_key}]",
				array(
					'type'              => 'option',
					'default'           => isset( $defaults[ $opt_key ] ) ? $defaults[ $opt_key ] : '',
					'sanitize_callback' => 'sanitize_textarea_field',
				)
			);
			$wp_customize->add_control(
				"amt_ctrl_{$opt_key}",
				array(
					'label'    => $label,
					'section'  => $section_id,
					'settings' => "amt_theme_options[{$opt_key}]",
					'type'     => ( false !== strpos( $opt_key, 'subtitle' ) || false !== strpos( $opt_key, 'address' ) ) ? 'textarea' : 'text',
				)
			);
		}
	}

	// Hero Background Image Picker in Customizer
	$wp_customize->add_setting(
		'amt_theme_options[hero_bg_image]',
		array(
			'type'              => 'option',
			'default'           => $defaults['hero_bg_image'],
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'amt_hero_bg_image',
			array(
				'label'    => __( 'Hero Background Photograph', 'almuqadam-tameerat' ),
				'section'  => 'amt_sec_hero',
				'settings' => 'amt_theme_options[hero_bg_image]',
			)
		)
	);
}
add_action( 'customize_register', 'amt_customize_register' );
