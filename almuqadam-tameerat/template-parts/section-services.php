<?php
/**
 * Homepage Section 04: Dark Interactive Services + 01-04 Stepped Pillars
 *
 * @package AlMuqadamTameerat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$pillar_classes = array(
	1 => 'pillar-bar is-active',
	2 => 'pillar-bar pillar-bar--light',
	3 => 'pillar-bar pillar-bar--orange',
	4 => 'pillar-bar pillar-bar--dark',
);

$service_icons = array(
	1 => 'home',
	2 => 'building',
	3 => 'route',
	4 => 'droplets',
);
?>
<section class="services-section" id="services">
	<div class="container">
		<div class="services-header">
			<div>
				<span class="mono-label accent-text">02 — CORE SERVICES</span>
				<h2 class="section-heading section-heading--light reveal-up">
					<?php echo nl2br( esc_html( amt_get_option( 'services_heading' ) ) ); ?>
				</h2>
			</div>
			<p class="services-intro reveal-up">
				<?php echo esc_html( amt_get_option( 'services_intro' ) ); ?>
			</p>
		</div>

		<div class="services-interactive-grid">
			<div class="services-list" id="services-list">
				<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
					<?php
					$idx   = $i - 1;
					$chips = amt_parse_csv_tags( amt_get_option( "service_{$i}_chips" ) );
					?>
					<article class="service-row <?php echo 1 === $i ? 'is-active' : ''; ?>" data-service="<?php echo esc_attr( $idx ); ?>">
						<div class="service-row-top">
							<span class="service-num">0<?php echo esc_html( $i ); ?></span>
							<span class="service-icon-badge"><?php echo amt_icon( $service_icons[ $i ], 'amt-icon amt-icon--sm' ); ?></span>
							<h3 class="service-name"><?php echo esc_html( amt_get_option( "service_{$i}_title" ) ); ?></h3>
							<span class="service-arrow" aria-hidden="true"><?php echo amt_icon( 'arrow-up-right', 'amt-icon' ); ?></span>
						</div>
						<p class="service-desc"><?php echo esc_html( amt_get_option( "service_{$i}_desc" ) ); ?></p>
						<?php if ( ! empty( $chips ) ) : ?>
							<div class="service-tags">
								<?php foreach ( $chips as $chip ) : ?>
									<span><?php echo esc_html( $chip ); ?></span>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</article>
				<?php endfor; ?>
			</div>

			<div class="services-visual-col">
				<div class="service-preview-card">
					<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
						<?php $idx = $i - 1; ?>
						<img
							src="<?php echo esc_url( amt_get_option( "service_{$i}_image" ) ); ?>"
							alt="<?php echo esc_attr( amt_get_option( "service_{$i}_title" ) ); ?>"
							class="service-preview-img <?php echo 1 === $i ? 'is-visible' : ''; ?>"
							data-preview="<?php echo esc_attr( $idx ); ?>"
							loading="lazy"
							decoding="async"
						/>
					<?php endfor; ?>
					<div class="service-preview-caption">
						<span class="mono-label" id="preview-code">01 — DISCIPLINE</span>
						<strong id="preview-title"><?php echo esc_html( amt_get_option( 'service_1_title' ) ); ?></strong>
					</div>
				</div>

				<div class="stepped-pillars" aria-label="<?php esc_attr_e( 'Service index visual', 'almuqadam-tameerat' ); ?>">
					<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
						<button type="button" class="<?php echo esc_attr( $pillar_classes[ $i ] ); ?>" data-pillar="<?php echo esc_attr( $i - 1 ); ?>">
							<span class="pillar-num">0<?php echo esc_html( $i ); ?></span>
							<span class="pillar-tag"><?php echo esc_html( amt_get_option( "service_{$i}_tag" ) ); ?></span>
						</button>
					<?php endfor; ?>
				</div>
			</div>
		</div>
	</div>
</section>
