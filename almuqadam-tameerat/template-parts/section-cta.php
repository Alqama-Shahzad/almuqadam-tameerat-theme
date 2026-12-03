<?php
/**
 * Homepage & Shared Section 09: Architectural 2-Column Split CTA Banner
 *
 * @package AlMuqadamTameerat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$phone         = (string) amt_get_option( 'office_phone' );
$phone_tel     = preg_replace( '/[^0-9+]/', '', $phone );
$email         = amt_get_option( 'office_email' );
$desk_tags     = amt_parse_csv_tags( amt_get_option( 'cta_desk_tags' ) );
$profile_on    = amt_is_feature_enabled( 'enable_company_profile' );
$profile_url   = amt_get_option( 'company_profile_url' );
$profile_label = amt_get_option( 'company_profile_label' ) ?: 'Company Profile (PDF)';
$office_hours  = amt_is_feature_enabled( 'enable_whatsapp' ) ? amt_get_option( 'office_hours' ) : '';
$contact_url   = amt_get_page_url( 'contact-us', '/contact-us/' );
?>
<section class="cta-banner">
	<div class="cta-banner-bg">
		<img src="<?php echo esc_url( amt_get_option( 'cta_bg_image' ) ); ?>" alt="Al-Muqadam civil construction project" loading="lazy" />
		<div class="cta-banner-overlay"></div>
	</div>
	<div class="container cta-grid">
		<div class="cta-main-col">
			<span class="mono-label accent-text reveal-up"><?php echo esc_html( amt_get_option( 'cta_eyebrow' ) ); ?></span>
			<h2 class="cta-title reveal-up">
				<?php echo nl2br( esc_html( amt_get_option( 'cta_title' ) ) ); ?>
			</h2>
			<p class="cta-copy reveal-up">
				<?php echo esc_html( amt_get_option( 'cta_copy' ) ); ?>
			</p>
			<div class="cta-actions reveal-up">
				<a href="<?php echo esc_url( $contact_url ); ?>" class="btn-pill btn-pill--accent">
					<span><?php echo esc_html( amt_get_option( 'cta_primary_btn' ) ); ?></span>
					<?php echo amt_icon( 'arrow-up-right', 'amt-icon amt-icon--sm' ); ?>
				</a>
				<?php if ( $profile_on && $profile_url ) : ?>
					<a href="<?php echo esc_url( $profile_url ); ?>" target="_blank" rel="noopener noreferrer" download class="btn-pill btn-pill--ghost">
						<?php echo amt_icon( 'file-down', 'amt-icon amt-icon--sm' ); ?>
						<span><?php echo esc_html( $profile_label ); ?></span>
					</a>
				<?php else : ?>
					<a href="tel:<?php echo esc_attr( $phone_tel ); ?>" class="btn-pill btn-pill--ghost">
						<?php echo amt_icon( 'phone', 'amt-icon amt-icon--sm' ); ?>
						<span>Call <?php echo esc_html( $phone ); ?></span>
					</a>
				<?php endif; ?>
			</div>
		</div>

		<aside class="cta-desk-card reveal-up" aria-label="<?php esc_attr_e( 'Direct Tender and Office Desk', 'almuqadam-tameerat' ); ?>">
			<div class="cta-desk-top">
				<span class="mono-label accent-text"><?php echo esc_html( amt_get_option( 'cta_desk_eyebrow' ) ); ?></span>
				<h3><?php echo esc_html( amt_get_option( 'office_title' ) ); ?></h3>
			</div>
			<div class="cta-desk-rows">
				<div class="cta-desk-row">
					<span class="mono-label icon-meta-label"><?php echo amt_icon( 'map-pin', 'amt-icon amt-icon--xs' ); ?> LOCATION</span>
					<p><?php echo esc_html( amt_get_option( 'office_address' ) ); ?></p>
				</div>
				<div class="cta-desk-row cta-desk-row--split">
					<div>
						<span class="mono-label icon-meta-label"><?php echo amt_icon( 'phone', 'amt-icon amt-icon--xs' ); ?> TELEPHONE</span>
						<a href="tel:<?php echo esc_attr( $phone_tel ); ?>"><?php echo esc_html( $phone ); ?></a>
					</div>
					<div>
						<span class="mono-label icon-meta-label"><?php echo amt_icon( 'mail', 'amt-icon amt-icon--xs' ); ?> EMAIL</span>
						<a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
					</div>
				</div>
				<?php if ( $office_hours ) : ?>
					<div class="cta-desk-row">
						<span class="mono-label icon-meta-label"><?php echo amt_icon( 'clock', 'amt-icon amt-icon--xs' ); ?> OFFICE HOURS</span>
						<p><?php echo esc_html( $office_hours ); ?></p>
					</div>
				<?php endif; ?>
			</div>
			<?php if ( ! empty( $desk_tags ) ) : ?>
				<div class="cta-desk-tags">
					<?php foreach ( $desk_tags as $tag ) : ?>
						<span><?php echo esc_html( $tag ); ?></span>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</aside>
	</div>
</section>
