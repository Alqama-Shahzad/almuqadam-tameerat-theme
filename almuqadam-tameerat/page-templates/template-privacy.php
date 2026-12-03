<?php
/**
 * Template Name: Privacy Policy Page
 * Replaces the old misnamed HSE page with an authentic Privacy Policy.
 *
 * @package AlMuqadamTameerat
 */

get_header();
?>
<section class="page-hero">
	<div class="container">
		<span class="mono-label accent-text">LEGAL &amp; DATA PROTECTION</span>
		<h1 class="page-hero-title">PRIVACY POLICY</h1>
		<p class="page-hero-lead">How <?php echo esc_html( amt_get_option( 'company_full' ) ); ?> collects, protects, and uses information submitted through our website.</p>
	</div>
</section>

<section class="page-body-section">
	<div class="container prose-container">
		<?php
		$has_custom_content = false;
		while ( have_posts() ) :
			the_post();
			if ( trim( get_the_content() ) ) {
				$has_custom_content = true;
				the_content();
			}
		endwhile;

		if ( ! $has_custom_content ) :
			?>
			<h2>1. Information We Collect</h2>
			<p>When you submit a project consultation inquiry, tender request, or career application through <?php echo esc_html( home_url( '/' ) ); ?>, we collect the contact information you voluntarily provide—including your name, phone number, email address, and project or employment details.</p>

			<h2>2. How We Use Your Information</h2>
			<p>We use submitted details strictly to respond to project inquiries, evaluate tender scopes, process job applications, and coordinate communications from our Islamabad head office. We do not sell, rent, or trade your personal contact information to third parties.</p>

			<h2>3. Data Security &amp; Retention</h2>
			<p>Inquiry records are stored securely inside our administrative systems with restricted staff access and retained only as long as necessary to fulfill business communications or statutory obligations.</p>

			<h2>4. Contact Our Office</h2>
			<p>For questions regarding this Privacy Policy or to request removal of your submitted contact information, please email <a href="mailto:<?php echo esc_attr( amt_get_option( 'office_email' ) ); ?>"><?php echo esc_html( amt_get_option( 'office_email' ) ); ?></a> or call <?php echo esc_html( amt_get_option( 'office_phone' ) ); ?>.</p>

			<p style="margin-top:2rem;"><em>Looking for our Health, Safety &amp; Environment (H.S.E) Policy? View it on our <a href="<?php echo esc_url( amt_get_page_url( 'about-us', '#process' ) ); ?>#hse-policy">About Us &amp; HSE page</a>.</em></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
