<?php
/**
 * Template Name: About Us Page
 *
 * @package AlMuqadamTameerat
 */

get_header();

$dir_query = new WP_Query(
	array(
		'post_type'      => 'amt_director',
		'posts_per_page' => 12,
		'post_status'    => 'publish',
		'orderby'        => 'menu_order date',
		'order'          => 'ASC',
	)
);

$directors = array();
if ( $dir_query->have_posts() ) {
	while ( $dir_query->have_posts() ) {
		$dir_query->the_post();
		$directors[] = array(
			'name'        => get_the_title(),
			'designation' => get_post_meta( get_the_ID(), '_amt_director_designation', true ) ?: 'Director',
			'badge'       => get_post_meta( get_the_ID(), '_amt_director_badge', true ) ?: 'DIRECTOR',
			'bio'         => wp_strip_all_tags( get_the_content() ),
			'photo'       => get_the_post_thumbnail_url( get_the_ID(), 'amt-director-avatar' ) ?: AMT_THEME_URI . '/assets/images/directors/abdul-rehman.png',
		);
	}
	wp_reset_postdata();
} else {
	foreach ( amt_get_seed_directors_data() as $d ) {
		$d['photo']  = AMT_THEME_URI . '/assets/images/' . $d['photo'];
		$directors[] = $d;
	}
}
?>
<section class="page-hero">
	<div class="container">
		<span class="mono-label accent-text">COMPANY PROFILE</span>
		<h1 class="page-hero-title">ABOUT AL-MUQADAM TAMEERAT</h1>
		<p class="page-hero-lead"><?php echo esc_html( amt_get_option( 'about_lead' ) ); ?></p>
	</div>
</section>

<section class="page-body-section">
	<div class="container">
		<div class="about-grid">
			<div class="about-visual-col">
				<div class="about-image-frame">
					<img src="<?php echo esc_url( amt_get_option( 'about_image' ) ); ?>" alt="Al-Muqadam Tameerat construction operations" />
					<div class="about-image-badge">
						<span class="mono-label"><?php echo esc_html( amt_get_option( 'about_badge_label' ) ); ?></span>
						<strong><?php echo esc_html( amt_get_option( 'about_badge_title' ) ); ?></strong>
					</div>
				</div>
			</div>
			<div class="about-copy-col">
				<span class="mono-label accent-text">OUR MISSION &amp; ENGINEERING ETHOS</span>
				<h2 class="section-heading" style="margin-bottom:1.25rem;">WE BUILD. WE SERVE.</h2>
				<p class="lead-paragraph"><?php echo esc_html( amt_get_option( 'about_lead' ) ); ?></p>
				<p class="body-paragraph"><?php echo esc_html( amt_get_option( 'about_body' ) ); ?></p>
				<?php
				while ( have_posts() ) :
					the_post();
					if ( trim( get_the_content() ) ) {
						echo '<div class="body-paragraph">';
						the_content();
						echo '</div>';
					}
				endwhile;
				?>
				<div class="mission-vision-grid">
					<div class="mv-card">
						<span class="mono-label accent-text">OUR MISSION</span>
						<p>Deliver durable civil, defense, institutional, and commercial infrastructure on schedule through disciplined site supervision, owned machinery mobilization, and transparent project controls.</p>
					</div>
					<div class="mv-card">
						<span class="mono-label accent-text">OUR VALUES</span>
						<p>Structural integrity, zero-compromise Health, Safety &amp; Environment (HSE) standards, engineering accountability, and long-term trust with national institutions.</p>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="page-alt-section">
	<div class="container">
		<span class="mono-label accent-text">EXECUTIVE LEADERSHIP</span>
		<h2 class="section-heading">BOARD OF DIRECTORS</h2>
		<div class="directors-card-grid">
			<?php foreach ( $directors as $director ) : ?>
				<article class="director-profile-card">
					<div class="director-profile-top">
						<div class="director-avatar director-avatar--lg">
							<img src="<?php echo esc_url( $director['photo'] ); ?>" alt="<?php echo esc_attr( $director['name'] ); ?> headshot" />
						</div>
						<span class="director-role-badge"><?php echo esc_html( $director['badge'] ); ?></span>
					</div>
					<h3><?php echo esc_html( $director['name'] ); ?></h3>
					<span class="director-desig"><?php echo esc_html( $director['designation'] ); ?></span>
					<?php if ( ! empty( $director['bio'] ) ) : ?>
						<p><?php echo esc_html( $director['bio'] ); ?></p>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="page-dark-section" id="hse-policy">
	<div class="container">
		<div class="hse-full-card">
			<div>
				<span class="mono-label accent-text">H.S.E POLICY &amp; AUTHORIZATION</span>
				<h2 class="section-heading section-heading--light"><?php echo esc_html( amt_get_option( 'hse_heading' ) ); ?></h2>
			</div>
			<div>
				<p style="color:var(--text-muted-light);font-size:1.02rem;line-height:1.7;">
					<?php echo esc_html( amt_get_option( 'hse_body' ) ); ?>
				</p>
				<div class="hse-badges" style="margin-top:1.5rem;">
					<?php foreach ( amt_parse_csv_tags( amt_get_option( 'hse_badges' ) ) as $badge ) : ?>
						<span><?php echo esc_html( $badge ); ?></span>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
</section>
<?php
get_template_part( 'template-parts/section', 'clients' );
get_template_part( 'template-parts/section', 'cta' );
get_footer();
