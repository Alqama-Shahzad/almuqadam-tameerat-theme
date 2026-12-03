<?php
/**
 * Template Name: Projects Portfolio Page
 * Includes Swipeable Image Slider Inside Every Project Card + Category Filter
 *
 * @package AlMuqadamTameerat
 */

get_header();

$proj_query = new WP_Query(
	array(
		'post_type'      => 'amt_project',
		'posts_per_page' => 100,
		'post_status'    => 'publish',
		'orderby'        => 'menu_order date',
		'order'          => 'ASC',
	)
);

$fallback_galleries = array(
	'buildings' => array(
		AMT_THEME_URI . '/assets/images/project-institutional.jpg',
		AMT_THEME_URI . '/assets/images/tower-crane-site.jpg',
		AMT_THEME_URI . '/assets/images/hero-construction.jpg',
	),
	'roads'     => array(
		AMT_THEME_URI . '/assets/images/project-infrastructure.jpg',
		AMT_THEME_URI . '/assets/images/excavator-site.jpg',
	),
	'water'     => array(
		AMT_THEME_URI . '/assets/images/excavator-site.jpg',
		AMT_THEME_URI . '/assets/images/project-infrastructure.jpg',
	),
);

$projects = array();
if ( $proj_query->have_posts() ) {
	while ( $proj_query->have_posts() ) {
		$proj_query->the_post();
		$pid        = get_the_ID();
		$terms      = get_the_terms( $pid, 'amt_project_cat' );
		$cat_label  = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? $terms[0]->name : 'Buildings';
		$filter_key = 'buildings';
		if ( false !== stripos( $cat_label, 'road' ) || false !== stripos( $cat_label, 'civil' ) ) {
			$filter_key = 'roads';
		} elseif ( false !== stripos( $cat_label, 'water' ) || false !== stripos( $cat_label, 'power' ) ) {
			$filter_key = 'water';
		}

		// Collect Featured Image + Gallery Images (deduplicated) for card slider
		$slides   = array();
		$thumb_id = get_post_thumbnail_id( $pid );
		if ( $thumb_id ) {
			$thumb_url = wp_get_attachment_image_url( $thumb_id, 'amt-project-card' );
			if ( $thumb_url ) {
				$slides[] = $thumb_url;
			}
		}

		$gallery_raw = get_post_meta( $pid, '_amt_project_gallery', true );
		$gallery_ids = array_filter( array_map( 'absint', explode( ',', (string) $gallery_raw ) ) );
		foreach ( $gallery_ids as $gid ) {
			if ( (int) $gid === (int) $thumb_id ) {
				continue;
			}
			$g_url = wp_get_attachment_image_url( $gid, 'amt-project-card' );
			if ( $g_url && ! in_array( $g_url, $slides, true ) ) {
				$slides[] = $g_url;
			}
		}

		if ( empty( $slides ) ) {
			$slides = $fallback_galleries[ $filter_key ];
		}

		$projects[] = array(
			'title'      => get_the_title(),
			'location'   => get_post_meta( $pid, '_amt_project_location', true ) ?: 'Islamabad / Rawalpindi',
			'category'   => $cat_label,
			'filter_key' => $filter_key,
			'summary'    => get_the_excerpt() ?: wp_trim_words( get_the_content(), 22 ),
			'slides'     => $slides,
			'url'        => get_permalink(),
		);
	}
	wp_reset_postdata();
} else {
	foreach ( amt_get_seed_projects_data() as $seed ) {
		$filter_key = 'buildings';
		if ( false !== stripos( $seed['category'], 'road' ) ) {
			$filter_key = 'roads';
		} elseif ( false !== stripos( $seed['category'], 'water' ) ) {
			$filter_key = 'water';
		}
		$slides = array();
		if ( ! empty( $seed['gallery'] ) ) {
			foreach ( $seed['gallery'] as $g_path ) {
				$slides[] = AMT_THEME_URI . '/assets/images/' . $g_path;
			}
		} else {
			$slides[] = AMT_THEME_URI . '/assets/images/' . $seed['image'];
		}
		$projects[] = array(
			'title'      => $seed['name'],
			'location'   => $seed['location'],
			'category'   => $seed['category'],
			'filter_key' => $filter_key,
			'summary'    => $seed['summary'],
			'slides'     => $slides,
			'url'        => '#',
		);
	}
}
?>
<section class="page-hero">
	<div class="container">
		<span class="mono-label accent-text">EXECUTED PORTFOLIO</span>
		<h1 class="page-hero-title">DELIVERED PROJECTS (<?php echo esc_html( count( $projects ) ); ?>)</h1>
		<p class="page-hero-lead">Institutional complexes, defense accommodation, premix asphalt road networks, and critical utility infrastructure delivered across Islamabad, Rawalpindi, Murree, and Sialkot.</p>
	</div>
