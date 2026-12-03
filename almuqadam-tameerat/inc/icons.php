<?php
/**
 * Clean Inline Architectural SVG Icon Library (Lucide-style 1.75px stroke)
 * Zero external icon-font latency; crisp at every DPI.
 *
 * @package AlMuqadamTameerat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function amt_icon( $name, $class = 'amt-icon' ) {
	$icons = array(
		'arrow-up-right' => '<path d="M7 17L17 7M17 7H8M17 7V16"/>',
		'arrow-right'    => '<path d="M5 12H19M19 12L13 6M19 12L13 18"/>',
		'arrow-down'     => '<path d="M12 5V19M12 19L6 13M12 19L18 13"/>',
		'chevron-left'   => '<path d="M15 18L9 12L15 6"/>',
		'chevron-right'  => '<path d="M9 18L15 12L9 6"/>',
		'map-pin'        => '<path d="M20 10C20 16 12 22 12 22S4 16 4 10A8 8 0 0 1 20 10Z"/><circle cx="12" cy="10" r="3"/>',
		'phone'          => '<path d="M22 16.92V19.92A2 2 0 0 1 19.82 21.92A19.79 19.79 0 0 1 11.19 18.85A19.5 19.5 0 0 1 5.19 12.85A19.79 19.79 0 0 1 2.12 4.18A2 2 0 0 1 4.11 2H7.11A2 2 0 0 1 9.11 3.72C9.24 4.68 9.47 5.62 9.81 6.53A2 2 0 0 1 9.36 8.64L8.09 9.91A16 16 0 0 0 14.09 15.91L15.36 14.64A2 2 0 0 1 17.47 14.19C18.38 14.53 19.32 14.76 20.28 14.89A2 2 0 0 1 22 16.92Z"/>',
		'mail'           => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 7L12 13L2 7"/>',
		'clock'          => '<circle cx="12" cy="12" r="10"/><path d="M12 6V12L16 14"/>',
		'building'       => '<rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22V18H15V22M8 6H8.01M16 6H16.01M12 6H12.01M12 10H12.01M12 14H12.01M16 10H16.01M16 14H16.01M8 10H8.01M8 14H8.01"/>',
		'home'           => '<path d="M3 10.5L12 3L21 10.5V20A1 1 0 0 1 20 21H4A1 1 0 0 1 3 20V10.5Z"/><path d="M9 21V13H15V21"/>',
		'route'          => '<circle cx="6" cy="19" r="3"/><path d="M9 19H17.5A3.5 3.5 0 0 0 17.5 12H6.5A3.5 3.5 0 0 1 6.5 5H15"/><circle cx="18" cy="5" r="3"/>',
		'droplets'       => '<path d="M7 16.3C7 18.9 9.2 21 12 21S17 18.9 17 16.3C17 13.5 12 6 12 6S7 13.5 7 16.3Z"/>',
		'shield-check'   => '<path d="M12 22S20 18 20 12V5L12 2L4 5V12C4 18 12 22 12 22Z"/><path d="M9 12L11 14L15 10"/>',
		'compass'        => '<circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/>',
		'truck'          => '<path d="M1 3H15V16H1V3Z"/><path d="M15 8H19L23 12V16H15V8Z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>',
		'check-circle'   => '<circle cx="12" cy="12" r="10"/><path d="M9 12L11 14L15 10"/>',
		'briefcase'      => '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5A2 2 0 0 0 14 3H10A2 2 0 0 0 8 5V7"/>',
		'calendar'       => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2V6M8 2V6M3 10H21"/>',
		'table'          => '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9H21M3 15H21M9 3V21"/>',
		'grid'           => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
		'search'         => '<circle cx="11" cy="11" r="8"/><path d="M21 21L16.65 16.65"/>',
		'file-down'      => '<path d="M14 2H6A2 2 0 0 0 4 4V20A2 2 0 0 0 6 22H18A2 2 0 0 0 20 20V8L14 2Z"/><path d="M14 2V8H20M12 18V12M9 15L12 18L15 15"/>',
		'hard-hat'       => '<path d="M2 18A1 1 0 0 0 3 19H21A1 1 0 0 0 22 18V16A2 2 0 0 0 20 14H4A2 2 0 0 0 2 16V18Z"/><path d="M10 10V5A1 1 0 0 1 11 4H13A1 1 0 0 1 14 5V10"/><path d="M4 14A8 8 0 0 1 10 6.3M20 14A8 8 0 0 0 14 6.3"/>',
		'award'          => '<circle cx="12" cy="8" r="6"/><path d="M15.477 12.89L17 22L12 19L7 22L8.523 12.89"/>',
		'globe'          => '<circle cx="12" cy="12" r="10"/><path d="M2 12H22M12 2A15.3 15.3 0 0 1 16 12A15.3 15.3 0 0 1 12 22A15.3 15.3 0 0 1 8 12A15.3 15.3 0 0 1 12 2Z"/>',
	);

	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}

	return '<svg class="' . esc_attr( $class ) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $icons[ $name ] . '</svg>';
}
