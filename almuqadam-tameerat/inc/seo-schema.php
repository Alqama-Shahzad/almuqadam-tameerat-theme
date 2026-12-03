<?php
/**
 * SEO JSON-LD Schema + Toggleable WhatsApp / LinkedIn Rich OpenGraph Previews
 *
 * @package AlMuqadamTameerat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function amt_output_seo_head() {
	$site_name = amt_get_option( 'company_full' );
	$og_title  = is_front_page()
		? $site_name . ' — ' . amt_get_option( 'tagline' )
		: wp_get_document_title();

	$og_desc = amt_get_option( 'hero_subtitle' );
	if ( is_singular() && ! is_front_page() ) {
		$queried_id = get_queried_object_id();
		$post_obj   = $queried_id ? get_post( $queried_id ) : null;
		if ( $post_obj ) {
			$raw_text = has_excerpt( $post_obj )
				? $post_obj->post_excerpt
				: wp_strip_all_tags( strip_shortcodes( (string) $post_obj->post_content ) );
			if ( trim( (string) $raw_text ) !== '' ) {
				$og_desc = $raw_text;
			}
		}
	}

	echo '<meta name="description" content="' . esc_attr( wp_trim_words( $og_desc, 28, '...' ) ) . '" />' . "\n";

	// Toggleable OpenGraph & Twitter/LinkedIn/WhatsApp Rich Previews
	if ( amt_is_feature_enabled( 'enable_opengraph' ) ) {
		$og_url = is_singular() ? get_permalink() : home_url( '/' );
		$og_img = '';

		if ( is_singular() && has_post_thumbnail() ) {
			$og_img = get_the_post_thumbnail_url( get_the_ID(), 'large' );
		}
		if ( ! $og_img ) {
			$og_img = amt_get_option( 'og_default_image' ) ?: amt_get_option( 'hero_bg_image' );
		}

		echo '<meta property="og:type" content="' . ( is_singular( 'amt_project' ) ? 'article' : 'website' ) . '" />' . "\n";
		echo '<meta property="og:site_name" content="' . esc_attr( $site_name ) . '" />' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( $og_title ) . '" />' . "\n";
		echo '<meta property="og:description" content="' . esc_attr( wp_trim_words( $og_desc, 28, '...' ) ) . '" />' . "\n";
		echo '<meta property="og:url" content="' . esc_url( $og_url ) . '" />' . "\n";
		if ( $og_img ) {
			echo '<meta property="og:image" content="' . esc_url( $og_img ) . '" />' . "\n";
			echo '<meta property="og:image:width" content="1200" />' . "\n";
			echo '<meta property="og:image:height" content="630" />' . "\n";
		}
		echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
		echo '<meta name="twitter:title" content="' . esc_attr( $og_title ) . '" />' . "\n";
		echo '<meta name="twitter:description" content="' . esc_attr( wp_trim_words( $og_desc, 28, '...' ) ) . '" />' . "\n";
		if ( $og_img ) {
			echo '<meta name="twitter:image" content="' . esc_url( $og_img ) . '" />' . "\n";
		}
	}

	// GeneralContractor JSON-LD Schema
	$schema = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'GeneralContractor',
		'name'       => $site_name,
		'url'        => home_url( '/' ),
		'telephone'  => amt_get_option( 'office_phone' ),
		'email'      => amt_get_option( 'office_email' ),
		'slogan'     => amt_get_option( 'tagline' ),
		'address'    => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => amt_get_option( 'office_address' ),
			'addressLocality' => 'Islamabad',
			'addressCountry'  => 'PK',
		),
		'areaServed' => array( 'Islamabad', 'Rawalpindi', 'Murree', 'Sialkot', 'Pakistan' ),
		'sameAs'     => array_values( array_filter( array( amt_get_option( 'linkedin_url' ) ) ) ),
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'amt_output_seo_head', 5 );