</section>

<section class="page-body-section">
	<div class="container">
		<div class="project-filters" style="margin-bottom:2.25rem;" role="group" aria-label="Filter all projects">
			<button type="button" class="filter-chip is-active" data-filter="all">All Projects (<?php echo esc_html( count( $projects ) ); ?>)</button>
			<button type="button" class="filter-chip" data-filter="buildings">Buildings &amp; Defense</button>
			<button type="button" class="filter-chip" data-filter="roads">Roads &amp; Civil</button>
			<button type="button" class="filter-chip" data-filter="water">Water &amp; HT Utilities</button>
		</div>

		<div class="portfolio-archive-grid">
			<?php foreach ( $projects as $idx => $proj ) : ?>
				<?php $slide_count = count( $proj['slides'] ); ?>
				<article class="project-card portfolio-card" data-category="<?php echo esc_attr( $proj['filter_key'] ); ?>">
					<div class="portfolio-card-media amt-card-slider" data-card-slider>
						<div class="amt-card-track" data-card-track>
							<?php foreach ( $proj['slides'] as $s_idx => $slide_url ) : ?>
								<div class="amt-card-slide">
									<img src="<?php echo esc_url( $slide_url ); ?>" alt="<?php echo esc_attr( $proj['title'] . ' — photo ' . ( $s_idx + 1 ) ); ?>" loading="lazy" />
								</div>
							<?php endforeach; ?>
						</div>
						<span class="portfolio-card-num"><?php echo esc_html( str_pad( (string) ( $idx + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
						<?php if ( $slide_count > 1 ) : ?>
							<span class="card-slide-counter" data-card-counter>1 / <?php echo esc_html( $slide_count ); ?></span>
							<button type="button" class="card-slider-btn card-slider-btn--prev" data-card-prev aria-label="Previous photo">
								<?php echo amt_icon( 'chevron-left', 'amt-icon amt-icon--sm' ); ?>
							</button>
							<button type="button" class="card-slider-btn card-slider-btn--next" data-card-next aria-label="Next photo">
								<?php echo amt_icon( 'chevron-right', 'amt-icon amt-icon--sm' ); ?>
							</button>
							<div class="card-slider-dots" data-card-dots>
								<?php for ( $d = 0; $d < $slide_count; $d++ ) : ?>
									<button type="button" class="card-dot <?php echo 0 === $d ? 'is-active' : ''; ?>" data-dot-index="<?php echo esc_attr( $d ); ?>" aria-label="Go to photo <?php echo esc_attr( $d + 1 ); ?>"></button>
								<?php endfor; ?>
							</div>
						<?php endif; ?>
					</div>

					<div class="portfolio-card-body">
						<div class="portfolio-card-meta">
							<span class="mono-label accent-text"><?php echo esc_html( $proj['category'] ); ?></span>
							<span class="mono-label icon-meta-label"><?php echo amt_icon( 'map-pin', 'amt-icon amt-icon--xs' ); ?> <?php echo esc_html( $proj['location'] ); ?></span>
						</div>
						<h3><a href="<?php echo esc_url( $proj['url'] ); ?>"><?php echo esc_html( $proj['title'] ); ?></a></h3>
						<p><?php echo esc_html( $proj['summary'] ); ?></p>
						<a href="<?php echo esc_url( $proj['url'] ); ?>" class="portfolio-card-link">
							<span>View Project Details</span>
							<?php echo amt_icon( 'arrow-up-right', 'amt-icon amt-icon--xs' ); ?>
						</a>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php
get_template_part( 'template-parts/section', 'cta' );
get_footer();
