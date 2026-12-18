<?php
/**
 * Homepage Section 01: Hero (Image / Media Library Video / YouTube + Dynamic Overlay Opacity)
 *
 * @package AlMuqadamTameerat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$hero_bg_type  = amt_get_option( 'hero_bg_type', 'image' );
$hero_bg_image = amt_get_option( 'hero_bg_image' );
$hero_bg_video = amt_get_option( 'hero_bg_video', '' );
$hero_yt_id    = amt_extract_youtube_id( amt_get_option( 'hero_bg_youtube', '' ) );
?>
<section class="hero" id="hero">
	<div class="hero-media">
		<?php if ( 'video' === $hero_bg_type && $hero_bg_video ) : ?>
			<video
				class="hero-bg-video"
				autoplay
				muted
				loop
				playsinline
				preload="metadata"
				poster="<?php echo esc_url( $hero_bg_image ); ?>"
				aria-hidden="true"
			>
				<source src="<?php echo esc_url( $hero_bg_video ); ?>" />
			</video>
		<?php elseif ( 'youtube' === $hero_bg_type && $hero_yt_id ) : ?>
			<img
				src="<?php echo esc_url( $hero_bg_image ); ?>"
				alt="<?php echo esc_attr( amt_get_option( 'company_full' ) ); ?> construction project"
				class="hero-bg-img"
			/>
			<div class="hero-yt-wrap" aria-hidden="true">
				<iframe
					class="hero-bg-yt"
					src="<?php echo esc_url( 'https://www.youtube-nocookie.com/embed/' . $hero_yt_id . '?autoplay=1&mute=1&loop=1&playlist=' . $hero_yt_id . '&controls=0&showinfo=0&rel=0&modestbranding=1&playsinline=1&disablekb=1&fs=0&iv_load_policy=3' ); ?>"
					title="<?php esc_attr_e( 'Hero Background Video', 'almuqadam-tameerat' ); ?>"
					frameborder="0"
					allow="autoplay; encrypted-media; picture-in-picture"
					referrerpolicy="strict-origin-when-cross-origin"
					tabindex="-1"
				></iframe>
			</div>
		<?php else : ?>
			<img
				src="<?php echo esc_url( $hero_bg_image ); ?>"
				alt="<?php echo esc_attr( amt_get_option( 'company_full' ) ); ?> construction project"
				class="hero-bg-img"
			/>
		<?php endif; ?>
		<div class="hero-overlay"></div>
		<div class="hero-grid-lines" aria-hidden="true">
			<span></span><span></span><span></span><span></span>
		</div>
	</div>

	<div class="container hero-content">
		<div class="hero-top-meta">
			<div class="eyebrow-tag">
				<span><?php echo esc_html( amt_get_option( 'hero_eyebrow_left' ) ); ?></span>
			</div>
			<div class="hero-cert-pill">
				<span><?php echo esc_html( amt_get_option( 'hero_eyebrow_right' ) ); ?></span>
			</div>
		</div>

		<div class="hero-headline-wrap">
			<h1 class="hero-title">
				<span class="line-mask"><span class="line-inner"><?php echo esc_html( amt_get_option( 'hero_line_1' ) ); ?></span></span>
				<span class="line-mask"><span class="line-inner accent-text"><?php echo esc_html( amt_get_option( 'hero_line_2' ) ); ?></span></span>
			</h1>
			<p class="hero-subtitle hero-fade">
				<?php echo esc_html( amt_get_option( 'hero_subtitle' ) ); ?>
			</p>
			<div class="hero-cta-row hero-fade">
				<a href="#projects" class="btn-pill btn-pill--primary">
					<span><?php echo esc_html( amt_get_option( 'hero_primary_cta' ) ); ?></span>
					<?php echo amt_icon( 'arrow-right', 'amt-icon amt-icon--sm' ); ?>
				</a>
				<a href="<?php echo esc_url( amt_get_page_url( 'contact-us', '/contact-us/' ) ); ?>" class="btn-pill btn-pill--ghost">
					<span><?php echo esc_html( amt_get_option( 'hero_secondary_cta' ) ); ?></span>
				</a>
			</div>
		</div>
	</div>
</section>
