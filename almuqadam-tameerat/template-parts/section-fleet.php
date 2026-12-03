<?php
/**
 * Homepage Section 06 & 07: Orange Kinetic Ticker + In-House Heavy Fleet
 *
 * @package AlMuqadamTameerat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$total_equipment = count( amt_get_equipment_for_js() );
?>
<section class="kinetic-banner" aria-hidden="true">
	<div class="kinetic-row kinetic-row--left">
		<span>HEAVY MACHINERY FLEET</span>
		<span class="sep">◆</span>
		<span>TIMELY PROJECT DELIVERY</span>
		<span class="sep">◆</span>
		<span>HSE CERTIFIED OPERATIONS</span>
		<span class="sep">◆</span>
		<span>ISLAMABAD &amp; RAWALPINDI</span>
		<span class="sep">◆</span>
		<span>HEAVY MACHINERY FLEET</span>
		<span class="sep">◆</span>
		<span>TIMELY PROJECT DELIVERY</span>
		<span class="sep">◆</span>
	</div>
</section>

<section class="fleet-section" id="fleet">
	<div class="container">
		<div class="fleet-header">
			<div>
				<span class="mono-label accent-text">04 — MACHINERY &amp; FLEET</span>
				<h2 class="section-heading reveal-up">IN-HOUSE HEAVY FLEET</h2>
			</div>
			<p class="fleet-intro reveal-up">
				Zero third-party mobilization bottlenecks. We deploy our own fleet of <?php echo esc_html( $total_equipment ); ?> earthmoving, grading, compaction, and concrete units directly to project sites.
			</p>
		</div>

		<div class="fleet-bento-grid">
			<div class="fleet-card reveal-up">
				<span class="fleet-cat">EARTHMOVING</span>
				<h3>Komatsu D-85 &amp; Caterpillar D-4</h3>
				<p>Heavy-duty bulldozers and Front End Loader 996 for site clearing, bulk excavation, and foundation prep.</p>
				<div class="fleet-make">KOMATSU • CATERPILLAR</div>
			</div>

			<div class="fleet-card reveal-up">
				<span class="fleet-cat">EXCAVATION</span>
				<h3>Hitachi EX-200 &amp; Daewoo EX-100</h3>
				<p>Precision hydraulic excavators engineered for deep trenching, pipeline corridors, and structural footings.</p>
				<div class="fleet-make">HITACHI • DAEWOO</div>
			</div>

			<div class="fleet-card reveal-up">
				<span class="fleet-cat">PAVING &amp; COMPACTION</span>
				<h3>Motor Grader 500 &amp; Dynapac Rollers</h3>
				<p>Kawasaki 8-Ton Road Roller, Dynapac Tandem Roller, and Sheep Foot Rollers for highway-grade compaction.</p>
				<div class="fleet-make">KOMATSU • KAWASAKI • DYNAPAC</div>
			</div>

			<div class="fleet-card reveal-up">
				<span class="fleet-cat">HAULAGE &amp; CONCRETE</span>
				<h3>Hino &amp; Nissan Dumpers + Mixers</h3>
				<p>Heavy dumpers, Belarus tractors with blades &amp; trolleys, concrete mixers, scrapers, and full shuttering plates.</p>
				<div class="fleet-make">HINO • NISSAN • BELARUS</div>
			</div>
		</div>

		<div class="fleet-footer-bar reveal-up">
			<span class="mono-label"><?php echo esc_html( $total_equipment ); ?> REGISTERED MACHINERY &amp; EQUIPMENT CATEGORIES</span>
			<button type="button" class="text-action-btn" id="open-fleet-modal">
				Inspect Full <?php echo esc_html( $total_equipment ); ?>-Item Equipment Schedule →
			</button>
		</div>
	</div>
</section>
