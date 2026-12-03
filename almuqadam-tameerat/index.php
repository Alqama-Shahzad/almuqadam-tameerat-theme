<?php
/**
 * Generic Fallback Index Template
 *
 * @package AlMuqadamTameerat
 */

get_header();
?>
<section class="page-hero">
	<div class="container">
		<span class="mono-label accent-text">AL-MUQADAM TAMEERAT</span>
		<h1 class="page-hero-title"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h1>
	</div>
</section>

<section class="page-body-section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="generic-posts-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<article <?php post_class( 'generic-post-card' ); ?>>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<div><?php the_excerpt(); ?></div>
					</article>
				<?php endwhile; ?>
			</div>
		<?php else : ?>
			<p><?php esc_html_e( 'No content found.', 'almuqadam-tameerat' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
