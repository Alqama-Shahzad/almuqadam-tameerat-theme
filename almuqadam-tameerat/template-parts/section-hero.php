<?php
/**
 * Homepage Section 01: Hero
 *
 * @package AlMuqadamTameerat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="hero" id="hero">
	<div class="hero-media">
		<img
			src="<?php echo esc_url( amt_get_option( 'hero_bg_image' ) ); ?>"
			alt="<?php echo esc_attr( amt_get_option( 'company_full' ) ); ?> construction project"
			class="hero-bg-img"
		/>
		<div class="hero-overlay"></div>
		<div class="hero-grid-lines" aria-hidden="true">
			<span></span><span></span><span></span><span></span>
		</div>
	</div>

	<div class="container hero-content">
		<div class="hero-top-meta">
			<div class="eyebrow-tag">
				<span><?php echo esc_html( amt_get_option( 'hero_eyebrow_left' ) ); ?></span>
			</div>
			<div class="hero-cert-pill">
				<span><?php echo esc_html( amt_get_option( 'hero_eyebrow_right' ) ); ?></span>
			</div>
		</div>

		<div class="hero-headline-wrap">
			<h1 class="hero-title">
				<span class="line-mask"><span class="line-inner"><?php echo esc_html( amt_get_option( 'hero_line_1' ) ); ?></span></span>
				<span class="line-mask"><span class="line-inner accent-text"><?php echo esc_html( amt_get_option( 'hero_line_2' ) ); ?></span></span>
			</h1>
			<p class="hero-subtitle hero-fade">
				<?php echo esc_html( amt_get_option( 'hero_subtitle' ) ); ?>
			</p>
			<div class="hero-cta-row hero-fade">
				<a href="#projects" class="btn-pill btn-pill--primary magnetic-btn">
					<span><?php echo esc_html( amt_get_option( 'hero_primary_cta' ) ); ?></span>
					<svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
						<path d="M4 10H16M16 10L11 5M16 10L11 15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</a>
				<button type="button" class="btn-pill btn-pill--ghost magnetic-btn" data-open-quote>
					<span><?php echo esc_html( amt_get_option( 'hero_secondary_cta' ) ); ?></span>
				</button>
			</div>
		</div>

		<div class="hero-bento-row">
			<div class="hero-kpi-card hero-kpi-card--dark hero-fade">
				<div class="kpi-value" data-count="<?php echo esc_attr( amt_get_option( 'hero_kpi_1_val' ) ); ?>" data-suffix="<?php echo esc_attr( amt_get_option( 'hero_kpi_1_suffix' ) ); ?>">
					<?php echo esc_html( amt_get_option( 'hero_kpi_1_val' ) . amt_get_option( 'hero_kpi_1_suffix' ) ); ?>
				</div>
				<div class="kpi-label"><?php echo esc_html( amt_get_option( 'hero_kpi_1_label' ) ); ?></div>
			</div>
			<div class="hero-kpi-card hero-kpi-card--glass hero-fade">
				<div class="kpi-value" data-count="<?php echo esc_attr( amt_get_option( 'hero_kpi_2_val' ) ); ?>" data-suffix="<?php echo esc_attr( amt_get_option( 'hero_kpi_2_suffix' ) ); ?>">
					<?php echo esc_html( amt_get_option( 'hero_kpi_2_val' ) . amt_get_option( 'hero_kpi_2_suffix' ) ); ?>
				</div>
				<div class="kpi-label"><?php echo esc_html( amt_get_option( 'hero_kpi_2_label' ) ); ?></div>
			</div>
			<div class="hero-kpi-card hero-kpi-card--glass hero-fade">
				<div class="kpi-value"><?php echo esc_html( amt_get_option( 'hero_kpi_3_val' ) ); ?></div>
				<div class="kpi-label"><?php echo esc_html( amt_get_option( 'hero_kpi_3_label' ) ); ?></div>
			</div>
			<a href="#about" class="hero-scroll-indicator hero-fade" aria-label="<?php esc_attr_e( 'Scroll down to explore', 'almuqadam-tameerat' ); ?>">
				<span class="scroll-circle">
					<svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
						<path d="M12 5V19M12 19L6 13M12 19L18 13" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</span>
				<span class="scroll-label">SCROLL TO EXPLORE</span>
			</a>
		</div>
	</div>
</section>
