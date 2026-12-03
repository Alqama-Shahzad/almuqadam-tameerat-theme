<?php
/**
 * Site Footer — 4-Column Architectural Footer + Watermark + Shared Modals
 *
 * @package AlMuqadamTameerat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$phone       = (string) amt_get_option( 'office_phone' );
$phone_tel   = preg_replace( '/[^0-9+]/', '', $phone );
$email       = amt_get_option( 'office_email' );
$hr_email    = amt_get_option( 'hr_email' );
$linkedin    = amt_get_option( 'linkedin_url' );
$contact_url = amt_get_page_url( 'contact-us', '/contact-us/' );
$logo_light  = AMT_THEME_URI . '/assets/images/brand/logo-light.webp';
?>
</main>

<!-- Architectural Watermark Footer -->
<footer class="site-footer" id="footer">
	<div class="container">
		<div class="footer-grid">
			<div class="footer-brand-col">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand-logo brand-logo--light">
					<span class="brand-emblem brand-emblem--img">
						<img src="<?php echo esc_url( $logo_light ); ?>" alt="<?php echo esc_attr( amt_get_option( 'company_full' ) ); ?> logo" width="38" height="38" loading="lazy" />
					</span>
					<span class="brand-text">
						<strong><?php echo esc_html( amt_get_option( 'company_name' ) ); ?></strong>
						<small><?php echo esc_html( amt_get_option( 'company_sub' ) ); ?></small>
					</span>
				</a>
				<p class="footer-tagline">
					<?php echo esc_html( amt_get_option( 'footer_tagline' ) ); ?>
				</p>
			</div>

			<div class="footer-col">
				<h4><?php esc_html_e( 'Navigation', 'almuqadam-tameerat' ); ?></h4>
				<?php
				if ( has_nav_menu( 'footer' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_class'     => 'footer-nav-list',
							'depth'          => 1,
							'fallback_cb'    => false,
						)
					);
				} else {
					foreach ( amt_get_default_nav_items() as $item ) {
						echo '<a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a>';
					}
				}
				?>
				<a href="<?php echo esc_url( amt_get_page_url( 'privacy-policy', '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'almuqadam-tameerat' ); ?></a>
			</div>

			<div class="footer-col">
				<h4><?php esc_html_e( 'Contact Details', 'almuqadam-tameerat' ); ?></h4>
				<p class="footer-icon-row"><?php echo amt_icon( 'map-pin', 'amt-icon amt-icon--sm' ); ?><span><?php echo nl2br( esc_html( amt_get_option( 'office_address' ) ) ); ?></span></p>
				<a href="tel:<?php echo esc_attr( $phone_tel ); ?>" class="footer-icon-row"><?php echo amt_icon( 'phone', 'amt-icon amt-icon--sm' ); ?><span><?php echo esc_html( $phone ); ?></span></a>
				<a href="mailto:<?php echo esc_attr( $email ); ?>" class="footer-icon-row"><?php echo amt_icon( 'mail', 'amt-icon amt-icon--sm' ); ?><span><?php echo esc_html( $email ); ?></span></a>
				<a href="mailto:<?php echo esc_attr( $hr_email ); ?>" class="footer-icon-row"><?php echo amt_icon( 'briefcase', 'amt-icon amt-icon--sm' ); ?><span>Careers: <?php echo esc_html( $hr_email ); ?></span></a>
			</div>

			<div class="footer-col">
				<h4><?php esc_html_e( 'Connect', 'almuqadam-tameerat' ); ?></h4>
				<?php if ( $linkedin ) : ?>
					<a href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener noreferrer">LinkedIn ↗</a>
				<?php endif; ?>
				<a href="<?php echo esc_url( $contact_url ); ?>"><?php esc_html_e( 'Request Tender / Quote ↗', 'almuqadam-tameerat' ); ?></a>
				<?php if ( amt_is_feature_enabled( 'enable_company_profile' ) && amt_get_option( 'company_profile_url' ) ) : ?>
					<a href="<?php echo esc_url( amt_get_option( 'company_profile_url' ) ); ?>" target="_blank" rel="noopener noreferrer" download>
						<?php echo esc_html( amt_get_option( 'company_profile_label' ) ?: 'Download Company Profile (PDF)' ); ?> ↓
					</a>
				<?php endif; ?>
				<span class="footer-region">Service Areas: <?php echo esc_html( amt_get_option( 'service_regions' ) ); ?></span>
			</div>
		</div>

		<div class="footer-legal-bar">
			<span><?php echo esc_html( amt_get_option( 'copyright_text' ) ); ?></span>
			<span><?php echo esc_html( amt_get_option( 'tagline' ) ); ?></span>
		</div>
	</div>

	<div class="footer-watermark" aria-hidden="true"><?php echo esc_html( amt_get_option( 'footer_watermark' ) ); ?></div>
</footer>

<!-- Shared Directory & Consultation Modal -->
<div class="modal-backdrop" id="modal-backdrop" aria-hidden="true">
	<div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="modal-title">
		<div class="modal-header">
			<div>
				<span class="mono-label accent-text" id="modal-eyebrow">DIRECTORY</span>
				<h3 id="modal-title">Modal Title</h3>
			</div>
			<button type="button" class="modal-close" id="modal-close" aria-label="<?php esc_attr_e( 'Close modal', 'almuqadam-tameerat' ); ?>">✕</button>
		</div>
		<div class="modal-body" id="modal-body"></div>
	</div>
</div>

<?php if ( amt_is_feature_enabled( 'enable_project_lightbox' ) ) : ?>
<!-- Full-Screen Gallery Lightbox -->
<div class="amt-lightbox" id="amt-lightbox" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Project Image Viewer">
	<button type="button" class="amt-lb-close" id="amt-lb-close" aria-label="Close lightbox">✕</button>
	<button type="button" class="amt-lb-nav amt-lb-prev" id="amt-lb-prev" aria-label="Previous image">‹</button>
	<figure class="amt-lb-figure">
		<img src="" alt="" id="amt-lb-img" />
		<figcaption>
			<span id="amt-lb-caption"></span>
			<span class="mono-label" id="amt-lb-counter"></span>
		</figcaption>
	</figure>
	<button type="button" class="amt-lb-nav amt-lb-next" id="amt-lb-next" aria-label="Next image">›</button>
</div>
<?php endif; ?>

<?php
if ( amt_is_feature_enabled( 'enable_whatsapp' ) ) :
	$wa_num = preg_replace( '/[^0-9]/', '', (string) amt_get_option( 'whatsapp_number' ) );
	$wa_msg = rawurlencode( (string) amt_get_option( 'whatsapp_message' ) );
	$wa_hrs = amt_get_option( 'office_hours' );
	if ( $wa_num ) :
		?>
		<a
			href="<?php echo esc_url( "https://wa.me/{$wa_num}?text={$wa_msg}" ); ?>"
			target="_blank"
			rel="noopener noreferrer"
			class="amt-whatsapp-fab"
			aria-label="<?php esc_attr_e( 'Chat with Al-Muqadam Tender Desk on WhatsApp', 'almuqadam-tameerat' ); ?>"
		>
			<span class="amt-wa-icon" aria-hidden="true">
				<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12.03 2C6.5 2 2 6.49 2 12c0 1.96.57 3.79 1.56 5.34L2 22l4.82-1.52A9.96 9.96 0 0 0 12.03 22C17.55 22 22 17.51 22 12S17.55 2 12.03 2zm5.77 14.12c-.24.68-1.42 1.3-1.95 1.38-.5.08-1.13.11-1.83-.11-.42-.14-.97-.32-1.67-.62-2.94-1.27-4.86-4.24-5.01-4.44-.15-.2-1.2-1.6-1.2-3.05 0-1.45.76-2.16 1.03-2.46.27-.3.59-.37.79-.37.2 0 .39 0 .56.01.18.01.42-.07.66.5.24.58.83 2.02.9 2.17.07.15.12.32.02.52-.1.2-.15.32-.3.5-.15.17-.31.38-.44.51-.15.15-.3.31-.13.61.17.3.76 1.25 1.63 2.03 1.12 1 2.07 1.31 2.36 1.46.3.15.47.12.64-.07.17-.2.74-.86.94-1.16.2-.3.4-.25.67-.15.27.1 1.72.81 2.02.96.3.15.49.22.56.35.07.12.07.72-.17 1.4z"/></svg>
			</span>
			<span class="amt-wa-text">
				<strong>WhatsApp Desk</strong>
				<?php if ( $wa_hrs ) : ?>
					<small><?php echo esc_html( $wa_hrs ); ?></small>
				<?php endif; ?>
			</span>
		</a>
		<?php
	endif;
endif;
?>

<?php wp_footer(); ?>
</body>
</html>
