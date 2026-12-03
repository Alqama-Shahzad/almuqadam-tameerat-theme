<?php
/**
 * Branded 404 Page Template
 *
 * @package AlMuqadamTameerat
 */

get_header();
?>
<section class="page-hero page-hero--404">
	<div class="container">
		<span class="mono-label accent-text">ERROR 404</span>
		<h1 class="page-hero-title">PAGE NOT FOUND</h1>
		<p class="page-hero-lead">The page you requested may have been moved or renamed during our website upgrade.</p>
		<div style="margin-top:1.75rem;display:flex;gap:0.85rem;flex-wrap:wrap;">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-pill btn-pill--accent">Return Home</a>
			<a href="<?php echo esc_url( amt_get_page_url( 'projects', '#projects' ) ); ?>" class="btn-pill btn-pill--ghost">View Projects</a>
		</div>
	</div>
</section>
<?php
get_footer();
