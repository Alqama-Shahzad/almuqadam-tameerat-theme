<?php
/**
 * Template Name: Careers Page
 *
 * @package AlMuqadamTameerat
 */

get_header();

$today      = gmdate( 'Y-m-d' );
$jobs_query = new WP_Query(
	array(
		'post_type'      => 'amt_career',
		'posts_per_page' => 30,
		'post_status'    => 'publish',
		'orderby'        => 'date',
		'order'          => 'DESC',
	)
);

$active_jobs = array();
if ( $jobs_query->have_posts() ) {
	while ( $jobs_query->have_posts() ) {
		$jobs_query->the_post();
		$deadline = get_post_meta( get_the_ID(), '_amt_career_deadline', true );
		if ( $deadline && $deadline < $today ) {
			continue; // Auto-hide expired vacancies instead of showing dead 2023 posts
		}
		$active_jobs[] = array(
			'title'    => get_the_title(),
			'dept'     => get_post_meta( get_the_ID(), '_amt_career_dept', true ) ?: 'Engineering',
			'location' => get_post_meta( get_the_ID(), '_amt_career_location', true ) ?: 'Islamabad / Rawalpindi',
			'type'     => get_post_meta( get_the_ID(), '_amt_career_type', true ) ?: 'Full-Time',
			'deadline' => $deadline ?: 'Open until filled',
			'summary'  => get_the_excerpt() ?: wp_trim_words( get_the_content(), 32 ),
		);
	}
	wp_reset_postdata();
}
?>
<section class="page-hero">
	<div class="container">
		<span class="mono-label accent-text">BUILD YOUR CAREER</span>
		<h1 class="page-hero-title">CAREERS AT AL-MUQADAM</h1>
		<p class="page-hero-lead">Join a disciplined team of civil engineers, quantity surveyors, site supervisors, and project managers delivering landmark projects across Pakistan.</p>
	</div>
</section>

<section class="page-body-section">
	<div class="container careers-split-grid">
		<div>
			<span class="mono-label accent-text">CURRENT OPPORTUNITIES</span>
			<h2 class="section-heading" style="margin-bottom:1.75rem;">OPEN POSITIONS</h2>

			<?php if ( ! empty( $active_jobs ) ) : ?>
				<div class="jobs-list">
					<?php foreach ( $active_jobs as $job ) : ?>
						<article class="job-card">
							<div class="job-card-meta">
								<span class="mono-label accent-text"><?php echo esc_html( $job['dept'] ); ?></span>
								<span class="mono-label"><?php echo esc_html( $job['location'] ); ?> • <?php echo esc_html( $job['type'] ); ?></span>
							</div>
							<h3><?php echo esc_html( $job['title'] ); ?></h3>
							<p><?php echo esc_html( $job['summary'] ); ?></p>
							<div class="job-card-footer">
								<span class="mono-label muted">Deadline: <?php echo esc_html( $job['deadline'] ); ?></span>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<div class="empty-careers-box">
					<h3>General Engineering &amp; Site Talent Pool</h3>
					<p>There are no specific time-bound job postings active right now, but we continuously review strong profiles for <strong>Site Engineers (Civil/Electrical)</strong>, <strong>Quantity Surveyors</strong>, <strong>Site Supervisors</strong>, and <strong>Heavy Equipment Operators</strong>.</p>
					<p style="margin-top:0.75rem;">Submit your profile using the form on this page or email your CV directly to <a href="mailto:<?php echo esc_attr( amt_get_option( 'hr_email' ) ); ?>" class="accent-text"><strong><?php echo esc_html( amt_get_option( 'hr_email' ) ); ?></strong></a>.</p>
				</div>
			<?php endif; ?>
		</div>

		<aside class="inline-form-card">
			<span class="mono-label accent-text">SUBMIT APPLICATION</span>
			<h3>Apply / Register Profile</h3>
			<form class="quote-form amt-ajax-form" data-source="Careers Page Application" enctype="multipart/form-data">
				<input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off" style="display:none;" aria-hidden="true" />
				<div class="form-field">
					<label for="c-name">Full Name *</label>
					<input id="c-name" name="name" type="text" required placeholder="e.g. Engr. Usman Ali" />
				</div>
				<div class="quote-form-row">
					<div class="form-field">
						<label for="c-phone">Phone / WhatsApp *</label>
						<input id="c-phone" name="phone" type="tel" required placeholder="+92-300-0000000" />
					</div>
					<div class="form-field">
						<label for="c-email">Email Address *</label>
						<input id="c-email" name="email" type="email" required placeholder="name@email.com" />
					</div>
				</div>
				<div class="form-field">
					<label for="c-role">Position / Specialty *</label>
					<input id="c-role" name="sector" type="text" required placeholder="e.g. Site Engineer (Civil) / Quantity Surveyor" />
				</div>
				<div class="form-field">
					<label for="c-msg">Experience Summary &amp; Portfolio / LinkedIn Link *</label>
					<textarea id="c-msg" name="message" rows="4" required placeholder="Briefly share your years of experience, PEC registration (if applicable), and availability..."></textarea>
				</div>
				<?php if ( amt_is_feature_enabled( 'enable_file_uploads' ) ) : ?>
					<div class="form-field">
						<label for="c-file">Upload CV / Resume (Optional — PDF, DOC, DOCX, max 5MB)</label>
						<input id="c-file" name="attachment" type="file" accept=".pdf,.doc,.docx" class="amt-file-input" />
					</div>
				<?php endif; ?>
				<button type="submit" class="btn-pill btn-pill--accent" style="justify-self:start;">
					<span>Submit Career Application</span>
				</button>
				<div class="amt-form-feedback" aria-live="polite"></div>
			</form>
		</aside>
	</div>
</section>
<?php
get_footer();
