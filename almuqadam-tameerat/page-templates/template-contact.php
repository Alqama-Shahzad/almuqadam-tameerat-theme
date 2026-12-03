<?php
/**
 * Template Name: Contact Us Page
 *
 * @package AlMuqadamTameerat
 */

get_header();

$phone        = (string) amt_get_option( 'office_phone' );
$phone_tel    = preg_replace( '/[^0-9+]/', '', $phone );
$email        = amt_get_option( 'office_email' );
$hr_email     = amt_get_option( 'hr_email' );
$map_url      = amt_get_option( 'map_embed_url' );
$office_hours = amt_is_feature_enabled( 'enable_whatsapp' ) ? amt_get_option( 'office_hours' ) : '';
$uploads_on   = amt_is_feature_enabled( 'enable_file_uploads' );
?>
<section class="page-hero">
	<div class="container">
		<span class="mono-label accent-text">CONTACT &amp; TENDERS</span>
		<h1 class="page-hero-title">GET IN TOUCH</h1>
		<p class="page-hero-lead">Reach our Islamabad engineering headquarters for tender invitations, BOQ assessments, commercial builds, and civil infrastructure contracts.</p>
	</div>
</section>

<section class="page-body-section">
	<div class="container contact-page-grid">
		<div class="contact-info-stack">
			<div class="contact-info-card">
				<span class="mono-label accent-text icon-meta-label"><?php echo amt_icon( 'map-pin', 'amt-icon amt-icon--xs' ); ?> HEADQUARTERS</span>
				<h3><?php echo esc_html( amt_get_option( 'office_title' ) ); ?></h3>
				<p><?php echo nl2br( esc_html( amt_get_option( 'office_address' ) ) ); ?></p>
				<?php if ( $office_hours ) : ?>
					<p class="contact-inline-meta"><?php echo amt_icon( 'clock', 'amt-icon amt-icon--sm accent-text' ); ?> <span><strong>Office Hours:</strong> <?php echo esc_html( $office_hours ); ?></span></p>
				<?php endif; ?>
			</div>
			<div class="contact-info-card">
				<span class="mono-label accent-text icon-meta-label"><?php echo amt_icon( 'phone', 'amt-icon amt-icon--xs' ); ?> DIRECT COMMUNICATIONS</span>
				<p class="contact-inline-meta"><?php echo amt_icon( 'phone', 'amt-icon amt-icon--sm' ); ?> <span><strong>Phone:</strong> <a href="tel:<?php echo esc_attr( $phone_tel ); ?>"><?php echo esc_html( $phone ); ?></a></span></p>
				<p class="contact-inline-meta"><?php echo amt_icon( 'mail', 'amt-icon amt-icon--sm' ); ?> <span><strong>General &amp; Tenders:</strong> <a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a></span></p>
				<p class="contact-inline-meta"><?php echo amt_icon( 'briefcase', 'amt-icon amt-icon--sm' ); ?> <span><strong>HR &amp; Careers:</strong> <a href="mailto:<?php echo esc_attr( $hr_email ); ?>"><?php echo esc_html( $hr_email ); ?></a></span></p>
			</div>
			<div class="contact-info-card">
				<span class="mono-label accent-text icon-meta-label"><?php echo amt_icon( 'globe', 'amt-icon amt-icon--xs' ); ?> OPERATIONAL REGIONS</span>
				<p><?php echo esc_html( amt_get_option( 'service_regions' ) ); ?> &amp; Nationwide Mobilization</p>
			</div>
		</div>

		<div class="inline-form-card">
			<span class="mono-label accent-text">SEND AN INQUIRY</span>
			<h3>Request Project Consultation</h3>
			<form class="quote-form amt-ajax-form" data-source="Contact Us Page" enctype="multipart/form-data">
				<input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off" style="display:none;" aria-hidden="true" />
				<div class="quote-form-row">
					<div class="form-field">
						<label for="ct-name">Full Name *</label>
						<input id="ct-name" name="name" type="text" required placeholder="e.g. Tariq Mahmood" />
					</div>
					<div class="form-field">
						<label for="ct-phone">Phone / WhatsApp *</label>
						<input id="ct-phone" name="phone" type="tel" required placeholder="+92-300-0000000" />
					</div>
				</div>
				<div class="quote-form-row">
					<div class="form-field">
						<label for="ct-email">Email Address *</label>
						<input id="ct-email" name="email" type="email" required placeholder="name@company.com" />
					</div>
					<div class="form-field">
						<label for="ct-sector">Project Category</label>
						<select id="ct-sector" name="sector">
							<option>Commercial / Institutional Building</option>
							<option>Residential / Housing Society</option>
							<option>Roads &amp; Civil Infrastructure</option>
							<option>Water Supply / HT Electrical</option>
						</select>
					</div>
				</div>
				<div class="form-field">
					<label for="ct-msg">Project Scope &amp; Location *</label>
					<textarea id="ct-msg" name="message" rows="5" required placeholder="Share project location, scope, and timeline..."></textarea>
				</div>
				<?php if ( $uploads_on ) : ?>
					<div class="form-field">
						<label for="ct-file">Attach BOQ / Tender Brief (Optional — PDF, DOCX, XLSX, max 5MB)</label>
						<input id="ct-file" name="attachment" type="file" accept=".pdf,.doc,.docx,.xls,.xlsx" class="amt-file-input" />
					</div>
				<?php endif; ?>
				<button type="submit" class="btn-pill btn-pill--accent" style="justify-self:start;">
					<span>Submit Consultation Request</span>
				</button>
				<div class="amt-form-feedback" aria-live="polite"></div>
			</form>
		</div>
	</div>

	<?php if ( $map_url ) : ?>
		<div class="container" style="margin-top:3rem;">
			<div class="contact-map-frame">
				<iframe
					src="<?php echo esc_url( $map_url ); ?>"
					title="Al-Muqadam Tameerat Islamabad Office Map"
					loading="lazy"
					referrerpolicy="no-referrer-when-downgrade"
					allowfullscreen
				></iframe>
			</div>
		</div>
	<?php endif; ?>
</section>
<?php
get_footer();
