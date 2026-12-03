<?php
/**
 * Site Header — Floating Glassmorphic Pill Navbar, Brand Logo & Active Nav State
 *
 * @package AlMuqadamTameerat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$contact_url  = amt_get_page_url( 'contact-us', '/contact-us/' );
$logo_light   = AMT_THEME_URI . '/assets/images/brand/logo-light.webp';
$pl_enabled   = amt_is_feature_enabled( 'enable_preloader' );
$pl_mode      = amt_get_option( 'preloader_mode', 'session' );
$show_pl_here = $pl_enabled && ( 'homepage' !== $pl_mode || is_front_page() );
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php if ( $show_pl_here && 'session' === $pl_mode ) : ?>
	<script>try{if(sessionStorage.getItem('amt_preloader_seen')==='1'){document.documentElement.classList.add('amt-skip-preloader');}}catch(e){}</script>
	<?php endif; ?>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php if ( $show_pl_here ) : ?>
<!-- Architectural 4-Column Pillar Preloader -->
<div class="amt-preloader" id="amt-preloader" data-pl-mode="<?php echo esc_attr( $pl_mode ); ?>" aria-hidden="true">
	<div class="amt-pl-cols">
		<div class="amt-pl-col"></div>
		<div class="amt-pl-col"></div>
		<div class="amt-pl-col"></div>
		<div class="amt-pl-col"></div>
	</div>
	<div class="amt-pl-center">
		<img src="<?php echo esc_url( $logo_light ); ?>" alt="" class="amt-pl-logo" width="64" height="64" />
		<div class="amt-pl-brand">
			<strong><?php echo esc_html( amt_get_option( 'company_name' ) ); ?></strong>
			<span><?php echo esc_html( amt_get_option( 'company_sub' ) ); ?></span>
		</div>
		<div class="amt-pl-bar-track">
			<div class="amt-pl-bar-fill"></div>
		</div>
	</div>
</div>
<?php endif; ?>

<!-- Top Scroll Progress Bar -->
<div class="scroll-progress" aria-hidden="true">
	<div class="scroll-progress-bar"></div>
</div>

<!-- Floating Pill Header -->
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
				<span class="brand-emblem brand-emblem--img">
					<img src="<?php echo esc_url( $logo_light ); ?>" alt="<?php echo esc_attr( amt_get_option( 'company_full' ) ); ?> logo" width="36" height="36" />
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
				echo '<ul class="desktop-nav-list">';
				foreach ( amt_get_default_nav_items() as $item ) {
					$active_cls = ! empty( $item['active'] ) ? ' is-active' : '';
					echo '<li><a href="' . esc_url( $item['url'] ) . '" class="nav-link' . esc_attr( $active_cls ) . '">' . esc_html( $item['label'] ) . '</a></li>';
				}
				echo '</ul>';
			}
			?>
		</nav>

		<div class="header-actions">
			<a href="<?php echo esc_url( $contact_url ); ?>" class="btn-pill btn-pill--accent">
				<span><?php echo esc_html( amt_get_option( 'header_cta_text' ) ); ?></span>
				<?php echo amt_icon( 'arrow-up-right', 'amt-icon amt-icon--sm' ); ?>
			</a>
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
			$current_url  = trailingslashit( home_url( add_query_arg( array(), $GLOBALS['wp']->request ) ) );
			if ( has_nav_menu( 'primary' ) ) {
				$locations = get_nav_menu_locations();
				if ( ! empty( $locations['primary'] ) ) {
					$menu_items = wp_get_nav_menu_items( $locations['primary'] );
					if ( is_array( $menu_items ) ) {
						foreach ( $menu_items as $m_item ) {
							$is_curr = ( trailingslashit( (string) $m_item->url ) === $current_url );
							if ( ! $is_curr && is_singular( 'amt_project' ) && false !== stripos( (string) $m_item->url, '/projects' ) ) {
								$is_curr = true;
							}
							$mobile_links[] = array(
								'label'  => $m_item->title,
								'url'    => $m_item->url,
								'active' => $is_curr,
							);
						}
					}
				}
			}
			if ( empty( $mobile_links ) ) {
				$mobile_links = amt_get_default_nav_items();
			}
			foreach ( $mobile_links as $index => $m_link ) :
				$m_active = ! empty( $m_link['active'] ) ? ' is-active' : '';
				?>
				<a href="<?php echo esc_url( $m_link['url'] ); ?>" class="mobile-link<?php echo esc_attr( $m_active ); ?>">
					<span><?php echo esc_html( str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
					<?php echo esc_html( $m_link['label'] ); ?>
				</a>
			<?php endforeach; ?>
		</div>
		<div class="mobile-drawer-meta">
			<p><?php echo esc_html( amt_get_option( 'office_title' ) ); ?> • <?php echo esc_html( amt_get_option( 'office_phone' ) ); ?></p>
			<a href="<?php echo esc_url( $contact_url ); ?>" class="btn-pill btn-pill--accent">
				<span><?php echo esc_html( amt_get_option( 'header_cta_text' ) ); ?></span>
				<?php echo amt_icon( 'arrow-up-right', 'amt-icon amt-icon--sm' ); ?>
			</a>
		</div>
	</div>
</div>

<main id="smooth-wrapper">
