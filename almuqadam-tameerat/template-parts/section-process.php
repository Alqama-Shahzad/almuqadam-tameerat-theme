<?php
/**
 * Homepage Section 08: Execution Process, Board of Directors & HSE Policy
 *
 * @package AlMuqadamTameerat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$dir_query = new WP_Query(
	array(
		'post_type'      => 'amt_director',
		'posts_per_page' => 10,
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
			'photo'       => get_the_post_thumbnail_url( get_the_ID(), 'amt-director-avatar' ) ?: AMT_THEME_URI . '/assets/images/directors/abdul-rehman.png',
		);
	}
	wp_reset_postdata();
} else {
	foreach ( amt_get_seed_directors_data() as $d ) {
		$directors[] = array(
			'name'        => $d['name'],
			'designation' => $d['designation'],
			'badge'       => $d['badge'],
			'photo'       => AMT_THEME_URI . '/assets/images/' . $d['photo'],
		);
	}
}

$hse_badges = amt_parse_csv_tags( amt_get_option( 'hse_badges' ) );
?>
<section class="process-section" id="process">
	<div class="container">
		<div class="process-top">
			<div>
				<span class="mono-label accent-text">05 — EXECUTION &amp; LEADERSHIP</span>
				<h2 class="section-heading reveal-up"><?php echo esc_html( amt_get_option( 'process_heading' ) ); ?></h2>
			</div>
			<p class="reveal-up"><?php echo esc_html( amt_get_option( 'process_intro' ) ); ?></p>
		</div>

		<div class="process-grid">
			<?php
			$step_icons = array( 1 => 'compass', 2 => 'truck', 3 => 'shield-check', 4 => 'check-circle' );
			for ( $i = 1; $i <= 4; $i++ ) :
				?>
				<div class="process-step reveal-up">
					<div class="process-step-head">
						<span class="step-index">0<?php echo esc_html( $i ); ?></span>
						<span class="process-step-icon"><?php echo amt_icon( $step_icons[ $i ], 'amt-icon' ); ?></span>
					</div>
					<h3><?php echo esc_html( amt_get_option( "step_{$i}_title" ) ); ?></h3>
					<p><?php echo esc_html( amt_get_option( "step_{$i}_desc" ) ); ?></p>
				</div>
			<?php endfor; ?>
		</div>

		<div class="leadership-hse-split">
			<div class="leadership-panel reveal-up">
				<div class="panel-head">
					<span class="mono-label accent-text">BOARD OF DIRECTORS</span>
					<h3>Veteran &amp; Corporate Leadership</h3>
				</div>
				<div class="directors-list">
					<?php foreach ( $directors as $director ) : ?>
						<div class="director-row">
							<div class="director-identity">
								<div class="director-avatar">
									<img src="<?php echo esc_url( $director['photo'] ); ?>" alt="<?php echo esc_attr( $director['name'] ); ?> headshot" />
								</div>
								<div>
									<strong><?php echo esc_html( $director['name'] ); ?></strong>
									<span><?php echo esc_html( $director['designation'] ); ?></span>
								</div>
							</div>
							<span class="director-role-badge"><?php echo esc_html( $director['badge'] ); ?></span>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="hse-panel reveal-up">
				<span class="mono-label accent-text">H.S.E POLICY COMMITMENT</span>
				<h3><?php echo esc_html( amt_get_option( 'hse_heading' ) ); ?></h3>
				<p><?php echo esc_html( amt_get_option( 'hse_body' ) ); ?></p>
				<?php if ( ! empty( $hse_badges ) ) : ?>
					<div class="hse-badges">
						<?php foreach ( $hse_badges as $badge ) : ?>
							<span><?php echo esc_html( $badge ); ?></span>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
