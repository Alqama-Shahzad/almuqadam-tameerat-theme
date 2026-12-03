<?php
/**
 * Single Project Detail Template (amt_project)
 *
 * @package AlMuqadamTameerat
 */

get_header();

while ( have_posts() ) :
	the_post();
	$location = get_post_meta( get_the_ID(), '_amt_project_location', true ) ?: 'Islamabad / Rawalpindi';
	$client   = get_post_meta( get_the_ID(), '_amt_project_client', true ) ?: 'Institutional / Defense Client';
	$specs    = amt_parse_csv_tags( get_post_meta( get_the_ID(), '_amt_project_specs', true ) );
	$terms    = get_the_terms( get_the_ID(), 'amt_project_cat' );
	$cat_name = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? $terms[0]->name : 'Civil Engineering';
	$gallery      = array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( get_the_ID(), '_amt_project_gallery', true ) ) ) );
	$before_img   = get_post_meta( get_the_ID(), '_amt_project_before_img', true );
	$after_img    = get_post_meta( get_the_ID(), '_amt_project_after_img', true );
	$before_label = get_post_meta( get_the_ID(), '_amt_project_before_label', true ) ?: 'Before / Site Prep';
	$after_label  = get_post_meta( get_the_ID(), '_amt_project_after_label', true ) ?: 'After / Completed';
	$hero_img     = get_the_post_thumbnail_url( get_the_ID(), 'full' ) ?: AMT_THEME_URI . '/assets/images/project-institutional.jpg';
	$lightbox_on  = amt_is_feature_enabled( 'enable_project_lightbox' );
	$ba_on        = amt_is_feature_enabled( 'enable_before_after' ) && $before_img && $after_img;
	?>
	<section class="page-hero">
		<div class="container">
			<div class="breadcrumb-row">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
				<span>/</span>
				<a href="<?php echo esc_url( amt_get_page_url( 'projects', '/projects/' ) ); ?>">Projects</a>
				<span>/</span>
				<span><?php echo esc_html( $cat_name ); ?></span>
			</div>
			<h1 class="page-hero-title"><?php the_title(); ?></h1>
			<div class="project-single-meta-bar">
				<div><span class="mono-label">LOCATION</span><strong><?php echo esc_html( $location ); ?></strong></div>
				<div><span class="mono-label">CATEGORY</span><strong><?php echo esc_html( $cat_name ); ?></strong></div>
				<div><span class="mono-label">AUTHORITY / CLIENT</span><strong><?php echo esc_html( $client ); ?></strong></div>
			</div>
		</div>
	</section>

	<section class="page-body-section">
		<div class="container">
			<div class="project-single-hero-frame">
				<img src="<?php echo esc_url( $hero_img ); ?>" alt="<?php the_title_attribute(); ?>" />
			</div>

			<div class="project-single-content-grid">
				<div class="prose-container">
					<h2>Project Scope &amp; Execution</h2>
					<?php the_content(); ?>
				</div>
				<aside class="project-single-aside">
					<span class="mono-label accent-text">SPECIFICATIONS</span>
					<?php if ( ! empty( $specs ) ) : ?>
						<div class="spec-tag-cloud">
							<?php foreach ( $specs as $tag ) : ?>
								<span><?php echo esc_html( $tag ); ?></span>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
					<p style="margin-top:1rem;color:var(--text-muted-dark);font-size:0.92rem;">
						Need a similar turnkey scope executed in Islamabad, Rawalpindi, or nationwide?
					</p>
					<a href="<?php echo esc_url( amt_get_page_url( 'contact-us', '/contact-us/' ) ); ?>" class="btn-pill btn-pill--accent" style="margin-top:1rem;">
						<span>Request Similar Quote</span>
						<?php echo amt_icon( 'arrow-up-right', 'amt-icon amt-icon--sm' ); ?>
					</a>
				</aside>
			</div>

			<?php if ( $ba_on ) : ?>
				<div class="project-ba-section">
					<span class="mono-label accent-text">TRANSFORMATION &amp; PROGRESS</span>
					<h2 class="section-heading">BEFORE &amp; AFTER COMPARISON</h2>
					<div class="amt-ba-slider" data-ba-slider>
						<img src="<?php echo esc_url( $after_img ); ?>" alt="<?php echo esc_attr( $after_label ); ?>" class="amt-ba-after" />
						<div class="amt-ba-before-wrap" data-ba-before>
							<img src="<?php echo esc_url( $before_img ); ?>" alt="<?php echo esc_attr( $before_label ); ?>" class="amt-ba-before" />
						</div>
						<span class="amt-ba-badge amt-ba-badge--left"><?php echo esc_html( $before_label ); ?></span>
						<span class="amt-ba-badge amt-ba-badge--right"><?php echo esc_html( $after_label ); ?></span>
						<div class="amt-ba-divider" data-ba-divider>
							<span class="amt-ba-knob" aria-hidden="true">⇄</span>
						</div>
						<input type="range" min="0" max="100" value="50" class="amt-ba-range" aria-label="Compare before and after construction photo" data-ba-range />
					</div>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $gallery ) ) : ?>
				<div class="project-gallery-section">
					<span class="mono-label accent-text">SITE PHOTOGRAPHY</span>
					<h2 class="section-heading">PROJECT GALLERY</h2>
					<div class="project-gallery-grid">
						<?php foreach ( $gallery as $idx => $img_id ) : ?>
							<?php
							$full_url = wp_get_attachment_image_url( $img_id, 'full' );
							$caption  = wp_get_attachment_caption( $img_id ) ?: get_the_title() . ' — Photo ' . ( $idx + 1 );
							?>
							<?php if ( $lightbox_on && $full_url ) : ?>
								<button
									type="button"
									class="project-gallery-item project-gallery-item--interactive"
									data-lightbox-src="<?php echo esc_url( $full_url ); ?>"
									data-lightbox-caption="<?php echo esc_attr( $caption ); ?>"
									aria-label="Open full-screen photo <?php echo esc_attr( $idx + 1 ); ?>"
								>
									<?php echo wp_get_attachment_image( $img_id, 'large' ); ?>
									<span class="gallery-zoom-pill">VIEW ↗</span>
								</button>
							<?php else : ?>
								<div class="project-gallery-item">
									<?php echo wp_get_attachment_image( $img_id, 'large' ); ?>
								</div>
							<?php endif; ?>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>
		</div>
	</section>
	<?php
endwhile;

get_template_part( 'template-parts/section', 'cta' );
get_footer();
