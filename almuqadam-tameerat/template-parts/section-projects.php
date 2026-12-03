<?php
/**
 * Homepage Section 05: Signature Projects Split Grid (Dynamic CPT + Filter Chips)
 *
 * @package AlMuqadamTameerat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$featured_query = new WP_Query(
	array(
		'post_type'      => 'amt_project',
		'posts_per_page' => 4,
		'post_status'    => 'publish',
		'meta_key'       => '_amt_project_featured',
		'meta_value'     => '1',
		'orderby'        => 'menu_order date',
		'order'          => 'ASC',
	)
);

$featured_cards = array();
if ( $featured_query->have_posts() ) {
	while ( $featured_query->have_posts() ) {
		$featured_query->the_post();
		$terms      = get_the_terms( get_the_ID(), 'amt_project_cat' );
		$cat_label  = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? $terms[0]->name : 'Buildings';
		$cat_slug   = strtolower( $cat_label );
		$filter_key = 'buildings';
		if ( false !== strpos( $cat_slug, 'road' ) || false !== strpos( $cat_slug, 'civil' ) ) {
			$filter_key = 'roads';
		} elseif ( false !== strpos( $cat_slug, 'water' ) || false !== strpos( $cat_slug, 'power' ) || false !== strpos( $cat_slug, 'utilit' ) ) {
			$filter_key = 'water';
		}

		$img_url = get_the_post_thumbnail_url( get_the_ID(), 'amt-project-card' );
		if ( ! $img_url ) {
			$img_url = AMT_THEME_URI . '/assets/images/project-institutional.jpg';
		}

		$featured_cards[] = array(
			'title'      => get_the_title(),
			'location'   => get_post_meta( get_the_ID(), '_amt_project_location', true ) ?: 'Islamabad / Rawalpindi',
			'category'   => $cat_label,
			'filter_key' => $filter_key,
			'summary'    => get_the_excerpt() ?: wp_trim_words( get_the_content(), 28 ),
			'specs'      => amt_parse_csv_tags( get_post_meta( get_the_ID(), '_amt_project_specs', true ) ),
			'image'      => $img_url,
			'url'        => get_permalink(),
		);
	}
	wp_reset_postdata();
}

// Graceful fallback before seeding
if ( empty( $featured_cards ) ) {
	foreach ( amt_get_seed_projects_data() as $seed ) {
		if ( empty( $seed['featured'] ) ) {
			continue;
		}
		$filter_key = 'buildings';
		if ( false !== stripos( $seed['category'], 'road' ) ) {
			$filter_key = 'roads';
		} elseif ( false !== stripos( $seed['category'], 'water' ) ) {
			$filter_key = 'water';
		}
		$featured_cards[] = array(
			'title'      => $seed['name'],
			'location'   => $seed['location'],
			'category'   => $seed['category'],
			'filter_key' => $filter_key,
			'summary'    => $seed['summary'],
			'specs'      => amt_parse_csv_tags( $seed['specs'] ),
			'image'      => AMT_THEME_URI . '/assets/images/' . $seed['image'],
			'url'        => amt_get_page_url( 'projects', '#projects' ),
		);
	}
}

$total_projects = count( amt_get_projects_for_js() );
?>
<section class="projects-section" id="projects">
	<div class="container">
		<div class="projects-top-bar">
			<div>
				<span class="mono-label accent-text">03 — EXECUTED PORTFOLIO</span>
				<h2 class="section-heading reveal-up">SIGNATURE PROJECTS</h2>
			</div>

			<div class="project-filters" role="group" aria-label="<?php esc_attr_e( 'Filter projects by category', 'almuqadam-tameerat' ); ?>">
				<button type="button" class="filter-chip is-active" data-filter="all">All (0<?php echo esc_html( count( $featured_cards ) ); ?> Featured)</button>
				<button type="button" class="filter-chip" data-filter="buildings">Buildings</button>
				<button type="button" class="filter-chip" data-filter="roads">Roads &amp; Civil</button>
				<button type="button" class="filter-chip" data-filter="water">Water &amp; Power</button>
			</div>
		</div>

		<div class="projects-stack-wrap" id="projects-grid">
			<?php foreach ( $featured_cards as $idx => $card ) : ?>
				<?php $is_reverse = ( 1 === $idx % 2 ); ?>
				<article
					class="project-card project-card--split project-stack-card <?php echo $is_reverse ? 'project-card--reverse' : ''; ?>"
					style="--stack-index: <?php echo esc_attr( $idx ); ?>;"
					data-category="<?php echo esc_attr( $card['filter_key'] ); ?>"
				>
					<div class="project-card-content">
						<div class="project-meta">
							<span class="mono-label accent-text"><?php echo esc_html( str_pad( (string) ( $idx + 1 ), 2, '0', STR_PAD_LEFT ) . ' / ' . strtoupper( $card['category'] ) ); ?></span>
							<span class="mono-label icon-meta-label"><?php echo amt_icon( 'map-pin', 'amt-icon amt-icon--xs' ); ?> <?php echo esc_html( strtoupper( $card['location'] ) ); ?></span>
						</div>
						<h3 class="project-title">
							<a href="<?php echo esc_url( $card['url'] ); ?>"><?php echo esc_html( $card['title'] ); ?></a>
						</h3>
						<p class="project-summary"><?php echo esc_html( $card['summary'] ); ?></p>
						<div class="project-card-bottom">
							<?php if ( ! empty( $card['specs'] ) ) : ?>
								<div class="project-specs">
									<?php foreach ( $card['specs'] as $spec ) : ?>
										<span><?php echo esc_html( $spec ); ?></span>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
							<a href="<?php echo esc_url( $card['url'] ); ?>" class="project-detail-link">
								<span>View Project</span>
								<?php echo amt_icon( 'arrow-up-right', 'amt-icon amt-icon--sm' ); ?>
							</a>
						</div>
					</div>
					<a href="<?php echo esc_url( $card['url'] ); ?>" class="project-card-media">
						<img src="<?php echo esc_url( $card['image'] ); ?>" alt="<?php echo esc_attr( $card['title'] ); ?>" loading="lazy" decoding="async" />
					</a>
				</article>
			<?php endforeach; ?>
		</div>

		<div class="projects-archive-cta reveal-up">
			<div>
				<span class="mono-label">COMPLETE TRACK RECORD</span>
				<p>View the complete directory of all <strong><?php echo esc_html( $total_projects ); ?> executed projects</strong> across Islamabad, Rawalpindi, Murree &amp; Sialkot.</p>
			</div>
			<div class="projects-archive-btns">
				<button type="button" class="btn-pill btn-pill--primary magnetic-btn" id="open-projects-modal">
					<span>Quick View All <?php echo esc_html( $total_projects ); ?> Projects</span>
					<svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
						<path d="M5 15L15 5M15 5H7M15 5V13" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
					</svg>
				</button>
				<a href="<?php echo esc_url( amt_get_page_url( 'projects', '#projects' ) ); ?>" class="btn-pill btn-pill--outline-dark">
					<span>Full Portfolio Page</span>
				</a>
			</div>
		</div>
	</div>
</section>
