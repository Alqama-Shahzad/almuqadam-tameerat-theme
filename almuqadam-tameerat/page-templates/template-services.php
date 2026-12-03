<?php
/**
 * Template Name: Services Page
 *
 * @package AlMuqadamTameerat
 */

get_header();
?>
<section class="page-hero">
	<div class="container">
		<span class="mono-label accent-text">CORE DISCIPLINES</span>
		<h1 class="page-hero-title">CONSTRUCTION &amp; ENGINEERING SERVICES</h1>
		<p class="page-hero-lead"><?php echo esc_html( amt_get_option( 'services_intro' ) ); ?></p>
	</div>
</section>

<section class="page-body-section">
	<div class="container">
		<div class="projects-stagger-grid">
			<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
				<?php
				$is_reverse = ( 0 === $i % 2 );
				$chips      = amt_parse_csv_tags( amt_get_option( "service_{$i}_chips" ) );
				?>
				<article class="project-card project-card--split <?php echo $is_reverse ? 'project-card--reverse' : ''; ?>">
					<div class="project-card-content">
						<div class="project-meta">
							<span class="mono-label accent-text">0<?php echo esc_html( $i ); ?> / DISCIPLINE</span>
							<span class="mono-label"><?php echo esc_html( amt_get_option( "service_{$i}_tag" ) ); ?></span>
						</div>
						<h2 class="project-title"><?php echo esc_html( amt_get_option( "service_{$i}_title" ) ); ?></h2>
						<p class="project-summary"><?php echo esc_html( amt_get_option( "service_{$i}_desc" ) ); ?></p>
						<div class="project-specs">
							<?php foreach ( $chips as $chip ) : ?>
								<span><?php echo esc_html( $chip ); ?></span>
							<?php endforeach; ?>
						</div>
					</div>
					<div class="project-card-media">
						<img src="<?php echo esc_url( amt_get_option( "service_{$i}_image" ) ); ?>" alt="<?php echo esc_attr( amt_get_option( "service_{$i}_title" ) ); ?>" />
					</div>
				</article>
			<?php endfor; ?>
		</div>
	</div>
</section>
<?php
get_template_part( 'template-parts/section', 'process' );
get_template_part( 'template-parts/section', 'cta' );
get_footer();
