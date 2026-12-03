<?php
/**
 * Site Header — Floating Glassmorphic Pill Navbar & Mobile Drawer
 *
 * @package AlMuqadamTameerat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Top Scroll Progress Bar -->
<div class="scroll-progress" aria-hidden="true">
	<div class="scroll-progress-bar"></div>
</div>

<!-- Floating Glassmorphic Pill Header -->
<header class="site-header" id="site-header">
	<div class="header-inner">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand-logo" aria-label="<?php echo esc_attr( amt_get_option( 'company_full' ) ); ?> Home">
			<?php if ( has_custom_logo() ) : ?>
				<?php
				$logo_id  = get_theme_mod( 'custom_logo' );
				$logo_url = wp_get_attachment_image_url( $logo_id, 'full' );
				?>
				<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( amt_get_option( 'company_full' ) ); ?>" class="brand-custom-logo" />
			<?php else : ?>
				<span class="brand-emblem">
					<svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
						<path d="M6 34L20 6L34 34H27.2L20 19.4L12.8 34H6Z" fill="currentColor"/>
						<path d="M15.5 34L20 24.5L24.5 34H15.5Z" fill="#EA580C"/>
					</svg>
				</span>
				<span class="brand-text">
					<strong><?php echo esc_html( amt_get_option( 'company_name' ) ); ?></strong>
					<small><?php echo esc_html( amt_get_option( 'company_sub' ) ); ?></small>
				</span>
			<?php endif; ?>
		</a>

		<nav class="desktop-nav" aria-label="<?php esc_attr_e( 'Primary Navigation', 'almuqadam-tameerat' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'desktop-nav-list',
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
			} else {
				foreach ( amt_get_default_nav_items() as $item ) {
					echo '<a href="' . esc_url( $item['url'] ) . '" class="nav-link">' . esc_html( $item['label'] ) . '</a>';
				}
			}
			?>
		</nav>

		<div class="header-actions">
			<button type="button" class="btn-pill btn-pill--accent magnetic-btn" data-open-quote>
				<span><?php echo esc_html( amt_get_option( 'header_cta_text' ) ); ?></span>
				<svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
					<path d="M5 15L15 5M15 5H7M15 5V13" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
				</svg>
			</button>
			<button type="button" class="mobile-menu-btn" id="mobile-menu-btn" aria-label="<?php esc_attr_e( 'Open menu', 'almuqadam-tameerat' ); ?>" aria-expanded="false">
				<span></span>
				<span></span>
			</button>
		</div>
	</div>
</header>

<!-- Mobile Fullscreen Drawer -->
<div class="mobile-drawer" id="mobile-drawer" aria-hidden="true">
	<div class="mobile-drawer-inner">
		<div class="mobile-drawer-links">
			<?php
			$mobile_links = array();
			if ( has_nav_menu( 'primary' ) ) {
				$locations = get_nav_menu_locations();
				if ( ! empty( $locations['primary'] ) ) {
					$menu_items = wp_get_nav_menu_items( $locations['primary'] );
					if ( is_array( $menu_items ) ) {
						foreach ( $menu_items as $m_item ) {
							$mobile_links[] = array(
								'label' => $m_item->title,
								'url'   => $m_item->url,
							);
						}
					}
				}
			}
			if ( empty( $mobile_links ) ) {
				$mobile_links = amt_get_default_nav_items();
			}
			foreach ( $mobile_links as $index => $m_link ) :
				?>
				<a href="<?php echo esc_url( $m_link['url'] ); ?>" class="mobile-link">
					<span><?php echo esc_html( str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
					<?php echo esc_html( $m_link['label'] ); ?>
				</a>
			<?php endforeach; ?>
		</div>
		<div class="mobile-drawer-meta">
			<p><?php echo esc_html( amt_get_option( 'office_title' ) ); ?> • <?php echo esc_html( amt_get_option( 'office_phone' ) ); ?></p>
			<button type="button" class="btn-pill btn-pill--accent" data-open-quote>
				<?php echo esc_html( amt_get_option( 'header_cta_text' ) ); ?>
			</button>
		</div>
	</div>
</div>

<main id="smooth-wrapper">
