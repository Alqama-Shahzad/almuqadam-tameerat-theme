<?php
/**
 * Template Name: Careers Page
 * Upgraded Corporate Engineering Careers Experience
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
			continue;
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
		<span class="mono-label accent-text">BUILD YOUR ENGINEERING CAREER</span>
		<h1 class="page-hero-title">CAREERS AT AL-MUQADAM</h1>
		<p class="page-hero-lead">Work alongside veteran leadership, civil engineers, quantity surveyors, and site supervisors delivering defense, institutional, and infrastructure projects across Pakistan.</p>
	</div>
</section>

<!-- 3-Pillar Culture & Benefits Strip -->
<section class="careers-pillars-strip">
	<div class="container careers-pillars-grid">
		<div class="career-pillar-card">
			<span class="career-pillar-icon"><?php echo amt_icon( 'hard-hat', 'amt-icon' ); ?></span>
			<h3>Landmark Defense &amp; Civil Sites</h3>
			<p>Gain hands-on field experience on MES, Fauji Foundation, MPCL, and major twin-city infrastructure works.</p>
		</div>
		<div class="career-pillar-card">
			<span class="career-pillar-icon"><?php echo amt_icon( 'shield-check', 'amt-icon' ); ?></span>
			<h3>HSE-First Work Culture</h3>
			<p>Structured safety protocols, PPE compliance, and disciplined site supervision across every active zone.</p>
		</div>
		<div class="career-pillar-card">
			<span class="career-pillar-icon"><?php echo amt_icon( 'award', 'amt-icon' ); ?></span>
			<h3>Merit &amp; Field Growth</h3>
			<p>Direct mentorship from senior engineers and project directors with clear technical progression paths.</p>
		</div>
	</div>
</section>

<section class="page-body-section">
	<div class="container careers-split-grid">
		<div>
			<span class="mono-label accent-text">CURRENT OPPORTUNITIES</span>
			<h2 class="section-heading" style="margin-bottom:1.5rem;">OPEN POSITIONS</h2>

			<?php if ( ! empty( $active_jobs ) ) : ?>
				<div class="jobs-list">
					<?php foreach ( $active_jobs as $job ) : ?>
						<article class="job-card">
							<div class="job-card-meta">
								<span class="job-dept-badge"><?php echo amt_icon( 'briefcase', 'amt-icon amt-icon--xs' ); ?> <?php echo esc_html( $job['dept'] ); ?></span>
								<span class="mono-label icon-meta-label"><?php echo amt_icon( 'map-pin', 'amt-icon amt-icon--xs' ); ?> <?php echo esc_html( $job['location'] ); ?> • <?php echo esc_html( $job['type'] ); ?></span>
							</div>
							<h3><?php echo esc_html( $job['title'] ); ?></h3>
							<p><?php echo esc_html( $job['summary'] ); ?></p>
							<div class="job-card-footer">
								<span class="mono-label muted icon-meta-label"><?php echo amt_icon( 'calendar', 'amt-icon amt-icon--xs' ); ?> Deadline: <?php echo esc_html( $job['deadline'] ); ?></span>
								<button type="button" class="text-action-btn" data-quick-apply="<?php echo esc_attr( $job['title'] ); ?>">Quick Apply →</button>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			<?php else : ?>
				<div class="empty-careers-box">
					<span class="mono-label accent-text">ALWAYS HIRING STRONG TALENT</span>
					<h3>Engineering &amp; Site Talent Pool</h3>
					<p>There are no time-bound openings posted today, but our Islamabad HR desk continuously reviews qualified profiles for upcoming defense and civil contracts.</p>

					<div class="career-disciplines-block">
						<span class="mono-label">CORE DISCIPLINES WE HIRE FOR</span>
						<div class="career-discipline-tags">
							<button type="button" class="discipline-chip" data-quick-apply="Site Engineer (Civil Works)">Site Engineer (Civil)</button>
							<button type="button" class="discipline-chip" data-quick-apply="Quantity Surveyor">Quantity Surveyor</button>
							<button type="button" class="discipline-chip" data-quick-apply="Site Supervisor (Civil / Electrical)">Site Supervisor (Civil / MEP)</button>
							<button type="button" class="discipline-chip" data-quick-apply="Surveyor (Civil Works)">Civil Surveyor</button>
							<button type="button" class="discipline-chip" data-quick-apply="Heavy Equipment Operator">Heavy Fleet Operator</button>
							<button type="button" class="discipline-chip" data-quick-apply="Finance & Admin Officer">Finance &amp; Admin</button>
						</div>
					</div>

					<p class="career-hr-note">
						<?php echo amt_icon( 'mail', 'amt-icon amt-icon--sm accent-text' ); ?>
						<span>Direct HR Desk: <a href="mailto:<?php echo esc_attr( amt_get_option( 'hr_email' ) ); ?>" class="accent-text"><strong><?php echo esc_html( amt_get_option( 'hr_email' ) ); ?></strong></a></span>
					</p>
				</div>
			<?php endif; ?>
		</div>

		<aside class="inline-form-card inline-form-card--accented" id="career-apply-card">
			<div class="inline-form-banner">
				<span class="mono-label accent-text">DIRECT HR SUBMISSION</span>
				<h3>Apply / Register Your Profile</h3>
			</div>
			<div class="inline-form-inner">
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
						<label for="c-msg">Experience Summary &amp; PEC / LinkedIn Details *</label>
						<textarea id="c-msg" name="message" rows="4" required placeholder="Share your years of experience, PEC registration (if applicable), current city, and availability..."></textarea>
					</div>
					<?php if ( amt_is_feature_enabled( 'enable_file_uploads' ) ) : ?>
						<div class="form-field">
							<label for="c-file">Upload CV / Resume (Optional — PDF, DOC, DOCX, max 5MB)</label>
							<input id="c-file" name="attachment" type="file" accept=".pdf,.doc,.docx" class="amt-file-input" />
						</div>
					<?php endif; ?>
					<button type="submit" class="btn-pill btn-pill--accent" style="justify-self:start;">
						<span>Submit Career Application</span>
						<?php echo amt_icon( 'arrow-up-right', 'amt-icon amt-icon--sm' ); ?>
					</button>
					<div class="amt-form-feedback" aria-live="polite"></div>
				</form>
			</div>
		</aside>
	</div>
</section>
<?php
get_footer();
