<?php
/**
 * Default Generic Page Template
 *
 * @package AlMuqadamTameerat
 */

get_header();
?>
<section class="page-hero">
	<div class="container">
		<span class="mono-label accent-text"><?php echo esc_html( amt_get_option( 'company_full' ) ); ?></span>
		<h1 class="page-hero-title"><?php the_title(); ?></h1>
	</div>
</section>

<section class="page-body-section">
	<div class="container prose-container">
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		?>
	</div>
</section>
<?php
get_template_part( 'template-parts/section', 'cta' );
get_footer();
