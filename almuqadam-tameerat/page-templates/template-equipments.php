<?php
/**
 * Template Name: Equipments & Fleet Page
 * Includes Toggleable Grid / Table View + Machine Photographs + Live Search
 *
 * @package AlMuqadamTameerat
 */

get_header();

$eq_query = new WP_Query(
	array(
		'post_type'      => 'amt_equipment',
		'posts_per_page' => 100,
		'post_status'    => 'publish',
		'orderby'        => 'menu_order date',
		'order'          => 'ASC',
	)
);

$fallback_photos = array(
	'Earthmoving'         => AMT_THEME_URI . '/assets/images/equipment/equip-dozer.jpg',
	'Excavation'          => AMT_THEME_URI . '/assets/images/excavator-site.jpg',
	'Paving & Compaction' => AMT_THEME_URI . '/assets/images/equipment/equip-roller.jpg',
	'Haulage & Concrete'  => AMT_THEME_URI . '/assets/images/project-infrastructure.jpg',
);

$seed_photo_lookup = array();
foreach ( amt_get_seed_equipment_data() as $s_eq ) {
	$seed_photo_lookup[ strtoupper( $s_eq['name'] ) ] = AMT_THEME_URI . '/assets/images/' . $s_eq['photo'];
}

$items = array();
if ( $eq_query->have_posts() ) {
	while ( $eq_query->have_posts() ) {
		$eq_query->the_post();
		$terms   = get_the_terms( get_the_ID(), 'amt_equipment_cat' );
		$cat     = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? $terms[0]->name : 'Heavy Machinery';
		$title   = get_the_title();
		$photo   = get_the_post_thumbnail_url( get_the_ID(), 'medium_large' );
		if ( ! $photo ) {
			$upper = strtoupper( $title );
			if ( isset( $seed_photo_lookup[ $upper ] ) ) {
				$photo = $seed_photo_lookup[ $upper ];
			} else {
				$photo = isset( $fallback_photos[ $cat ] ) ? $fallback_photos[ $cat ] : AMT_THEME_URI . '/assets/images/equipment/equip-dozer.jpg';
			}
		}
		$items[] = array(
			'name'     => $title,
			'make'     => get_post_meta( get_the_ID(), '_amt_equipment_make', true ) ?: 'LOCAL / OWNED',
			'category' => $cat,
			'capacity' => get_post_meta( get_the_ID(), '_amt_equipment_capacity', true ) ?: 'Heavy Duty',
			'status'   => get_post_meta( get_the_ID(), '_amt_equipment_status', true ) ?: 'Available',
			'photo'    => $photo,
		);
	}
	wp_reset_postdata();
} else {
	foreach ( amt_get_seed_equipment_data() as $e ) {
		$e['capacity'] = 'Mobilization Ready';
		$e['status']   = 'Available';
		$e['photo']    = AMT_THEME_URI . '/assets/images/' . $e['photo'];
		$items[]       = $e;
	}
}

$view_toggle_on = amt_is_feature_enabled( 'enable_equipment_view_toggle' );
?>
<section class="page-hero">
	<div class="container">
		<span class="mono-label accent-text">OWNED MACHINERY &amp; ASSETS</span>
		<h1 class="page-hero-title">HEAVY FLEET &amp; EQUIPMENTS</h1>
		<p class="page-hero-lead">Our owned earthmoving, excavation, asphalt compaction, haulage, and concrete equipment enables rapid site mobilization without third-party rental delays.</p>
	</div>
</section>

<section class="page-body-section">
	<div class="container">
		<div class="fleet-search-bar">
			<input type="search" id="fleet-search-input" placeholder="Search machinery or manufacturer (e.g. Komatsu, Caterpillar, Roller, Dumper)..." aria-label="Search equipment" />
			<div class="fleet-controls-right">
				<span class="mono-label" id="fleet-count-label"><?php echo esc_html( count( $items ) ); ?> UNITS LISTED</span>
				<?php if ( $view_toggle_on ) : ?>
					<div class="view-toggle-group" role="group" aria-label="Switch fleet view mode">
						<button type="button" class="view-toggle-btn is-active" data-fleet-view="table"><?php echo amt_icon( 'table', 'amt-icon amt-icon--xs' ); ?> Table</button>
						<button type="button" class="view-toggle-btn" data-fleet-view="grid"><?php echo amt_icon( 'grid', 'amt-icon amt-icon--xs' ); ?> Grid</button>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<!-- Table View -->
		<div class="equipment-table-wrap" id="equipment-table-view">
			<table class="equipment-table" id="equipment-table">
				<thead>
					<tr>
						<th>#</th>
						<th>Machinery / Equipment Name</th>
						<th>Make / Manufacturer</th>
						<th>Category</th>
						<th>Status</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $items as $idx => $eq ) : ?>
						<?php $status_slug = sanitize_title( $eq['status'] ); ?>
						<tr data-search="<?php echo esc_attr( strtolower( $eq['name'] . ' ' . $eq['make'] . ' ' . $eq['category'] . ' ' . $eq['status'] ) ); ?>">
							<td class="mono-label accent-text"><?php echo esc_html( str_pad( (string) ( $idx + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></td>
							<td><strong><?php echo esc_html( $eq['name'] ); ?></strong></td>
							<td><?php echo esc_html( $eq['make'] ); ?></td>
							<td><span class="table-cat-pill"><?php echo esc_html( $eq['category'] ); ?></span></td>
							<td><span class="fleet-status-pill fleet-status-pill--<?php echo esc_attr( $status_slug ); ?>"><?php echo esc_html( $eq['status'] ); ?></span></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>

		<?php if ( $view_toggle_on ) : ?>
			<!-- Visual Grid View with Machine Photos -->
			<div class="equipment-visual-grid is-hidden" id="equipment-grid-view">
				<?php foreach ( $items as $idx => $eq ) : ?>
					<?php $status_slug = sanitize_title( $eq['status'] ); ?>
					<article class="equipment-grid-card" data-search="<?php echo esc_attr( strtolower( $eq['name'] . ' ' . $eq['make'] . ' ' . $eq['category'] . ' ' . $eq['status'] ) ); ?>">
						<div class="equipment-grid-media">
							<img src="<?php echo esc_url( $eq['photo'] ); ?>" alt="<?php echo esc_attr( $eq['name'] . ' — ' . $eq['make'] ); ?>" loading="lazy" />
							<span class="portfolio-card-num"><?php echo esc_html( str_pad( (string) ( $idx + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
							<span class="fleet-status-pill fleet-status-pill--<?php echo esc_attr( $status_slug ); ?> equipment-grid-status"><?php echo esc_html( $eq['status'] ); ?></span>
						</div>
						<div class="equipment-grid-body">
							<span class="mono-label accent-text"><?php echo esc_html( $eq['category'] ); ?></span>
							<h3><?php echo esc_html( $eq['name'] ); ?></h3>
							<div class="equipment-grid-meta">
								<span><strong>Make:</strong> <?php echo esc_html( $eq['make'] ); ?></span>
								<?php if ( ! empty( $eq['capacity'] ) ) : ?>
									<span><?php echo esc_html( $eq['capacity'] ); ?></span>
								<?php endif; ?>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_template_part( 'template-parts/section', 'cta' );
get_footer();
