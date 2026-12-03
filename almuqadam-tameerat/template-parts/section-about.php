<?php
/**
 * Homepage Section 03: Company Profile, Manifesto & Sector Tabs
 *
 * @package AlMuqadamTameerat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="about-section" id="about">
	<div class="container">
		<div class="section-meta-row reveal-up">
			<span class="mono-label accent-text">01 — COMPANY PROFILE</span>
			<div class="about-brand-seal">
				<img src="<?php echo esc_url( AMT_THEME_URI . '/assets/images/brand/logo-dark.webp' ); ?>" alt="<?php echo esc_attr( amt_get_option( 'company_full' ) ); ?> mark" width="24" height="24" loading="lazy" />
				<span class="mono-label"><?php echo esc_html( strtoupper( amt_get_option( 'company_full' ) ) ); ?></span>
			</div>
		</div>

		<h2 class="manifesto-statement reveal-up">
			<?php echo esc_html( amt_get_option( 'about_manifesto_pre' ) ); ?>
			<span class="accent-text"><?php echo esc_html( amt_get_option( 'about_manifesto_hi' ) ); ?></span>
			<?php echo esc_html( amt_get_option( 'about_manifesto_post' ) ); ?>
		</h2>

		<div class="about-grid">
			<div class="about-visual-col reveal-up">
				<div class="about-image-frame">
					<img
						src="<?php echo esc_url( amt_get_option( 'about_image' ) ); ?>"
						alt="<?php echo esc_attr( amt_get_option( 'company_full' ) ); ?> active construction site"
						loading="lazy"
					/>
					<div class="about-image-badge">
						<span class="mono-label"><?php echo esc_html( amt_get_option( 'about_badge_label' ) ); ?></span>
						<strong><?php echo esc_html( amt_get_option( 'about_badge_title' ) ); ?></strong>
					</div>
				</div>
			</div>

			<div class="about-copy-col">
				<p class="lead-paragraph reveal-up"><?php echo esc_html( amt_get_option( 'about_lead' ) ); ?></p>
				<p class="body-paragraph reveal-up"><?php echo esc_html( amt_get_option( 'about_body' ) ); ?></p>

				<div class="sector-tabs reveal-up" role="tablist" aria-label="<?php esc_attr_e( 'Core Sectors', 'almuqadam-tameerat' ); ?>">
					<button type="button" class="sector-tab is-active" data-sector="defense"><?php echo esc_html( amt_get_option( 'sector_1_title' ) ); ?></button>
					<button type="button" class="sector-tab" data-sector="roads"><?php echo esc_html( amt_get_option( 'sector_2_title' ) ); ?></button>
					<button type="button" class="sector-tab" data-sector="water"><?php echo esc_html( amt_get_option( 'sector_3_title' ) ); ?></button>
					<button type="button" class="sector-tab" data-sector="commercial"><?php echo esc_html( amt_get_option( 'sector_4_title' ) ); ?></button>
				</div>
				<div class="sector-panel reveal-up" id="sector-panel">
					<div class="sector-stat">01 / <?php echo esc_html( strtoupper( amt_get_option( 'sector_1_title' ) ) ); ?></div>
					<p id="sector-description"><?php echo esc_html( amt_get_option( 'sector_1_desc' ) ); ?></p>
				</div>

				<div class="stats-grid reveal-up">
					<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
						<?php
						$val    = amt_get_option( "about_stat_{$i}_val" );
						$suffix = amt_get_option( "about_stat_{$i}_suffix" );
						$label  = amt_get_option( "about_stat_{$i}_label" );
						?>
						<div class="stat-box">
							<div class="stat-num" data-count="<?php echo esc_attr( $val ); ?>" data-suffix="<?php echo esc_attr( $suffix ); ?>">
								<?php echo esc_html( $val . $suffix ); ?>
							</div>
							<div class="stat-desc"><?php echo esc_html( $label ); ?></div>
						</div>
					<?php endfor; ?>
				</div>
			</div>
		</div>
	</div>
</section>
