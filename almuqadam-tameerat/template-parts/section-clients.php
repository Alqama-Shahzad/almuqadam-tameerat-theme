<?php
/**
 * Homepage Section 02: Trusted By Original Logos Marquee
 *
 * @package AlMuqadamTameerat
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$clients_query = new WP_Query(
	array(
		'post_type'      => 'amt_client',
		'posts_per_page' => 24,
		'post_status'    => 'publish',
		'orderby'        => 'menu_order date',
		'order'          => 'ASC',
	)
);

$clients = array();
if ( $clients_query->have_posts() ) {
	while ( $clients_query->have_posts() ) {
		$clients_query->the_post();
		$logo = get_the_post_thumbnail_url( get_the_ID(), 'medium' );
		$clients[] = array(
			'name'   => get_the_title(),
			'sector' => get_post_meta( get_the_ID(), '_amt_client_sector', true ) ?: 'Institutional Client',
			'logo'   => $logo ?: AMT_THEME_URI . '/assets/images/clients/mes-logo.png',
		);
	}
	wp_reset_postdata();
} else {
	foreach ( amt_get_seed_clients_data() as $c ) {
		$clients[] = array(
			'name'   => $c['name'],
			'sector' => $c['sector'],
			'logo'   => AMT_THEME_URI . '/assets/images/' . $c['logo'],
		);
	}
}
?>
<section class="clients-strip" aria-label="<?php esc_attr_e( 'Trusted By Leading Institutions', 'almuqadam-tameerat' ); ?>">
	<div class="container clients-header">
		<div class="clients-title-group">
			<span class="clients-accent-bar" aria-hidden="true"></span>
			<span class="mono-label">TRUSTED BY NATIONAL &amp; DEFENSE INSTITUTIONS</span>
		</div>
		<span class="mono-label muted"><?php echo esc_html( count( $clients ) ); ?> TIER-1 PUBLIC &amp; DEFENSE ORGANIZATIONS</span>
	</div>
	<div class="marquee-wrap">
		<div class="marquee-track">
			<?php for ( $loop = 0; $loop < 2; $loop++ ) : ?>
				<?php foreach ( $clients as $client ) : ?>
					<div class="client-card" <?php echo 1 === $loop ? 'aria-hidden="true"' : ''; ?>>
						<div class="client-logo-box">
							<img src="<?php echo esc_url( $client['logo'] ); ?>" alt="<?php echo 0 === $loop ? esc_attr( $client['name'] . ' logo' ) : ''; ?>" />
						</div>
						<div class="client-info">
							<span class="client-name"><?php echo esc_html( $client['name'] ); ?></span>
							<span class="client-sector"><?php echo esc_html( $client['sector'] ); ?></span>
						</div>
					</div>
				<?php endforeach; ?>
			<?php endfor; ?>
		</div>
	</div>
</section>
