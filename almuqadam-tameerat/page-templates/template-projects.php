<?php
/**
 * Template Name: Projects Portfolio Page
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

$projects = array();
if ( $proj_query->have_posts() ) {
	while ( $proj_query->have_posts() ) {
		$proj_query->the_post();
		$terms      = get_the_terms( get_the_ID(), 'amt_project_cat' );
		$cat_label  = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? $terms[0]->name : 'Buildings';
		$filter_key = 'buildings';
		if ( false !== stripos( $cat_label, 'road' ) || false !== stripos( $cat_label, 'civil' ) ) {
			$filter_key = 'roads';
		} elseif ( false !== stripos( $cat_label, 'water' ) || false !== stripos( $cat_label, 'power' ) ) {
			$filter_key = 'water';
		}
		$projects[] = array(
			'title'      => get_the_title(),
			'location'   => get_post_meta( get_the_ID(), '_amt_project_location', true ) ?: 'Islamabad / Rawalpindi',
			'category'   => $cat_label,
			'filter_key' => $filter_key,
			'summary'    => get_the_excerpt() ?: wp_trim_words( get_the_content(), 24 ),
			'image'      => get_the_post_thumbnail_url( get_the_ID(), 'amt-project-card' ) ?: AMT_THEME_URI . '/assets/images/project-institutional.jpg',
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
		$projects[] = array(
			'title'      => $seed['name'],
			'location'   => $seed['location'],
			'category'   => $seed['category'],
			'filter_key' => $filter_key,
			'summary'    => $seed['summary'],
			'image'      => AMT_THEME_URI . '/assets/images/' . $seed['image'],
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
				<article class="project-card portfolio-card" data-category="<?php echo esc_attr( $proj['filter_key'] ); ?>">
					<a href="<?php echo esc_url( $proj['url'] ); ?>" class="portfolio-card-media">
						<img src="<?php echo esc_url( $proj['image'] ); ?>" alt="<?php echo esc_attr( $proj['title'] ); ?>" />
						<span class="portfolio-card-num"><?php echo esc_html( str_pad( (string) ( $idx + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
					</a>
					<div class="portfolio-card-body">
						<div class="portfolio-card-meta">
							<span class="mono-label accent-text"><?php echo esc_html( $proj['category'] ); ?></span>
							<span class="mono-label"><?php echo esc_html( $proj['location'] ); ?></span>
						</div>
						<h3><a href="<?php echo esc_url( $proj['url'] ); ?>"><?php echo esc_html( $proj['title'] ); ?></a></h3>
						<p><?php echo esc_html( $proj['summary'] ); ?></p>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php
get_template_part( 'template-parts/section', 'cta' );
get_footer();
